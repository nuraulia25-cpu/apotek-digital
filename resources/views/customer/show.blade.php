<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Kode Pelanggan</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $customer->code }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nama Lengkap</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nomor Telepon</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Lahir</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->birth_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Alamat</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->address ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->notes ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $customer->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
