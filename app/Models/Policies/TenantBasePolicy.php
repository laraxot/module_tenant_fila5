<?php

declare(strict_types=1);

namespace Modules\Tenant\Models\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredFilamentAbilities;

abstract class TenantBasePolicy
{
    // Abilita' di massa/relazioni negate come in XotBasePolicy
    // (laraxot/module_quaeris_fila5#104, quarto giro): senza il metodo
    // Filament le considera consentite a chi ha viewAny. Il bypass di
    // before() (super-admin e, dove dichiarato, admin del modulo) resta.
    use DeniesUndeclaredFilamentAbilities;
    use HandlesAuthorization;

    public function xlsExport(UserContract $_user): bool
    {
        return false;
    }

    public function graduatoriaPdf(UserContract $_user): bool
    {
        return false;
    }

    public function before(UserContract $user, string $ability): ?bool
    {
        if ($ability !== '' && $user->hasRole('super-admin')) {
            return true;
        }

        // Il ruolo che apre il pannello del modulo gestisce tutto il modulo (ADR Xot module-admin-role-policy-bypass).
        if ($user->hasRole('tenant::admin')) {
            return true;
        }

        return null;
    }
}
