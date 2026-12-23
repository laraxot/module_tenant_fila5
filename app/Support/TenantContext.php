<?php

declare(strict_types=1);

namespace Modules\Tenant\Support;

/**
 * Tenant corrente (la ditta) per la richiesta/job in corso.
 * Isolamento dall'inizio, non per-pannello come in iTER7. Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
final class TenantContext
{
    private static ?int $tenantId = null;

    public static function set(?int $tenantId): void
    {
        self::$tenantId = $tenantId;
    }

    public static function id(): ?int
    {
        return self::$tenantId;
    }

    public static function clear(): void
    {
        self::$tenantId = null;
    }

    /**
     * Esegue fuori dal perimetro ditta (eccezione controllata,
     * ex scope acrossTenants iTER7) e ripristina il contesto.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public static function acrossTenants(callable $callback): mixed
    {
        $previous = self::$tenantId;
        self::$tenantId = null;

        try {
            return $callback();
        } finally {
            self::$tenantId = $previous;
        }
    }
}
