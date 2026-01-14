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
        Schema::create('gallery_album', function (Blueprint $table) {
            $table->id('AlbumID');
            $table->string('NamaAlbum', 255);
            $table->text('Deskripsi')->nullable();
            $table->date('TanggalDibuat');
            $table->unsignedBigInteger('UserID');
            $table->timestamps();
            
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_album');
    }
};
