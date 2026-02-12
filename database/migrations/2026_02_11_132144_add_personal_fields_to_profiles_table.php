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
        Schema::table('profiles', function (Blueprint $table): void {
            $table->date('date_of_birth')->nullable()->after('name');
            $table->string('place_of_birth')->nullable()->after('date_of_birth');
            $table->string('marital_status')->nullable()->after('place_of_birth');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'date_of_birth',
                'place_of_birth',
                'marital_status',
            ]);
        });
    }
};
