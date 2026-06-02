<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $adminRole = Role::create(['name' => 'Admin Sekolah']);
        $guruRole = Role::create(['name' => 'Guru BK']);
        $kepsekRole = Role::create(['name' => 'Kepala Sekolah']);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@bkdigital.id',
            'password' => bcrypt('password'),
        ]);

        $superAdmin->assignRole($superAdminRole);

        // --- DUMMY DATA UNTUK PENGUJIAN ---
        $school = \App\Models\School::create([
            'name' => 'SMA Negeri 1 Contoh',
            'npsn' => '12345678',
            'email' => 'info@sman1contoh.sch.id',
        ]);

        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sman1contoh.sch.id',
            'password' => bcrypt('password'),
            'tenant_id' => $school->id,
        ]);
        $admin->assignRole($adminRole);

        // Force scope context for dummy data generation
        // To generate dummy data bound to this school, we can either mock the auth user 
        // or just insert the tenant_id explicitly. Since we use BelongsToTenant trait,
        // we can authenticate as the admin temporarily so the trait automatically assigns tenant_id.
        \Illuminate\Support\Facades\Auth::login($admin);

        \App\Models\AcademicYear::create([
            'name' => '2025/2026',
            'is_active' => true,
        ]);

        $kelasA = \App\Models\SchoolClass::create([
            'name' => 'X MIPA 1',
            'level' => 'X',
            'major' => 'MIPA',
            'homeroom_teacher_name' => 'Budi Santoso, S.Pd',
        ]);

        $kelasB = \App\Models\SchoolClass::create([
            'name' => 'X IPS 1',
            'level' => 'X',
            'major' => 'IPS',
            'homeroom_teacher_name' => 'Siti Aminah, S.Pd',
        ]);

        \App\Models\Student::create([
            'school_class_id' => $kelasA->id,
            'nis' => '1001',
            'nisn' => '0012345678',
            'name' => 'Andi Setiawan',
            'gender' => 'L',
        ]);

        \App\Models\Student::create([
            'school_class_id' => $kelasA->id,
            'nis' => '1002',
            'nisn' => '0012345679',
            'name' => 'Budi Raharjo',
            'gender' => 'L',
        ]);

        \App\Models\Student::create([
            'school_class_id' => $kelasB->id,
            'nis' => '1003',
            'nisn' => '0012345680',
            'name' => 'Citra Kirana',
            'gender' => 'P',
        ]);
    }
}
