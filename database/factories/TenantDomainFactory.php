<?php

declare(strict_types=1);

namespace Modules\Tenant\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Tenant\Models\TenantDomain;

/**
 * @extends Factory<TenantDomain>
 */
class TenantDomainFactory extends Factory
{
    protected $model = TenantDomain::class;

    /**
     * Define the model's default state.
     */
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->slug().'.example.test'; // #172: dominio riservato, mai plausibile

        return [
            'id' => $name, // come GetDomainsArrayAction: senza id la riga non si ritrova
            'name' => $name,
        ];
    }
}
