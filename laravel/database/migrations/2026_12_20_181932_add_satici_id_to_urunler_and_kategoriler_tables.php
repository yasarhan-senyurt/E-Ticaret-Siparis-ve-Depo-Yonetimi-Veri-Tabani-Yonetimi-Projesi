<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Kategoriler', function (Blueprint $table) {
            $table->integer('satici_id')->nullable()->after('kategori_id');
            $table->foreign('satici_id')
                ->references('kullanici_id')
                ->on('Kullanicilar');
        });

        Schema::table('Urunler', function (Blueprint $table) {
            $table->integer('satici_id')->nullable()->after('urun_id');
            $table->foreign('satici_id')
                ->references('kullanici_id')
                ->on('Kullanicilar');
        });

        // Mevcut kategorileri eski yöneticiye bağla.
        DB::table('Kategoriler')
            ->whereNull('satici_id')
            ->update(['satici_id' => 1]);

        // Mevcut ürünleri eski yöneticiye bağla.
        DB::table('Urunler')
            ->whereNull('satici_id')
            ->update(['satici_id' => 1]);
    }

    public function down(): void
    {
        Schema::table('Urunler', function (Blueprint $table) {
            $table->dropForeign(['satici_id']);
            $table->dropColumn('satici_id');
        });

        Schema::table('Kategoriler', function (Blueprint $table) {
            $table->dropForeign(['satici_id']);
            $table->dropColumn('satici_id');
        });
    }
};
