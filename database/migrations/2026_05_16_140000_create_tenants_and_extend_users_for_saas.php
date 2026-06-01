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
        Schema::create('tenants', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('tenant')->after('email');
            $table->foreignId('tenant_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });

        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Boilerplate Tenant',
            'slug' => 'boilerplate-tenant',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $password = Hash::make('123456');
        $now = now();

        DB::table('users')->insert([
            [
                'name' => 'Super Admin',
                'email' => 'admin@boilerplate.com',
                'role' => 'super_admin',
                'tenant_id' => null,
                'password' => $password,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Tenant User',
                'email' => 'tenant@boilerplate.com',
                'role' => 'tenant',
                'tenant_id' => $tenantId,
                'password' => $password,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('users')->whereIn('email', [
            'admin@boilerplate.com',
            'tenant@boilerplate.com',
        ])->delete();

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropColumn('role');
        });

        Schema::dropIfExists('tenants');
    }
};
