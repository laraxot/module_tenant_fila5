<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests;

use Closure;
use Illuminate\Auth\GenericUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Mockery;
use Mockery\ExpectationInterface;
use Mockery\MockInterface;
use Modules\Tenant\Models\BaseModel;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Models\TestSushiModel;
use Modules\Tenant\Providers\TenantServiceProvider;
use Modules\User\Providers\UserServiceProvider;
use Modules\Xot\Tests\XotBaseTestCase;
use Modules\Xot\Tests\XotModuleSchema;
use PHPUnit\Framework\Assert;
use Throwable;

use function Safe\json_decode;
use function Safe\putenv;

/**
 * Base dei test Tenant, come gli altri moduli: sqlite condiviso (tutte le connessioni sullo stesso PDO),
 * nessun migrate:fresh, transazione per test.
 *
 * La tabella `tenants` e' del modulo User e arriva dal database di test migrato (in CI
 * `php artisan migrate` su `database/test_data.sqlite`); le tabelle proprie di Tenant si creano, solo se
 * mancano, con XotModuleSchema prima che parta la transazione.
 */
abstract class TestCase extends XotBaseTestCase
{
    use DatabaseTransactions;

    /**
     * Tenant corrente impostato dal test.
     */
    public Tenant $tenant;

    /**
     * Secondo tenant usato dai test di isolamento.
     */
    public Tenant $secondTenant;

    /**
     * Istanza Sushi condivisa dai test del trait.
     */
    public ?TestSushiModel $sushiModel = null;

    /**
     * Istanza anonima di BaseModel usata dai test unitari del modello base.
     */
    public BaseModel $tenantBaseModel;

    /**
     * Directory di test per i file JSON Sushi.
     */
    public string $testDirectory = '';

    /**
     * Percorso del file JSON di test.
     */
    public string $testJsonPath = '';

    /**
     * Factory closure che produce il dataset Sushi di default.
     *
     * @var Closure(): array<int|string, array<string, mixed>>
     */
    public Closure $createTestData;

    private ?string $initialServerName = null;

    protected function setUp(): void
    {
        $serverName = $_SERVER['SERVER_NAME'] ?? null;
        $this->initialServerName = is_string($serverName) ? $serverName : null;
        $this->prepareSharedSqliteForTesting();
        XotModuleSchema::ensure('Tenant');

        parent::setUp();
    }

    protected function tearDown(): void
    {
        // Il dominio finto di un test non deve decidere il tenant di quello dopo.
        $this->setServerNameForTenantTest($this->initialServerName);

        parent::tearDown();
    }

    /**
     * @return array<int, class-string<ServiceProvider>>
     */
    protected function getPackageProviders(Application $app): array
    {
        return [
            ...parent::getPackageProviders($app),
            UserServiceProvider::class,
            TenantServiceProvider::class,
        ];
    }

    /**
     * Verifica se la connessione DB `tenant` e' raggiungibile.
     */
    public function tenantDbUnavailable(): bool
    {
        try {
            DB::connection('tenant')->select('select 1');

            return false;
        } catch (Throwable) {
            return true;
        }
    }

    /**
     * Salta il test corrente con una motivazione.
     */
    public function skipCurrentTest(string $reason): void
    {
        $this->markTestSkipped($reason);
    }

    /**
     * Imposta il tenant corrente per il test.
     */
    public function setCurrentTenant(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    /**
     * Restituisce il tenant corrente impostato dal test.
     */
    public function tenantModel(): Tenant
    {
        return $this->tenant;
    }

    /**
     * Restituisce il secondo tenant impostato dal test.
     */
    public function secondTenantModel(): Tenant
    {
        return $this->secondTenant;
    }

    /**
     * Restituisce il modello Sushi di test, creandolo se necessario.
     */
    public function sushiModel(): TestSushiModel
    {
        return $this->sushiModel ?? new TestSushiModel;
    }

    /**
     * Percorso del file JSON di test corrente.
     */
    public function sushiJsonPath(): string
    {
        return $this->testJsonPath;
    }

    /**
     * Dataset Sushi di default prodotto dalla closure di test.
     *
     * @return array<int|string, array<string, mixed>>
     */
    public function sushiTestData(): array
    {
        /** @var array<int|string, array<string, mixed>> $data */
        $data = ($this->createTestData)();

        return $data;
    }

    /**
     * Trova una riga per il campo `id`.
     *
     * @param  array<array-key, mixed>  $rows
     * @return array<string, mixed>
     */
    public function sushiRowById(array $rows, int $id): array
    {
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $rowId = $row['id'] ?? null;
            if (is_numeric($rowId) && (int) $rowId === $id) {
                /** @var array<string, mixed> $typedRow */
                $typedRow = $row;

                return $typedRow;
            }
        }

        throw new \RuntimeException("Sushi row with id {$id} not found.");
    }

