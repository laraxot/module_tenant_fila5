<?php

declare(strict_types=1);

namespace Modules\Tenant\Models\Traits;

use Exception;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use Sushi\Sushi;
use Throwable;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\json_encode;

/**
 * Trait SushiToJson.
 *
 * Questo trait permette ai modelli di utilizzare il pacchetto Sushi per leggere
 * dati da file JSON con isolamento per tenant. Ogni tenant ha i propri file JSON
 * nella directory config/{tenant_name}/database/content/.
 *
 * @see https://github.com/calebporzio/sushi
 */
trait SushiToJson
{
    use Sushi;
    use SushiConnectionByName;

    /**
     * Ottiene il percorso del file JSON per il modello corrente.
     * Il file è specifico per il tenant corrente e la tabella del modello.
     *
     * @return string Percorso completo del file JSON
     */
    public function getJsonFile(): string
    {
        $tbl = $this->getTable();
        if (! is_string($tbl)) {
            throw new InvalidArgumentException(__FILE__.':'.__LINE__.' - '.class_basename(self::class).': Table name must be string');
        }

        return app(GetTenantFilePathAction::class)->execute('database/content/'.$tbl.'.json');
    }

    /**
     * Schema delle colonne della tabella in-memory (Sushi).
     * Override tipizzato di Sushi::getSchema() — il vendor non dichiara il tipo di ritorno.
     *
     * @return array<string, string>
     */
    public function getSchema()
    {
        $schema = $this->schema ?? $this->form ?? [];
        if (! \is_array($schema)) {
            return [];
        }

        /** @var array<string, string> $typedSchema */
        $typedSchema = [];
        foreach ($schema as $key => $type) {
            if (! \is_string($key)) {
                continue;
            }

            $typedSchema[$key] = \is_string($type) ? $type : 'string';
        }

        return $typedSchema;
    }

    /**
     * Metodo richiesto da Sushi per popolare la tabella in-memory.
     * Delegato a getSushiRows() per mantenere separazione semantica.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRows(): array
    {
        return $this->getSushiRows();
    }

    /**
     * Righe del file JSON pronte per Sushi: valori annidati come stringhe JSON e lo stesso insieme di
     * colonne su ogni riga (Sushi inserisce tutte le righe con un solo multi-insert).
     *
     * @return array<int, array<string, mixed>> Array di record per Sushi
     *
     * @throws Exception Se il file non contiene un array
     */
    public function getSushiRows(): array
    {
        $path = $this->getJsonFile();
        $content = $this->readJsonContent($path);
        if ($content === null) {
            return [];
        }

        $data = json_decode($content, true);
        if (! \is_array($data)) {
            throw new Exception('Data is not array ['.$path.']');
        }

        return $this->completeSchemaFields($this->normalizeJsonItems($data), $this->getSchema());
    }

    /**
     * Righe del file JSON così come sono salvate (nessuna normalizzazione dei valori).
     * Un file mancante, vuoto o che non contiene un array vale come nessuna riga.
     *
     * @return array<int, array<string, mixed>> Dati esistenti
     */
    public function loadExistingData(): array
    {
        $content = $this->readJsonContent($this->getJsonFile());
        $data = $content === null ? null : json_decode($content, true);

        return \is_array($data) ? $this->normalizeJsonRecords($data) : [];
    }

