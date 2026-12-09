<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            if (!Schema::hasColumn('votes', 'is_locked')) {
                $table->boolean('is_locked')->default(false)->after('payment_status')->index();
            }
            if (!Schema::hasColumn('votes', 'ipaymu_trx_id')) {
                $table->string('ipaymu_trx_id', 64)->nullable()->after('payment_ref');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            if (Schema::hasColumn('votes', 'is_locked')) {
                $table->dropColumn('is_locked');
            }
            if (Schema::hasColumn('votes', 'ipaymu_trx_id')) {
                $table->dropColumn('ipaymu_trx_id');
            }
        });
    }
};
