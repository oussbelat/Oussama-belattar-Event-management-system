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
        // Check if columns exist, if not add them
        if (!Schema::hasColumn('events', 'event_time')) {
            Schema::table('events', function (Blueprint $table) {
                $table->datetime('event_time')->nullable()->after('description');
            });
        }
        
        if (!Schema::hasColumn('events', 'place')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('place')->nullable()->after('event_time');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'event_time')) {
                $table->dropColumn('event_time');
            }
            if (Schema::hasColumn('events', 'place')) {
                $table->dropColumn('place');
            }
        });
    }
};
