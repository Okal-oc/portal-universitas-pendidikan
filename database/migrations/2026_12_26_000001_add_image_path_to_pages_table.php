<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'image_path')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->string('image_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'image_path')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->dropColumn('image_path');
            });
        }
    }
};
