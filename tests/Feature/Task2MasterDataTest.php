<?php

use App\Models\Category;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\SupplierSeeder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('seeder kategori, supplier, dan pelanggan bersifat idempoten', function () {
    $this->seed([CategorySeeder::class, SupplierSeeder::class, CustomerSeeder::class]);
    $this->seed([CategorySeeder::class, SupplierSeeder::class, CustomerSeeder::class]);

    expect(Category::count())->toBe(6);
    expect(Supplier::count())->toBe(5);
    expect(Customer::count())->toBe(5);
});

test('model category, supplier, dan customer memiliki relasi hasMany sesuai PRD', function () {
    $categoryMethod = new ReflectionMethod(Category::class, 'medicines');
    $supplierMethod = new ReflectionMethod(Supplier::class, 'purchases');
    $customerMethod = new ReflectionMethod(Customer::class, 'sales');

    expect($categoryMethod->getReturnType()?->getName())->toBe(HasMany::class);
    expect($supplierMethod->getReturnType()?->getName())->toBe(HasMany::class);
    expect($customerMethod->getReturnType()?->getName())->toBe(HasMany::class);
});

test('superadmin dapat melakukan crud penuh kategori obat', function () {
    $superadmin = User::factory()->create(['role' => 'Superadmin']);

    $this->actingAs($superadmin)
        ->post('/category', ['name' => ''])
        ->assertSessionHasErrors(['name']);

    $this->actingAs($superadmin)
        ->post('/category', [
            'name' => 'Obat Herbal',
            'description' => 'Produk fitofarmaka dan herbal terstandar.',
        ])
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success');

    $category = Category::where('name', 'Obat Herbal')->firstOrFail();

    $this->actingAs($superadmin)->get('/category')->assertOk()->assertSee('Obat Herbal');
    $this->actingAs($superadmin)->get("/category/{$category->id}")->assertOk()->assertSee('Obat Herbal');
    $this->actingAs($superadmin)->get("/category/{$category->id}/edit")->assertOk();

    $this->actingAs($superadmin)
        ->put("/category/{$category->id}", [
            'name' => 'Obat Herbal Terstandar',
            'description' => 'Diperbarui.',
        ])
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success');

    expect($category->fresh()->name)->toBe('Obat Herbal Terstandar');

    $this->actingAs($superadmin)
        ->delete("/category/{$category->id}")
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success');

    expect(Category::find($category->id))->toBeNull();
});

test('superadmin dapat melakukan crud penuh supplier', function () {
    $superadmin = User::factory()->create(['role' => 'Superadmin']);

    $this->actingAs($superadmin)
        ->post('/supplier', [
            'code' => 'SUP-900',
            'name' => 'PT Farmasi Sejahtera',
            'contact_person' => 'Rudi Hartono',
            'phone' => '081299998888',
            'email' => 'rudi@farmasisejahtera.id',
            'address' => 'Jl. Merdeka No. 1',
            'is_active' => 1,
        ])
        ->assertRedirect(route('supplier.index'))
        ->assertSessionHas('success');

    $supplier = Supplier::where('code', 'SUP-900')->firstOrFail();

    $this->actingAs($superadmin)->get('/supplier')->assertOk()->assertSee('PT Farmasi Sejahtera');
    $this->actingAs($superadmin)->get("/supplier/{$supplier->id}")->assertOk()->assertSee('Rudi Hartono');
    $this->actingAs($superadmin)->get("/supplier/{$supplier->id}/edit")->assertOk();

    $this->actingAs($superadmin)
        ->put("/supplier/{$supplier->id}", [
            'code' => 'SUP-900',
            'name' => 'PT Farmasi Sejahtera Tbk',
            'contact_person' => 'Rudi Hartono',
            'phone' => '081299998888',
            'is_active' => 0,
        ])
        ->assertRedirect(route('supplier.index'))
        ->assertSessionHas('success');

    expect($supplier->fresh()->name)->toBe('PT Farmasi Sejahtera Tbk');
    expect($supplier->fresh()->is_active)->toBeFalse();

    $this->actingAs($superadmin)
        ->delete("/supplier/{$supplier->id}")
        ->assertRedirect(route('supplier.index'))
        ->assertSessionHas('success');

    expect(Supplier::find($supplier->id))->toBeNull();
});

