<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit;

use Exception;
use Illuminate\Support\Facades\File;
use Modules\Tenant\Models\TestSushiModel;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_decode;
use function Safe\json_encode;

uses(TestCase::class);

beforeEach(function () {
    // Configura il modello di test
    $this->sushiModel = new TestSushiModel;

    // Configura percorsi di test
    $this->testDirectory = storage_path('tests/sushi-json');
    $this->testJsonPath = $this->testDirectory.'/test_sushi.json';

    // Crea directory di test
    if (! File::exists($this->testDirectory)) {
        File::makeDirectory($this->testDirectory, 0o755, true, true);
    }

    // TestSushiModel in ambiente testing risolve sempre storage_path('tests/sushi-json/test_sushi.json')
    // (vedi getJsonFile()): nessun mock di TenantService necessario.
});

afterEach(function () {
    // Cleanup file di test
    if (File::exists($this->testJsonPath)) {
        File::delete($this->testJsonPath);
    }

    if (File::exists($this->testDirectory)) {
        File::deleteDirectory($this->testDirectory);
    }
});

describe('SushiToJson Trait', function () {
    it('returns correct json file path', function () {
        $path = $this->sushiModel()->getJsonFile();

        expect($path)->toBe($this->testJsonPath);
        expect($path)->toEndWith('test_sushi.json');
    })->group('getJsonFile', 'traits', 'sushi-json');

    it('loads existing data from json file', function () {
        $testData = [
            '1' => [
                'id' => 1,
                'name' => 'Test Item 1',
                'description' => 'Description 1',
                'status' => 'active',
                'metadata' => ['key1' => 'value1', 'key2' => 'value2'],
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ],
            '2' => [
                'id' => 2,
                'name' => 'Test Item 2',
                'description' => 'Description 2',
                'status' => 'inactive',
                'metadata' => ['key3' => 'value3'],
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ],
        ];

        File::put($this->testJsonPath, json_encode($testData, JSON_PRETTY_PRINT));

        $rows = $this->sushiModel()->loadExistingData();

        expect($rows)->toHaveCount(2);
        expect($this->jsonRecordAt($rows, 1)['name'])->toBe('Test Item 1');
        expect($this->jsonRecordAt($rows, 2)['name'])->toBe('Test Item 2');
    })->group('getSushiRows', 'traits', 'sushi-json');

    it('returns empty array when file not exists', function () {
        $rows = $this->sushiModel()->getSushiRows();

        expect($rows)->toBeEmpty();
    })->group('getSushiRows', 'traits', 'sushi-json');

    it('throws exception with malformed json', function () {
        File::put($this->testJsonPath, 'invalid json content');

        $this->sushiModel()->getSushiRows();
    })
        ->throws(Exception::class, 'Syntax error')
        ->group('getSushiRows', 'traits', 'sushi-json');

    it('throws exception with non array data', function () {
        File::put($this->testJsonPath, json_encode('not an array'));

        expect($this->sushiModel()->getSushiRows(...))->toThrow(Exception::class, 'Data is not array ['.$this->testJsonPath.']');
    })->group('getSushiRows', 'traits', 'sushi-json');

    it('validates json file structure', function () {
        $validData = [
            '1' => [
                'id' => 1,
                'name' => 'Test Item',
                'status' => 'active',
            ],
        ];

        File::put($this->testJsonPath, json_encode($validData));

        $rows = $this->sushiModel()->getSushiRows();

        $row = $this->jsonRecordAt($rows, 1);
        expect($row)->toHaveKey('id');
        expect($row)->toHaveKey('name');
        expect($row)->toHaveKey('status');
    })->group('getSushiRows', 'validation', 'traits', 'sushi-json');
});

describe('Business Logic Tests', function () {
    it('handles large datasets efficiently', function () {
        $largeData = [];
        for ($i = 1; $i <= 1000; $i++) {
            $largeData[(string) $i] = [
                'id' => $i,
                'name' => "Item {$i}",
                'status' => ($i % 2) === 0 ? 'active' : 'inactive',
                'created_at' => now()->toISOString(),
            ];
        }

        File::put($this->testJsonPath, json_encode($largeData));

        $rows = $this->sushiModel()->getSushiRows();

        expect($rows)->toHaveCount(1000);
        expect($this->jsonRecordAt($rows, 1)['name'])->toBe('Item 1');
        expect($this->jsonRecordAt($rows, 1000)['name'])->toBe('Item 1000');
    })->group('performance', 'traits', 'sushi-json');

    it('preserves data types correctly', function () {
        $testData = [
            '1' => [
                'id' => 1, // integer
                'name' => 'Test Item', // string
                'active' => true, // boolean
                'price' => 19.99, // float
                'metadata' => ['key' => 'value'], // array
                'created_at' => '2024-01-01T10:00:00Z', // string datetime
            ],
        ];

        File::put($this->testJsonPath, json_encode($testData));

        $rows = $this->sushiModel()->getSushiRows();

        $row = $this->jsonRecordAt($rows, 1);
        expect($row['id'])->toBeInt();
        expect($row['name'])->toBeString();
        expect($row['active'])->toBeBool();
        expect($row['price'])->toBeFloat();
        // Sushi salva gli array in una colonna: arrivano come JSON che si decodifica nell'array originale
        $metadata = $row['metadata'];
        Assert::assertIsString($metadata);
        expect(json_decode($metadata, true))->toBe(['key' => 'value']);
        expect($row['created_at'])->toBeString();
    })->group('data-types', 'traits', 'sushi-json');
});
