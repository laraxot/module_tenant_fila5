<?php

declare(strict_types=1);

namespace Modules\Tenant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Tenant\Enums\TenantFeatureEnum;

/**
 * Funzione accesa/spenta per una ditta (ex Platform iTER7:
 * PlatformSetting/AccountFeatures). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 *
 * @property int $id
 * @property string $tenant_id
 * @property TenantFeatureEnum $feature
 * @property bool $is_enabled
 * @property array<string, mixed>|null $config
 */
final class TenantFeatureSetting extends Model
{
    protected $table = 'tenant_feature_settings';

    /** @var list<string> */
    protected $fillable = ['tenant_id', 'feature', 'is_enabled', 'config'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'feature' => TenantFeatureEnum::class,
            'is_enabled' => 'boolean',
            'config' => 'array',
        ];
    }

    /** @return BelongsTo<Tenant, $this> */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
