<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Tenant\Models\TenantFeatureSetting;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione unica di `tenant_feature_settings`. Migrata da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattata ai confini Laraxot.
 *
 * Rigira con timestamp nuovo (prima 2026_12_23_120001) perche' `tenant_id` era intero mentre `tenants.id` e' una
 * stringa: MySQL non rigoroso avrebbe tenuto le sole cifre iniziali dell'UUID e due gestori con lo stesso prefisso
 * avrebbero condiviso le funzioni attive (base_quaeris_fila5#1313, stesso difetto della #1312).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TenantFeatureSetting::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_id', 36)->index();
            $table->string('feature', 64);
            $table->boolean('is_enabled')->default(false);
            $table->json('config')->nullable();
            $table->unique(['tenant_id', 'feature']);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            if ($this->isIntegerColumn('tenant_id')) {
                $table->string('tenant_id', 36)->change();
            }
            $this->updateTimestamps($table);
        });
    }

    /** Vuoto di proposito: quello ereditato eliminerebbe la tabella, che esisteva prima di questa versione della migrazione. */
    public function down(): void
    {
    }
};
