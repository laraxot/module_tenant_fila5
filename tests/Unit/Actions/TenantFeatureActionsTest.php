<?php

declare(strict_types=1);

use Modules\Tenant\Actions\IsTenantFeatureEnabledAction;
use Modules\Tenant\Actions\SetTenantFeatureAction;
use Modules\Tenant\Enums\TenantFeatureEnum;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

// base_quaeris_fila5#1313: con `tenant_id` intero questi due UUID diventavano lo stesso numero (19).
const TENANT_FEATURE_UUID_A = '019a2a87-69fc-7fba-973f-39fe5bbb69d9';
const TENANT_FEATURE_UUID_B = '019a2a88-6a00-7d58-bf0d-d72ab89fd405';

test('la funzione accesa per un gestore non si accende per un altro con lo stesso prefisso', function (): void {
    config(['tenant-features.defaults.'.TenantFeatureEnum::VoiceQuote->value => false]);

    $setting = app(SetTenantFeatureAction::class)->execute(TENANT_FEATURE_UUID_A, TenantFeatureEnum::VoiceQuote, true);
    $enabled = app(IsTenantFeatureEnabledAction::class);

    expect($setting->fresh()?->tenant_id)->toBe(TENANT_FEATURE_UUID_A)
        ->and($enabled->execute(TENANT_FEATURE_UUID_A, TenantFeatureEnum::VoiceQuote))->toBeTrue()
        ->and($enabled->execute(TENANT_FEATURE_UUID_B, TenantFeatureEnum::VoiceQuote))->toBeFalse();
});

test('spegnere la funzione aggiorna la riga del gestore invece di aggiungerne una', function (): void {
    $set = app(SetTenantFeatureAction::class);
    $first = $set->execute(TENANT_FEATURE_UUID_A, TenantFeatureEnum::DealPipeline, true);
    $second = $set->execute(TENANT_FEATURE_UUID_A, TenantFeatureEnum::DealPipeline, false);

    expect($second->getKey())->toBe($first->getKey())
        ->and(app(IsTenantFeatureEnabledAction::class)->execute(TENANT_FEATURE_UUID_A, TenantFeatureEnum::DealPipeline))->toBeFalse();
});
