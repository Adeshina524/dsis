<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wellbeing_records', function (Blueprint $table) {
            $table->decimal('agitation_score', 4, 2)->nullable()->after('psychological_score');
        });
    }

    public function down(): void
    {
        Schema::table('wellbeing_records', function (Blueprint $table) {
            $table->dropColumn('agitation_score');
        });
    }
};
