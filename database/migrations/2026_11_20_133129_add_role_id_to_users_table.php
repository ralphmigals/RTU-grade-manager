<?php

use App\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (UserRole::cases() as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role->value],
                [
                    'label' => $role->label(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }

        $studentRoleId = DB::table('roles')->where('name', UserRole::Student->value)->value('id');

        Schema::table('users', function (Blueprint $table) use ($studentRoleId): void {
            $table->foreignId('role_id')
                ->after('email')
                ->default($studentRoleId)
                ->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
