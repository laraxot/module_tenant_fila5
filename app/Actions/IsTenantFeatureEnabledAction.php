<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions;

use Illuminate\Support\Facades\Config;
use Modules\Tenant\Enums\TenantFeatureEnum;
use Modules\Tenant\Models\TenantFeatureSetting;

/**
 * Valore per ditta se impostato, altrimenti default di configurazione
 * (config/tenant-features.php). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
final class IsTenantFeatureEnabledAction
{
    public function execute(string $tenantId, TenantFeatureEnum $feature): bool
    {
        $setting = TenantFeatureSetting::query()
            ->where('tenant_id', $tenantId)
            ->where('feature', $feature->value)
            ->first();

        if ($setting instanceof TenantFeatureSetting) {
            return $setting->is_enabled;
        }

        return (bool) Config::get('tenant-features.defaults.'.$feature->value, false);
    }
}
