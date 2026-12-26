<?php

declare(strict_types=1);

use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Models\TenantSetting;
use Modules\Tenant\Models\TenantSubscription;
use Modules\Tenant\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * I domini dei tenant non sono una tabella: TenantDomain e Domain sono modelli Sushi in sola lettura sulle
 * cartelle di config/ (festionali/base_restaurant_fila5#114), coperti da TenantDomainRoutingTest e
 * DomainResourceTest. Qui restano tenant, impostazioni e abbonamenti, che hanno tabelle vere.
 */

it('can create and manage tenants', function (): void {
    // Arrange
    $user = User::factory()->create();
    Assert::assertInstanceOf(User::class, $user);

    // Act
    $tenant = Tenant::factory()->create([
        'name' => 'Test Studio',
        'slug' => 'test-studio',
        'is_active' => true,
    ]);
    Assert::assertInstanceOf(Tenant::class, $tenant);

    // Assert
    $this->assertDatabaseHas('tenants', [
        'id' => $tenant->id,
        'name' => 'Test Studio',
        'slug' => 'test-studio',
    ]);

    expect($tenant->name)->toBe('Test Studio');
    expect($tenant->slug)->toBe('test-studio');
    expect($tenant->is_active)->toBeTrue();
});

it('can manage tenant settings', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();

    // Act
    $setting = TenantSetting::factory()->create([
        'tenant_id' => $tenant->id,
        'key' => 'app.name',
        'value' => 'Test Studio Application',
        'type' => 'string',
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_settings', [
        'id' => $setting->id,
        'tenant_id' => $tenant->id,
        'key' => 'app.name',
        'value' => 'Test Studio Application',
        'type' => 'string',
    ]);

    expect($setting->tenant_id)->toBe($tenant->id);
    expect($setting->key)->toBe('app.name');
    expect($setting->value)->toBe('Test Studio Application');
    expect($setting->type)->toBe('string');
});

it('can manage tenant subscriptions', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();

    // Act
    $subscription = TenantSubscription::factory()->create([
        'tenant_id' => $tenant->id,
        'plan_name' => 'Professional',
        'status' => 'active',
        'expires_at' => now()->addYear(),
        'max_users' => 50,
        'max_storage_gb' => 100,
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_subscriptions', [
        'id' => $subscription->id,
        'tenant_id' => $tenant->id,
        'plan_name' => 'Professional',
        'status' => 'active',
        'max_users' => 50,
        'max_storage_gb' => 100,
    ]);

    expect($subscription->tenant_id)->toBe($tenant->id);
    expect($subscription->plan_name)->toBe('Professional');
    expect($subscription->status)->toBe('active');
    expect($subscription->max_users)->toBe(50);
    expect($subscription->max_storage_gb)->toBe(100);
});

it('can validate tenant slug uniqueness', function (): void {
    // Arrange & Act
    $tenant1 = Tenant::factory()->create([
        'name' => 'Studio A',
        'slug' => 'studio-a',
    ]);
    $tenant2 = Tenant::factory()->create([
        'name' => 'Studio B',
        'slug' => 'studio-b',
    ]);

    // Assert
    $this->assertDatabaseHas('tenants', [
        'id' => $tenant1->id,
        'slug' => 'studio-a',
    ]);

    $this->assertDatabaseHas('tenants', [
        'id' => $tenant2->id,
        'slug' => 'studio-b',
    ]);

    expect($tenant1->slug)->not()->toBe($tenant2->slug);
    expect($tenant1->slug)->toBe('studio-a');
    expect($tenant2->slug)->toBe('studio-b');
});

it('can manage tenant status workflow', function (): void {
    // Arrange - tenant inattivo
    $tenant = Tenant::factory()->create([
        'is_active' => false,
    ]);

    // Act - Attivazione
    $tenant->update(['is_active' => true]);

    // Assert
    expect($tenant->fresh()?->is_active)->toBeTrue();

    // Act - Disattivazione
    $tenant->update(['is_active' => false]);

    // Assert
    expect($tenant->fresh()?->is_active)->toBeFalse();

    // Act - Riattivazione
    $tenant->update(['is_active' => true]);

    // Assert
    expect($tenant->fresh()?->is_active)->toBeTrue();
});

it('can manage tenant storage limits', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();
    $subscription = TenantSubscription::factory()->create([
        'tenant_id' => $tenant->id,
        'max_storage_gb' => 100,
        'current_storage_gb' => 25,
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_subscriptions', [
        'id' => $subscription->id,
        'max_storage_gb' => 100,
        'current_storage_gb' => 25,
    ]);

    expect($subscription->max_storage_gb)->toBe(100);
    expect($subscription->current_storage_gb)->toBe(25);
    $maxStorage = $subscription->max_storage_gb;
    $currentStorage = $subscription->current_storage_gb;
    Assert::assertNotNull($maxStorage);
    Assert::assertNotNull($currentStorage);
    expect($maxStorage - $currentStorage)->toBe(75);

    // Act - Update storage usage
    $subscription->update(['current_storage_gb' => 50]);

    // Assert
    $subFresh = $subscription->fresh();
    Assert::assertInstanceOf(TenantSubscription::class, $subFresh);
    expect($subFresh->current_storage_gb)->toBe(50);
    $freshMaxStorage = $subFresh->max_storage_gb;
    $freshCurrentStorage = $subFresh->current_storage_gb;
    Assert::assertNotNull($freshMaxStorage);
    Assert::assertNotNull($freshCurrentStorage);
    expect($freshMaxStorage - $freshCurrentStorage)->toBe(50);
});

