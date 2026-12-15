<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// FULLTEXT only exists on MySQL/MariaDB/PostgreSQL. On SQLite the search falls back to LIKE.
return new class extends Migration
{
    private function supported(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true);
    }

    public function up(): void
    {
        if (! $this->supported()) {
            return;
        }

        Schema::table('posts', function (Blueprint $table) {
            $index = $table->fullText(['title', 'body']);

            if (DB::getDriverName() === 'pgsql') {
                $index->language('simple');
            }
        });
    }

    public function down(): void
    {
        if (! $this->supported()) {
            return;
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->dropFullText(['title', 'body']);
        });
    }
};