    /**
     * Salva le righe nel file JSON come lista (`[{...}, {...}]`): ogni riga si riconosce dal suo campo `id`,
     * non dalla posizione. Crea la directory se manca.
     *
     * @param  array<array-key, array<string, mixed>>  $data  Array di record da salvare
     * @return bool True se il salvataggio è riuscito, false in caso di errore
     */
    public function saveToJson(array $data): bool
    {
        try {
            $file = $this->getJsonFile();
            $this->ensureDirectoryExists($file);
            File::put($file, json_encode($this->normalizeJsonRecords($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return true;
        } catch (Exception $e) {
            report($e);

            return false;
        }
    }

    /**
     * Id successivo al più alto fra i campi `id` delle righe salvate (1 se non ce ne sono).
     */
    public function getNextId(): int
    {
        return self::maxIdFromRows($this->loadExistingData()) + 1;
    }

    /**
     * Id dell'utente autenticato per i campi di audit, dal guard del pannello Filament (helper `authId()` di Xot).
     */
    public function authId(): int|string|null
    {
        return authId();
    }

    /**
     * Boot method per il trait SushiToJson.
     * Gestisce gli eventi di creazione, aggiornamento e cancellazione
     * per sincronizzare automaticamente i dati con i file JSON.
     */
    protected static function bootSushiToJson(): void
    {
        static::creating(static function (self $model): void {
            self::handleSingleJsonCreating($model);
        });

        static::updating(static function (self $model): void {
            self::handleSingleJsonUpdating($model);
        });

        static::deleting(static function (self $model): void {
            self::handleSingleJsonDeleting($model);
        });
    }

    /**
     * Trova l'indice del record nell'array dato un id.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return int|null Indice se trovato, altrimenti null
     */
    protected function findRowIndexById(array $rows, int $id): ?int
    {
        foreach ($rows as $index => $row) {
            if (self::intValue($row['id'] ?? null) === $id) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Assicura che la directory del file JSON esista.
     */
    protected function ensureDirectoryExists(string $filePath): void
    {
        $directory = dirname($filePath);

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0o755, true, true);
        }
    }

    /**
     * Righe con chiavi stringa e valori annidati (array/oggetti) codificati in JSON, come li vuole Sushi.
     * Gli elementi che non sono righe vengono scartati.
     *
     * @param  array<array-key, mixed>  $data
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeJsonItems(array $data): array
    {
        $normalizedData = [];

        foreach ($this->normalizeJsonRecords($data) as $item) {
            foreach ($item as $key => $value) {
                if (\is_array($value) || \is_object($value)) {
                    $item[$key] = json_encode($value);
                }
            }

            $normalizedData[] = $item;
        }

        return $normalizedData;
    }

    /**
     * Ogni riga riceve tutte le colonne dello schema e di tutte le altre righe (null dove mancano), in ordine
     * alfabetico: Sushi genera un unico multi-insert, che richiede lo stesso set di colonne su ogni riga.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, string>  $schema
     * @return array<int, array<string, mixed>>
     */
    protected function completeSchemaFields(array $rows, array $schema): array
    {
        // Unione delle chiavi come insieme (+ tiene la prima occorrenza): lineare nel numero di righe,
        // a differenza di un array_unique() sulla concatenazione di tutte le chiavi.
        $emptyRow = array_fill_keys(array_keys($schema), null);
        foreach ($rows as $row) {
            $emptyRow += array_fill_keys(array_keys($row), null);
        }

        return array_map(
            static function (array $row) use ($emptyRow): array {
                $completed = [...$emptyRow, ...$row];
                ksort($completed);

                return $completed;
            },
            $rows,
        );
    }

    /**
     * Testo del file JSON; null se il file manca o è vuoto (nessuna riga, non un errore).
     */
    private function readJsonContent(string $path): ?string
    {
        if (! File::exists($path)) {
            return null;
        }

        $content = file_get_contents($path);

        return trim($content) === '' ? null : $content;
    }

    /**
     * Lista delle sole righe (array), con chiavi stringa.
     *
     * @param  array<array-key, mixed>  $data
     * @return array<int, array<string, mixed>>
     */
    private function normalizeJsonRecords(array $data): array
    {
        $records = [];

        foreach ($data as $item) {
            if (! \is_array($item)) {
                continue;
            }

            $record = [];
            foreach ($item as $key => $value) {
                $record[(string) $key] = $value;
            }

            $records[] = $record;
        }

        return $records;
    }

    private static function handleSingleJsonCreating(self $model): void
    {
        $existingData = $model->loadExistingData();

        $model->setAttribute('id', max(self::maxIdFromRows($existingData), self::maxIdFromDatabase()) + 1);
        $model->setAttribute('updated_at', now());
        $model->setAttribute('created_at', now());
        self::applyAuditFields($model);

        $existingData[] = $model->getAttributes();
        $model->saveToJson($existingData);
    }

    /**
     * Id più alto fra le righe; gli elementi che non sono righe valgono 0.
     *
     * @param  array<array-key, mixed>  $rows
     */
    private static function maxIdFromRows(array $rows): int
    {
        $maxId = 0;

        foreach ($rows as $row) {
            if (\is_array($row)) {
                $maxId = max($maxId, self::intValue($row['id'] ?? null));
            }
        }

        return $maxId;
    }

    /**
     * Id più alto nella tabella in-memory di Sushi; 0 se la tabella non è ancora pronta.
     */
    private static function maxIdFromDatabase(): int
    {
        try {
            return self::intValue(static::query()->max('id'));
        } catch (Throwable) {
            return 0;
        }
    }

    private static function applyAuditFields(self $model): void
    {
        $authId = $model->authId();
        if ($authId === null) {
            return;
        }

        $model->setAttribute('updated_by', $authId);
        $model->setAttribute('created_by', $authId);
    }

    private static function handleSingleJsonUpdating(self $model): void
    {
        $model->setAttribute('updated_at', now());
        self::applyUpdatingAuditField($model);

        $id = self::intValue($model->getAttribute('id'));
        if ($id <= 0) {
            return;
        }

        $existingData = $model->loadExistingData();
        $index = $model->findRowIndexById($existingData, $id);
        if ($index === null) {
            return;
        }

        /** @var array<string, mixed> $modelArray */
        $modelArray = $model->toArray();
        $existingData[$index] = $modelArray;
        $model->saveToJson($existingData);
    }

    private static function applyUpdatingAuditField(self $model): void
    {
        $authId = $model->authId();
        if ($authId !== null) {
            $model->setAttribute('updated_by', $authId);
        }
    }

    private static function handleSingleJsonDeleting(self $model): void
    {
        $id = self::intValue($model->getAttribute('id'));
        if ($id <= 0) {
            return;
        }

        $existingData = $model->loadExistingData();
        $index = $model->findRowIndexById($existingData, $id);
        if ($index === null) {
            return;
        }

        unset($existingData[$index]);
        $model->saveToJson(array_values($existingData));
    }

    private static function intValue(mixed $value): int
    {
        if (\is_int($value)) {
            return $value;
        }

        if ((\is_string($value) || \is_float($value)) && is_numeric($value)) {
            return (int) $value;
        }

        return 0;
    }
}
