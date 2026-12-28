<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Throwable;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('customer.index', [
            'title' => 'Data Pelanggan',
            'customers' => Customer::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create', [
            'title' => 'Tambah Pelanggan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:customers,code'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'birth_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode pelanggan wajib diisi.',
            'code.max' => 'Kode pelanggan maksimal 50 karakter.',
            'code.unique' => 'Kode pelanggan sudah terdaftar.',
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        try {
            Customer::create($validated);

            return redirect()->route('customer.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data pelanggan. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customer.show', [
            'customer' => $customer,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit', [
            'title' => 'Ubah Pelanggan',
            'customer' => $customer,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('customers', 'code')->ignore($customer->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'birth_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode pelanggan wajib diisi.',
            'code.max' => 'Kode pelanggan maksimal 50 karakter.',
            'code.unique' => 'Kode pelanggan sudah terdaftar.',
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        try {
            $customer->update($validated);

            return redirect()->route('customer.index')->with('success', 'Data pelanggan berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data pelanggan. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        if (Schema::hasTable('sales') && DB::table('sales')->where('customer_id', $customer->id)->exists()) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi penjualan.');
        }

        try {
            $customer->delete();

            return redirect()->route('customer.index')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus data pelanggan. Silakan coba lagi.');
        }
    }
}
