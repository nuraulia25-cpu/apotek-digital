<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('seeder user bersifat idempoten dan menghasilkan akun superadmin serta admin', function () {
    $this->seed(UserSeeder::class);
    $this->seed(UserSeeder::class);

    expect(User::count())->toBe(4);
    expect(User::where('role', 'Superadmin')->count())->toBe(2);
    expect(User::where('role', 'Admin')->count())->toBe(2);
});

test('superadmin dan admin hasil seeder dapat login ke aplikasi', function () {
    $this->seed([UserSeeder::class, SettingSeeder::class]);

    $this->post('/login', [
        'email' => 'superadmin@gmail.com',
        'password' => '123',
    ])->assertRedirect('/');

    $this->assertAuthenticated();
    $this->post('/logout');

    $this->post('/login', [
        'email' => 'admin@gmail.com',
        'password' => '123',
    ])->assertRedirect('/');

    $this->assertAuthenticated();
});

test('admin ditolak dengan status 403 saat mengakses manajemen user', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $target = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)->get('/user')->assertForbidden();
    $this->actingAs($admin)->get('/user/create')->assertForbidden();
    $this->actingAs($admin)->post('/user', [])->assertForbidden();
    $this->actingAs($admin)->get("/user/{$target->id}/edit")->assertForbidden();
    $this->actingAs($admin)->put("/user/{$target->id}", [])->assertForbidden();
    $this->actingAs($admin)->delete("/user/{$target->id}")->assertForbidden();
});

test('superadmin dapat melakukan crud user lengkap dengan validasi bahasa indonesia', function () {
    $superadmin = User::factory()->create(['role' => 'Superadmin']);

    // Create & Store validation
    $this->actingAs($superadmin)
        ->post('/user', [
            'name' => '',
            'email' => 'bukan-email',
            'password' => '123',
            'password_confirmation' => '456',
            'role' => 'InvalidRole',
        ])
        ->assertSessionHasErrors(['name', 'email', 'password', 'role']);

    // Store valid
    $this->actingAs($superadmin)
        ->post('/user', [
            'name' => 'Staf Farmasi Baru',
            'email' => 'staf@apotekdigital.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'Admin',
        ])
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    $created = User::where('email', 'staf@apotekdigital.id')->firstOrFail();

    // Index & Show
    $this->actingAs($superadmin)->get('/user')->assertOk()->assertSee('Staf Farmasi Baru');
    $this->actingAs($superadmin)->get("/user/{$created->id}")->assertOk()->assertSee('staf@apotekdigital.id');

    // Edit & Update
    $this->actingAs($superadmin)->get("/user/{$created->id}/edit")->assertOk();
    $this->actingAs($superadmin)
        ->put("/user/{$created->id}", [
            'name' => 'Staf Farmasi Diubah',
            'email' => 'staf@apotekdigital.id',
            'role' => 'Admin',
        ])
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    expect($created->fresh()->name)->toBe('Staf Farmasi Diubah');

    // Destroy
    $this->actingAs($superadmin)
        ->delete("/user/{$created->id}")
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    expect(User::find($created->id))->toBeNull();
});

test('superadmin terakhir tidak dapat diturunkan menjadi admin', function () {
    $lastSuperadmin = User::factory()->create(['role' => 'Superadmin']);

    $this->actingAs($lastSuperadmin)
        ->put("/user/{$lastSuperadmin->id}", [
            'name' => $lastSuperadmin->name,
            'email' => $lastSuperadmin->email,
            'role' => 'Admin',
        ])
        ->assertSessionHasErrors('role')
        ->assertSessionHas('error');

    expect($lastSuperadmin->fresh()->role)->toBe('Superadmin');
});

test('superadmin terakhir tidak dapat dihapus oleh superadmin lain', function () {
    $loggedInSuperadmin = User::factory()->create(['role' => 'Superadmin']);
    $targetSuperadmin = User::factory()->create(['role' => 'Superadmin']);

    // Simulasikan hanya tersisa satu Superadmin di database (target) sementara sesi aktif tetap ber-role Superadmin
    DB::table('users')->where('id', $loggedInSuperadmin->id)->update(['role' => 'Admin']);

    $this->actingAs($loggedInSuperadmin)
        ->delete("/user/{$targetSuperadmin->id}")
        ->assertSessionHas('error', 'Superadmin terakhir tidak dapat dihapus.');

    expect(User::find($targetSuperadmin->id))->not->toBeNull();
});

test('pengguna tidak dapat menghapus akun sendiri', function () {
    $currentUser = User::factory()->create(['role' => 'Superadmin']);
    User::factory()->create(['role' => 'Superadmin']);

    $this->actingAs($currentUser)
        ->delete("/user/{$currentUser->id}")
        ->assertSessionHas('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');

    expect(User::find($currentUser->id))->not->toBeNull();
});

test('dashboard menampilkan statistik jumlah user per role dan grafik chartjs sesuai seeder', function () {
    $this->seed([UserSeeder::class, SettingSeeder::class]);

    $superadmin = User::where('email', 'superadmin@gmail.com')->firstOrFail();

    $response = $this->actingAs($superadmin)->get('/dashboard');

    $response->assertOk()
        ->assertViewHas('totalUsers', 4)
        ->assertViewHas('superadminCount', 2)
        ->assertViewHas('adminCount', 2)
        ->assertSee('userRoleChart')
        ->assertSee('Apoteker Penanggung Jawab', false);
});
