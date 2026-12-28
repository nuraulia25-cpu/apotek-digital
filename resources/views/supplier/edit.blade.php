<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="supplierForm" class="form dash-form" action="{{ route('supplier.update', $supplier->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="inputCode" class="form-label">Kode Supplier <span class="text-danger">*</span></label>
                    <input value="{{ old('code', $supplier->code) }}" type="text"
                        class="form-control @error('code') is-invalid @enderror" id="inputCode" name="code"
                        placeholder="Contoh: SUP-001" required
                        data-parsley-required-message="Kode supplier wajib diisi." />
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputName" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $supplier->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        placeholder="Contoh: PT Kimia Farma Trading & Distribution" required
                        data-parsley-required-message="Nama supplier wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputContactPerson" class="form-label">Kontak Person <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('contact_person', $supplier->contact_person) }}" type="text"
                        class="form-control @error('contact_person') is-invalid @enderror" id="inputContactPerson"
                        name="contact_person" placeholder="Nama PIC / Sales" required
                        data-parsley-required-message="Nama kontak person wajib diisi." />
                    @error('contact_person')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputPhone" class="form-label">Telepon <span class="text-danger">*</span></label>
                    <input value="{{ old('phone', $supplier->phone) }}" type="text"
                        class="form-control @error('phone') is-invalid @enderror" id="inputPhone" name="phone"
                        placeholder="0812xxxxxxxx" required
                        data-parsley-required-message="Nomor telepon wajib diisi." />
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input value="{{ old('email', $supplier->email) }}" type="email"
                        class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                        placeholder="supplier@perusahaan.co.id" data-parsley-type="email"
                        data-parsley-type-message="Format email tidak valid." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputIsActive" class="form-label">Status Aktif <span
                            class="text-danger">*</span></label>
                    <select class="form-select @error('is_active') is-invalid @enderror" id="inputIsActive"
                        name="is_active" required data-parsley-required-message="Status aktif wajib dipilih.">
                        <option value="1" @selected(old('is_active', $supplier->is_active ? '1' : '0') == '1')>Aktif</option>
                        <option value="0" @selected(old('is_active', $supplier->is_active ? '1' : '0') == '0')>Nonaktif</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputAddress" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address"
                        rows="2" placeholder="Alamat lengkap supplier (opsional)">{{ old('address', $supplier->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('supplier.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</x-app>
