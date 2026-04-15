<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            if (! Schema::hasColumn('wishlists', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained()
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('wishlists', 'tour_package_id')) {
                $table->foreignId('tour_package_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
            }
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->unique(['user_id', 'tour_package_id']);
        });
    }

    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'tour_package_id']);

            if (Schema::hasColumn('wishlists', 'tour_package_id')) {
                $table->dropConstrainedForeignId('tour_package_id');
            }

            if (Schema::hasColumn('wishlists', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};