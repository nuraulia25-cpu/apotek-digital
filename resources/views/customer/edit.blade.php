<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="customerForm" class="form dash-form" action="{{ route('customer.update', $customer->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="inputCode" class="form-label">Kode Pelanggan <span class="text-danger">*</span></label>
                    <input value="{{ old('code', $customer->code) }}" type="text"
                        class="form-control @error('code') is-invalid @enderror" id="inputCode" name="code"
                        placeholder="Contoh: PLG-001" required
                        data-parsley-required-message="Kode pelanggan wajib diisi." />
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputName" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $customer->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        placeholder="Masukkan nama lengkap pelanggan" required
                        data-parsley-required-message="Nama pelanggan wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputPhone" class="form-label">Nomor Telepon</label>
                    <input value="{{ old('phone', $customer->phone) }}" type="text"
                        class="form-control @error('phone') is-invalid @enderror" id="inputPhone" name="phone"
                        placeholder="0812xxxxxxxx" />
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputBirthDate" class="form-label">Tanggal Lahir</label>
                    <input value="{{ old('birth_date', $customer->birth_date?->format('Y-m-d')) }}" type="date"
                        class="form-control @error('birth_date') is-invalid @enderror" id="inputBirthDate"
                        name="birth_date" />
                    @error('birth_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputAddress" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address"
                        rows="2" placeholder="Alamat pelanggan (opsional)">{{ old('address', $customer->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes" rows="2"
                        placeholder="Catatan alergi obat atau keterangan lainnya (opsional)">{{ old('notes', $customer->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('customer.index') }}" class="btn btn-cancel">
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