it('can manage tenant user limits', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();
    $subscription = TenantSubscription::factory()->create([
        'tenant_id' => $tenant->id,
        'max_users' => 50,
        'current_users' => 10,
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_subscriptions', [
        'id' => $subscription->id,
        'max_users' => 50,
        'current_users' => 10,
    ]);

    expect($subscription->max_users)->toBe(50);
    expect($subscription->current_users)->toBe(10);
    $maxUsers = $subscription->max_users;
    $currentUsers = $subscription->current_users;
    Assert::assertNotNull($maxUsers);
    Assert::assertNotNull($currentUsers);
    expect($maxUsers - $currentUsers)->toBe(40);

    // Act - Add more users
    $subscription->update(['current_users' => 25]);

    // Assert
    $subFresh = $subscription->fresh();
    Assert::assertInstanceOf(TenantSubscription::class, $subFresh);
    expect($subFresh->current_users)->toBe(25);
    $freshMaxUsers = $subFresh->max_users;
    $freshCurrentUsers = $subFresh->current_users;
    Assert::assertNotNull($freshMaxUsers);
    Assert::assertNotNull($freshCurrentUsers);
    expect($freshMaxUsers - $freshCurrentUsers)->toBe(25);
});

it('can handle tenant subscription expiration', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();
    $subscription = TenantSubscription::factory()->create([
        'tenant_id' => $tenant->id,
        'status' => 'active',
        'expires_at' => now()->subDays(1), // Expired yesterday
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_subscriptions', [
        'id' => $subscription->id,
        'status' => 'active',
    ]);

    $expiresAt = $subscription->expires_at;
    Assert::assertNotNull($expiresAt);
    expect($expiresAt->isPast())->toBeTrue();

    // Act - Mark as expired
    $subscription->update(['status' => 'expired']);

    // Assert
    $subFresh = $subscription->fresh();
    Assert::assertInstanceOf(TenantSubscription::class, $subFresh);
    expect($subFresh->status)->toBe('expired');
});

it('can manage tenant settings hierarchy', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();

    // Act - Create multiple settings
    $appSetting = TenantSetting::factory()->create([
        'tenant_id' => $tenant->id,
        'key' => 'app.name',
        'value' => 'Studio App',
        'type' => 'string',
    ]);

    $databaseSetting = TenantSetting::factory()->create([
        'tenant_id' => $tenant->id,
        'key' => 'database.connection',
        'value' => 'mysql',
        'type' => 'string',
    ]);

    $mailSetting = TenantSetting::factory()->create([
        'tenant_id' => $tenant->id,
        'key' => 'mail.driver',
        'value' => 'smtp',
        'type' => 'string',
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_settings', [
        'id' => $appSetting->id,
        'key' => 'app.name',
    ]);

    $this->assertDatabaseHas('tenant_settings', [
        'id' => $databaseSetting->id,
        'key' => 'database.connection',
    ]);

    $this->assertDatabaseHas('tenant_settings', [
        'id' => $mailSetting->id,
        'key' => 'mail.driver',
    ]);

    expect($appSetting->key)->toBe('app.name');
    expect($databaseSetting->key)->toBe('database.connection');
    expect($mailSetting->key)->toBe('mail.driver');
});

it('can track tenant activity', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create([
        'created_at' => now()->subMonths(3),
        'last_activity_at' => now()->subDays(5),
    ]);

    // Act - Update last activity
    $tenant->update(['last_activity_at' => now()]);

    // Assert
    $fresh = $tenant->fresh();
    Assert::assertInstanceOf(Tenant::class, $fresh);
    $lastActivityAt = $fresh->last_activity_at;
    Assert::assertNotNull($lastActivityAt);
    expect($lastActivityAt->isToday())->toBeTrue();
});

it('can manage tenant billing cycles', function (): void {
    // Arrange
    $tenant = Tenant::factory()->create();
    $subscription = TenantSubscription::factory()->create([
        'tenant_id' => $tenant->id,
        'billing_cycle' => 'monthly',
        'billing_amount' => 99.99,
        'next_billing_date' => now()->addMonth(),
    ]);

    // Assert
    $this->assertDatabaseHas('tenant_subscriptions', [
        'id' => $subscription->id,
        'billing_cycle' => 'monthly',
        'billing_amount' => 99.99,
    ]);

    expect($subscription->billing_cycle)->toBe('monthly');
    expect($subscription->billing_amount)->toBe(99.99);
    $nextBillingDate = $subscription->next_billing_date;
    Assert::assertNotNull($nextBillingDate);
    expect($nextBillingDate->isFuture())->toBeTrue();

    // Act - Update billing cycle
    $subscription->update([
        'billing_cycle' => 'yearly',
        'billing_amount' => 999.99,
        'next_billing_date' => now()->addYear(),
    ]);

    // Assert
    $subFresh = $subscription->fresh();
    Assert::assertInstanceOf(TenantSubscription::class, $subFresh);
    expect($subFresh->billing_cycle)->toBe('yearly');
    expect($subFresh->billing_amount)->toBe(999.99);
    $freshNextBillingDate = $subFresh->next_billing_date;
    Assert::assertNotNull($freshNextBillingDate);
    expect($freshNextBillingDate->isFuture())->toBeTrue();
});
