<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reseller_transactions', function (Blueprint $table) {
            $table->boolean('is_retur')->default(false)->after('grand_total');
            $table->string('original_invoice')->nullable()->after('is_retur');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reseller_transactions', function (Blueprint $table) {
            $table->dropColumn(['is_retur', 'original_invoice']);
        });
    }
};
