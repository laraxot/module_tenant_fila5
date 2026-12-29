<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Tenant\Enums\TenantFeatureEnum;
use Modules\Tenant\Support\TenantContext;
use PHPUnit\Framework\TestCase;

use function Safe\class_implements;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
final class TenantFeatureEnumTest extends TestCase
{
    protected function tearDown(): void
    {
        TenantContext::clear();
        parent::tearDown();
    }

    public function test_feature_codes_are_stable(): void
    {
        self::assertContains('whatsapp_channel', TenantFeatureEnum::values());
        self::assertSame(TenantFeatureEnum::CustomerGuestLink, TenantFeatureEnum::from('customer_guest_link'));
    }

    public function test_context_across_tenants_restores_previous(): void
    {
        TenantContext::set(7);

        $inside = TenantContext::acrossTenants(static fn (): ?int => TenantContext::id());

        self::assertNull($inside);
        self::assertSame(7, TenantContext::id());
    }

    public function test_enum_contract_and_translations(): void
    {
        // Contratti Filament dichiarati dall'enum: senza, select e badge non mostrano etichetta, colore e icona.
        $interfaces = class_implements(TenantFeatureEnum::class);
        self::assertArrayHasKey(HasLabel::class, $interfaces);
        self::assertArrayHasKey(HasColor::class, $interfaces);
        self::assertArrayHasKey(HasIcon::class, $interfaces);
        foreach (['it', 'en', 'de'] as $locale) {
            $translations = require __DIR__.'/../../lang/'.$locale.'/tenant_feature_enum.php';
            foreach (TenantFeatureEnum::cases() as $case) {
                foreach (['label', 'color', 'icon', 'description'] as $attribute) {
                    self::assertNotEmpty(data_get($translations, 'values.'.$case->value.'.'.$attribute), $locale.' '.$case->value.' '.$attribute);
                }
            }
        }
    }
}