    /**
     * Riga con il dato `id` in un file JSON di Sushi. I file sono liste (`[{...}, {...}]`, come li scrivono
     * saveToJson() e le action Json del tenant): la riga si cerca per il suo campo `id`, non per posizione.
     *
     * @param  array<array-key, mixed>  $data
     * @return array<string, mixed>
     */
    public function jsonRecordAt(array $data, int|string $key): array
    {
        foreach ($data as $row) {
            $id = is_array($row) ? ($row['id'] ?? null) : null;
            if ((is_int($id) || is_string($id)) && (string) $id === (string) $key) {
                /** @var array<string, mixed> $row */
                return $row;
            }
        }

        Assert::fail("Nessuna riga con id {$key} nel file JSON.");
    }

    /**
     * Id delle righe di un file JSON di Sushi, come stringhe.
     *
     * @param  array<array-key, mixed>  $data
     * @return list<string>
     */
    public function jsonIds(array $data): array
    {
        $ids = [];
        foreach ($data as $row) {
            if (is_array($row) && isset($row['id']) && is_scalar($row['id'])) {
                $ids[] = (string) $row['id'];
            }
        }

        return $ids;
    }

    /**
     * Legge un file JSON e lo restituisce come array.
     *
     * @return array<array-key, mixed>
     */
    public function readJsonFileAsArray(string $path): array
    {
        return $this->decodeJsonString(File::get($path));
    }

    /**
     * Decodifica una stringa JSON in array.
     *
     * @return array<array-key, mixed>
     */
    public function decodeJsonString(string $json): array
    {
        $decoded = json_decode($json, true);
        Assert::assertIsArray($decoded);

        return $decoded;
    }

    /**
     * Legge un file JSON tenant e lo restituisce come array.
     *
     * @return array<array-key, mixed>
     */
    public function decodeTenantJsonFile(string $path): array
    {
        return $this->decodeJsonString(File::get($path));
    }

    /**
     * Imposta `$_SERVER['SERVER_NAME']` per simulare il dominio tenant.
     */
    public function setServerNameForTenantTest(?string $serverName): void
    {
        if ($serverName === null) {
            unset($_SERVER['SERVER_NAME']);
            putenv('SERVER_NAME');

            return;
        }

        $_SERVER['SERVER_NAME'] = $serverName;
        putenv('SERVER_NAME='.$serverName);
    }

    /**
     * Esegue un comando Artisan e ne restituisce il codice di uscita.
     */
    public function runArtisanCommand(string $command): int
    {
        return Artisan::call($command);
    }

    /**
     * Mocka un servizio/action nel container e applica la configurazione Mockery.
     *
     * @param  class-string  $class
     * @param  Closure(MockInterface): void  $configure
     */
    public function mockAppService(string $class, Closure $configure): MockInterface
    {
        $mock = Mockery::mock($class);
        $configure($mock);
        $this->app->instance($class, $mock);

        return $mock;
    }

    /**
     * Anche `user`: la tabella `tenants` sta li' e senza transazione le righe restavano tra i test. Se e' un alias della
     * default la transazione resta una sola: due livelli aperti impediscono i callback "dopo il commit".
     *
     * @return list<string|null>
     */
    protected function connectionsToTransact(): array
    {
        return DB::connection() === DB::connection('user') ? [null] : [null, 'user'];
    }

    /**
     * Autentica un utente con l'id dato, senza scriverlo: `authId()` guarda le guardie, non la facade `Auth`.
     */
    public function actingAsId(string $id): void
    {
        $this->actingAs(new GenericUser(['id' => $id]));
    }

    /**
     * Crea un'istanza di Tenant tramite factory.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createTenant(array $attributes = []): Tenant
    {
        /** @var Tenant $tenant */
        $tenant = Tenant::factory()->create($attributes);
        Assert::assertInstanceOf(Tenant::class, $tenant);

        return $tenant;
    }

    /**
     * Registra un'aspettativa Mockery su un mock esistente.
     *
     * Statico: usabile anche dentro closure `static function` dei mock.
     */
    public static function expectMockery(MockInterface $mock, string $method): ExpectationInterface
    {
        // Mockery 1.6 restituisce una CompositeExpectation anche per un solo metodo: si accetta il contratto comune.
        $expectation = $mock->shouldReceive($method);
        Assert::assertInstanceOf(ExpectationInterface::class, $expectation);

        return $expectation;
    }
}
