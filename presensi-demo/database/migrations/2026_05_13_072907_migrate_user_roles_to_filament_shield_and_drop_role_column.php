<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use App\Models\User;

return new class extends Migration
{
    
    public function up(): void
    {
       if (! Schema::hasTable('roles') || ! Schema::hasTable('permisions')) {
        return;
       }

       $adminRole = Role::firstOrCreate(['name' => 'admin']);
       $employeeRole = Role::firstOrCreate(['name' => 'employee']);

       if (Schema::hasColumn('users', 'role')) {
          User::query()
          ->select(['id', 'role'])
          ->chunkById(200, function ($users) use ($adminRole, $employeeRole) {
              foreach ($users as $user) {
                 $roleName = $user->role === 'admin' ? 'admin' : 'employee';
                    $user->assignRole($roleName);
              }
          });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
       }
    }

    public function down(): void
    {
        if (! Schema:: hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'employee'])->default('employee')->after('employee_id');
            });
        }
    }
};
