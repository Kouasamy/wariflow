<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('currency')->default('XOF')->after('price');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->string('currency')->default('XOF')->after('total');
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->string('currency')->default('XOF')->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('currency');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('currency');
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
    }
};
