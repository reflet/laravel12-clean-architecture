<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'uuid')) {
                $table->uuid('uuid')->after('id')->unique();
            }
        });

        if (Schema::hasColumn('users', 'uuid')) {
            $users = DB::table('users')
                ->whereNull('uuid')
                ->orWhere('uuid', '')
                ->pluck('id');

            foreach ($users as $id) {
                DB::table('users')
                    ->where('id', $id)
                    ->update(['uuid' => Str::uuid()->toString()]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'uuid')) {
                $table->dropUnique('users_uuid_unique');
                $table->dropColumn('uuid');
            }
        });
    }
};
