<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit;

use Modules\Tenant\Enums\TenantFeature;
use Modules\Tenant\Support\TenantContext;
use PHPUnit\Framework\TestCase;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
final class TenantFeatureTest extends TestCase
{
    protected function tearDown(): void
    {
        TenantContext::clear();
        parent::tearDown();
    }

    public function test_feature_codes_are_stable(): void
    {
        self::assertContains('whatsapp_channel', TenantFeature::values());
        self::assertSame(TenantFeature::CustomerGuestLink, TenantFeature::from('customer_guest_link'));
    }

    public function test_context_across_tenants_restores_previous(): void
    {
        TenantContext::set(7);

        $inside = TenantContext::acrossTenants(static fn (): ?int => TenantContext::id());

        self::assertNull($inside);
        self::assertSame(7, TenantContext::id());
    }
}
