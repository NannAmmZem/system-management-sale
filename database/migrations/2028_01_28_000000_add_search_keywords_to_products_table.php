<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('search_keywords')->nullable();
        });

        DB::table('products')
            ->whereRaw('LOWER(name_en) = ?', ['banana'])
            ->update(['search_keywords' => 'banana, bananas, fruit, fruits, ផ្លែឈើ, ចេក']);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('search_keywords');
        });
    }
};
