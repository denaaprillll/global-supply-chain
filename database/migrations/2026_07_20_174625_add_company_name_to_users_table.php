<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 1. Add company_name column (nullable string)
     * 2. Migrate existing data: copy position → company_name for all users
     * 3. Leave position intact for future use as job title
     */
    public function up(): void
    {
        // Step 1: Add company_name column after position
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_name', 255)->nullable()->after('position');
        });

        // Step 2: Migrate existing data — copy position → company_name
        // Only migrate rows where position is not null (old registrations stored company there)
        DB::table('users')
            ->whereNotNull('position')
            ->update([
                'company_name' => DB::raw('`position`'),
                // Clear position since it was only used for company name
                // (set to NULL — position is now reserved for job title)
                'position'     => null,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore: copy company_name back into position before dropping column
        DB::table('users')
            ->whereNotNull('company_name')
            ->update([
                'position'    => DB::raw('`company_name`'),
            ]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('company_name');
        });
    }
};