test('admin hanya memiliki akses lihat pada kategori dan supplier namun akses penuh pada pelanggan', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $category = Category::create(['name' => 'Analgesik']);
    $supplier = Supplier::create([
        'code' => 'SUP-100',
        'name' => 'PT PBF Nusantara',
        'contact_person' => 'Andi',
        'phone' => '081200001111',
        'is_active' => true,
    ]);

    // Kategori: Admin hanya index & show
    $this->actingAs($admin)->get('/category')->assertOk();
    $this->actingAs($admin)->get("/category/{$category->id}")->assertOk();
    $this->actingAs($admin)->get('/category/create')->assertForbidden();
    $this->actingAs($admin)->post('/category', ['name' => 'Baru'])->assertForbidden();
    $this->actingAs($admin)->get("/category/{$category->id}/edit")->assertForbidden();
    $this->actingAs($admin)->put("/category/{$category->id}", ['name' => 'Ubah'])->assertForbidden();
    $this->actingAs($admin)->delete("/category/{$category->id}")->assertForbidden();

    // Supplier: Admin hanya index & show
    $this->actingAs($admin)->get('/supplier')->assertOk();
    $this->actingAs($admin)->get("/supplier/{$supplier->id}")->assertOk();
    $this->actingAs($admin)->get('/supplier/create')->assertForbidden();
    $this->actingAs($admin)->post('/supplier', [])->assertForbidden();
    $this->actingAs($admin)->get("/supplier/{$supplier->id}/edit")->assertForbidden();
    $this->actingAs($admin)->put("/supplier/{$supplier->id}", [])->assertForbidden();
    $this->actingAs($admin)->delete("/supplier/{$supplier->id}")->assertForbidden();

    // Pelanggan: Admin akses penuh CRUD
    $this->actingAs($admin)
        ->post('/customer', [
            'code' => 'PLG-900',
            'name' => 'Pelanggan Baru',
            'phone' => '081234560000',
            'birth_date' => '1990-05-10',
        ])
        ->assertRedirect(route('customer.index'))
        ->assertSessionHas('success');

    $customer = Customer::where('code', 'PLG-900')->firstOrFail();
    $this->actingAs($admin)->get('/customer')->assertOk()->assertSee('Pelanggan Baru');
    $this->actingAs($admin)->get("/customer/{$customer->id}")->assertOk()->assertSee('PLG-900');
    $this->actingAs($admin)->get("/customer/{$customer->id}/edit")->assertOk();
    $this->actingAs($admin)
        ->put("/customer/{$customer->id}", [
            'code' => 'PLG-900',
            'name' => 'Pelanggan Diubah',
        ])
        ->assertRedirect(route('customer.index'))
        ->assertSessionHas('success');
    $this->actingAs($admin)
        ->delete("/customer/{$customer->id}")
        ->assertRedirect(route('customer.index'))
        ->assertSessionHas('success');
});

test('penghapusan kategori, supplier, dan pelanggan ditolak jika memiliki relasi atau riwayat transaksi', function () {
    $superadmin = User::factory()->create(['role' => 'Superadmin']);
    $category = Category::create(['name' => 'Antibiotik']);
    $supplier = Supplier::create([
        'code' => 'SUP-200',
        'name' => 'PT Sumber Sehat',
        'contact_person' => 'Budi',
        'phone' => '081211112222',
        'is_active' => true,
    ]);
    $customer = Customer::create([
        'code' => 'PLG-200',
        'name' => 'Pelanggan Riwayat',
    ]);

    // Simulasikan tabel terkait untuk menguji proteksi restrict delete sebelum Task 3-5
    Schema::create('medicines', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('category_id');
    });
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('supplier_id');
    });
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('customer_id');
    });

    DB::table('medicines')->insert(['category_id' => $category->id]);
    DB::table('purchases')->insert(['supplier_id' => $supplier->id]);
    DB::table('sales')->insert(['customer_id' => $customer->id]);

    $this->actingAs($superadmin)->delete("/category/{$category->id}")->assertSessionHas('error');
    $this->actingAs($superadmin)->delete("/supplier/{$supplier->id}")->assertSessionHas('error');
    $this->actingAs($superadmin)->delete("/customer/{$customer->id}")->assertSessionHas('error');

    expect(Category::find($category->id))->not->toBeNull();
    expect(Supplier::find($supplier->id))->not->toBeNull();
    expect(Customer::find($customer->id))->not->toBeNull();
});
