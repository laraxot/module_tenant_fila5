<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions;

use Modules\Tenant\Enums\TenantFeatureEnum;
use Modules\Tenant\Models\TenantFeatureSetting;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
final class SetTenantFeatureAction
{
    /** @param array<string, mixed>|null $config */
    public function execute(string $tenantId, TenantFeatureEnum $feature, bool $isEnabled, ?array $config = null): TenantFeatureSetting
    {
        return TenantFeatureSetting::query()->updateOrCreate(
            ['tenant_id' => $tenantId, 'feature' => $feature->value],
            ['is_enabled' => $isEnabled, 'config' => $config],
        );
    }
}
