<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        @if (auth()->user()?->role === 'Superadmin')
            <a href="{{ route('supplier.create') }}" class="btn btn-brand mb-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </a>
        @endif

        <div class="table-responsive">
            <table id="suppliersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Kontak Person</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $supplier->code }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_person }}</td>
                            <td>{{ $supplier->phone }}</td>
                            <td>
                                @if ($supplier->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Supplier" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('supplier.show', $supplier->id) }}"
                                        data-title="Detail Supplier" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if (auth()->user()?->role === 'Superadmin')
                                        <a href="{{ route('supplier.edit', $supplier->id) }}"
                                            class="btn-action btn-action-edit" title="Ubah"
                                            aria-label="Ubah Supplier">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Supplier" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-url="{{ route('supplier.destroy', $supplier->id) }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
