<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Separa el tipo combinado "diplomado_maestria" en "diplomado" y "maestria"
     * (ambos valen 8.0 pts, pero el manual UES los trata como opciones distintas).
     * Los registros existentes se migran a "diplomado" por defecto, ya que no hay
     * forma de saber cuál de los dos se registró originalmente.
     */
    public function up(): void
    {
        DB::statement("UPDATE credenciales_capacitacion SET tipo = 'diplomado' WHERE tipo = 'diplomado_maestria'");

        DB::statement('ALTER TABLE credenciales_capacitacion DROP CONSTRAINT IF EXISTS credenciales_capacitacion_tipo_check');
        DB::statement("ALTER TABLE credenciales_capacitacion ADD CONSTRAINT credenciales_capacitacion_tipo_check CHECK (tipo IN ('curso', 'diplomado', 'maestria'))");
    }

    public function down(): void
    {
        DB::statement("UPDATE credenciales_capacitacion SET tipo = 'diplomado_maestria' WHERE tipo IN ('diplomado', 'maestria')");

        DB::statement('ALTER TABLE credenciales_capacitacion DROP CONSTRAINT IF EXISTS credenciales_capacitacion_tipo_check');
        DB::statement("ALTER TABLE credenciales_capacitacion ADD CONSTRAINT credenciales_capacitacion_tipo_check CHECK (tipo IN ('curso', 'diplomado_maestria'))");
    }
};
