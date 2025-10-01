<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('recipes', function (Blueprint $table) {
            // Add columns for storing image data
            $table->longText('image_data')->nullable()->after('image_url'); // Base64 encoded image
            $table->string('image_type')->nullable()->after('image_data'); // MIME type
            $table->string('image_name')->nullable()->after('image_type'); // Original filename
        });
    }

    public function down()
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn(['image_data', 'image_type', 'image_name']);
        });
    }
};
