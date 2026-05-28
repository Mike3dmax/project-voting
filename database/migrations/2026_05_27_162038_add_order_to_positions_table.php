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
        Schema::table('positions', function (Blueprint $table) {
            $table->integer('sort_order')->default(0)->after('name');
        });

        DB::table('positions')->where('name', 'President')->update(['sort_order' => 1]);
        DB::table('positions')->where('name', 'Vice President')->update(['sort_order' => 2]);
        DB::table('positions')->where('name', 'Secretary')->update(['sort_order' => 3]);
        DB::table('positions')->where('name', 'Treasurer')->update(['sort_order' => 4]);
        DB::table('positions')->where('name', 'Auditor')->update(['sort_order' => 5]);
        DB::table('positions')->where('name', 'P.I.O')->update(['sort_order' => 6]);
        DB::table('positions')->where('name', 'Business Manager')->update(['sort_order' => 7]);
        DB::table('positions')->where('name', 'Senator')->update(['sort_order' => 8]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
