<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            if (!Schema::hasColumn('equipments', 'umisteni')) {
                $table->string('umisteni')->nullable()->after('stav');
            }
            if (!Schema::hasColumn('equipments', 'popis')) {
                $table->text('popis')->nullable()->after('umisteni');
            }
        });
    }

    public function down(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            $table->dropColumn(['umisteni', 'popis']);
        });
    }
};