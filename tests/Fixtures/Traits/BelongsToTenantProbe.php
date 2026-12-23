<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Fixtures\Traits;

use Modules\Tenant\Models\Traits\BelongsToTenant;

/**
 * Consumatore di `BelongsToTenant` in questo progetto: i modelli di dominio che lo usano stanno in altri progetti.
 *
 * @property string|null $name
 */
final class BelongsToTenantProbe extends TenantPhpstanProbeModel
{
    use BelongsToTenant;

    protected $connection = 'tenant_probe';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'tenant_id',
    ];
}
