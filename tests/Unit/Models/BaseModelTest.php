<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Models\BaseModel;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->tenantBaseModel = new class extends BaseModel
    {
        protected $table = 'test_tenant_table';
    };
});

test('base model extends eloquent model', function () {
    expect(is_a($this->tenantBaseModel, Model::class))->toBeTrue();
});

test('base model has correct table name', function () {
    expect($this->tenantBaseModel->getTable())->toBe('test_tenant_table');
});

test('base model can be instantiated', function () {
    expect(is_a($this->tenantBaseModel, BaseModel::class))->toBeTrue();
});

test('base model has proper inheritance chain', function () {
    expect(is_a($this->tenantBaseModel, BaseModel::class))->toBeTrue();
    expect(is_a($this->tenantBaseModel, Model::class))->toBeTrue();
});

test('base model has timestamps enabled', function () {
    expect($this->tenantBaseModel->usesTimestamps())->toBeTrue();
});
