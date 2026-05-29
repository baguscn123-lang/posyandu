<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Posyandu;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Buat Roles ──────────────────────────────────────────
        $roleAdmin  = Role::firstOrCreate(['name' => 'admin',  'guard_name' => 'web']);
        $roleKader  = Role::firstOrCreate(['name' => 'kader',  'guard_name' => 'web']);
        $roleOrtu   = Role::firstOrCreate(['name' => 'ortu',   'guard_name' => 'web']);

        // ── Buat Permissions ─────────────────────────────────────
        $permissions = [
            // Balita
            'view balita', 'create balita', 'edit balita', 'delete balita',
            // Pengukuran
            'view pengukuran', 'create pengukuran', 'edit pengukuran', 'delete pengukuran',
            // Posyandu
            'view posyandu', 'create posyandu', 'edit posyandu', 'delete posyandu',
            // User
            'view user', 'create user', 'edit user', 'delete user',
            // Laporan
            'view laporan', 'export laporan',
            // Jadwal
            'view jadwal', 'create jadwal', 'edit jadwal', 'delete jadwal',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ── Assign Permissions to Roles ──────────────────────────
        $roleAdmin->givePermissionTo(Permission::all());

        $roleKader->givePermissionTo([
            'view balita', 'create balita', 'edit balita',
            'view pengukuran', 'create pengukuran', 'edit pengukuran',
            'view laporan', 'export laporan',
            'view jadwal',
        ]);

        $roleOrtu->givePermissionTo([
            'view balita',
            'view pengukuran',
            'view jadwal',
        ]);

        // ── Buat Posyandu Sample ──────────────────────────────────
        $posyandu1 = Posyandu::firstOrCreate(
            ['kode' => 'POS-001'],
            [
                'nama'             => 'Posyandu Melati',
                'alamat'           => 'Jl. Mawar No. 10',
                'kelurahan'        => 'Sukajadi',
                'kecamatan'        => 'Bogor Tengah',
                'kota'             => 'Kota Bogor',
                'penanggung_jawab' => 'Bidan Sari',
                'telepon'          => '081234567890',
                'status'           => 'active',
            ]
        );

        $posyandu2 = Posyandu::firstOrCreate(
            ['kode' => 'POS-002'],
            [
                'nama'             => 'Posyandu Mawar',
                'alamat'           => 'Jl. Melati No. 5',
                'kelurahan'        => 'Tanah Sareal',
                'kecamatan'        => 'Tanah Sareal',
                'kota'             => 'Kota Bogor',
                'penanggung_jawab' => 'Bidan Rini',
                'telepon'          => '081234567893',
                'status'           => 'active',
            ]
        );

        // ── Buat User Admin ──────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@posyandu.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
                'phone'    => '081234567890',
                'status'   => 'active',
            ]
        );
        $admin->assignRole('admin');

        // ── Buat User Kader ──────────────────────────────────────
        $kader = User::firstOrCreate(
            ['email' => 'kader@posyandu.id'],
            [
                'name'     => 'Kader Melati',
                'password' => Hash::make('password'),
                'phone'    => '081234567891',
                'status'   => 'active',
            ]
        );
        $kader->assignRole('kader');

        // Hubungkan kader ke Posyandu Melati
        $kader->kaderPosyandus()->syncWithoutDetaching([
            $posyandu1->id => [
                'status'    => 'active',
                'joined_at' => now(),
            ],
        ]);

        // ── Buat User Orang Tua ───────────────────────────────────
        $ortu = User::firstOrCreate(
            ['email' => 'ortu@posyandu.id'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone'    => '081234567892',
                'status'   => 'active',
            ]
        );
        $ortu->assignRole('ortu');

        $this->command->info('');
        $this->command->info('✅ Seeder selesai!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['admin', 'admin@posyandu.id', 'password'],
                ['kader', 'kader@posyandu.id', 'password'],
                ['ortu',  'ortu@posyandu.id',  'password'],
            ]
        );
    }
}