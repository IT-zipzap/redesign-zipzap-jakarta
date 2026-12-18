<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'image_alt')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('image_alt')->nullable()->after('image');
            });
        }

        if (Schema::hasTable('blogs') && !Schema::hasColumn('blogs', 'image_alt')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('image_alt')->nullable()->after('image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'image_alt')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image_alt');
            });
        }

        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'image_alt')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropColumn('image_alt');
            });
        }
    }
};
