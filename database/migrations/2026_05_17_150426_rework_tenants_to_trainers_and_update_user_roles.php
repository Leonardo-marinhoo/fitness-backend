<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove foreign key and tenant_id from users
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');
            $table->string('role')->default('trainer')->change();
        });

        // Delete old seed users
        DB::table('users')->whereIn('email', ['admin@boilerplate.com', 'tenant@boilerplate.com'])->delete();

        // Drop old tenants table
        Schema::dropIfExists('tenants');

        // Create trainers table
        Schema::create('trainers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('cref')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        // Seed development users
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin',
            'email' => 'admin@fitness.com',
            'password' => Hash::make('123456'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $trainerId = DB::table('users')->insertGetId([
            'name' => 'João Silva PT',
            'email' => 'trainer@fitness.com',
            'password' => Hash::make('123456'),
            'role' => 'trainer',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('trainers')->insert([
            'user_id' => $trainerId,
            'name' => 'João Silva PT',
            'cref' => '123456-G/SP',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Student',
            'email' => 'student@fitness.com',
            'password' => Hash::make('123456'),
            'role' => 'student',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Remove seed users
        DB::table('users')->whereIn('email', ['admin@fitness.com', 'trainer@fitness.com', 'student@fitness.com'])->delete();

        // Drop trainers table
        Schema::dropIfExists('trainers');

        // Recreate tenants table
        Schema::create('tenants', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Re-add tenant_id to users
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->string('role')->default('tenant')->change();
        });

        // Re-seed old users
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Boilerplate Tenant',
            'slug' => 'boilerplate',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@boilerplate.com',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tenant',
                'email' => 'tenant@boilerplate.com',
                'password' => Hash::make('password'),
                'role' => 'tenant',
                'tenant_id' => $tenantId,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
};
