<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Membership Venue Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-white" href="{{ route('member.index') }}">Membership Venue Olahraga</a>
        </div>
    </nav>

    <div class="container my-4">
        <!-- NOTIFIKASI SUKSES DENGAN TOMBOL X BERSIH -->
        @if (request('pesan') == 'sukses')
            <div class="alert alert-success py-2 d-flex justify-content-between align-items-center">
                <span>Data pelanggan berhasil diproses!</span>
                <a href="{{ route('member.index') }}" class="btn-close"></a>
            </div>
        @endif

        <!-- FORM SERBAGUNA: TAMBAH & EDIT (TANPA POP-UP) -->
        <div class="card shadow-sm border-0 mb-4 {{ ($edit_id > 0) ? 'border-warning border-2' : ''; }}">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <strong class="{{ ($edit_id > 0) ? 'text-warning' : 'text-primary'; }}">
                    {{ ($edit_id > 0) ? '✏️ Edit Data Member' : '+ Tambah Member Baru'; }}
                </strong>
                @if ($edit_id > 0)
                    <a href="{{ route('member.index') }}" class="btn btn-sm btn-link text-decoration-none">Batal Edit</a>
                @endif
            </div>
            <div class="card-body p-3">
                <form method="POST" action="{{ route('member.save') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ is_array($edit_data) ? $edit_data['id'] : $edit_data->id }}">
                    <input type="hidden" name="kode_member" value="{{ is_array($edit_data) ? $edit_data['kode_member'] : $edit_data->kode_member }}">
                    
                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Kode Member</label>
                            <input type="text" class="form-control form-control-sm font-monospace bg-light" value="{{ is_array($edit_data) ? $edit_data['kode_member'] : $edit_data->kode_member }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control form-control-sm" value="{{ htmlspecialchars(is_array($edit_data) ? $edit_data['nama_lengkap'] : $edit_data->nama_lengkap) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ htmlspecialchars(is_array($edit_data) ? $edit_data['email'] : $edit_data->email) }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">No Telepon</label>
                            <input type="text" name="no_telepon" class="form-control form-control-sm" value="{{ htmlspecialchars(is_array($edit_data) ? $edit_data['no_telepon'] : $edit_data->no_telepon) }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Level Member</label>
                            <select name="id_level" class="form-select form-select-sm">
                                @php
                                    $currentLevel = is_array($edit_data) ? $edit_data['id_level'] : $edit_data->id_level;
                                @endphp
                                @foreach ($levels as $lvl)
                                    <option value="{{ $lvl->id_level }}" {{ ($currentLevel == $lvl->id_level) ? 'selected' : ''; }}>{{ $lvl->nama_level }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <input type="hidden" name="status" value="{{ is_array($edit_data) ? $edit_data['status'] : $edit_data->status }}">
                        <button type="submit" class="btn btn-sm {{ ($edit_id > 0) ? 'btn-warning' : 'btn-success'; }} px-4">
                            {{ ($edit_id > 0) ? 'Simpan Perubahan' : '+ Tambah Pelanggan'; }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DATA PELANGGAN -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Data Pelanggan</h5>
                <form method="GET" action="{{ route('member.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="{{ htmlspecialchars($search) }}">
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Kode</th>
                            <th>Nama Lengkap</th>
                            <th>Kontak</th>
                            <th>Level Member</th>
                            <th>Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse ($pelanggan as $row)
                            <tr class="{{ ($edit_id == $row->id) ? 'table-warning' : ''; }}">
                                <td class="text-center">{{ $no++ }}</td>
                                <td><span class="badge bg-light text-dark border font-monospace">{{ $row->kode_member }}</span></td>
                                <td><strong>{{ htmlspecialchars($row->nama_lengkap) }}</strong></td>
                                <td><div>{{ htmlspecialchars($row->email) }}</div><div class="small text-muted">{{ htmlspecialchars($row->no_telepon) }}</div></td>
                                <td><span class="badge badge-{{ strtolower($row->nama_level) }} px-3 py-2">{{ $row->nama_level }}</span></td>
                                <td><span class="badge bg-{{ ($row->status == 'Aktif') ? 'success' : 'danger'; }}-subtle text-{{ ($row->status == 'Aktif') ? 'success' : 'danger'; }} border">{{ $row->status }}</span></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('member.index', ['edit_id' => $row->id]) }}" class="btn btn-outline-warning">Edit</a>
                                        <a href="{{ route('member.destroy', $row->id) }}" class="btn btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Tidak ada data pelanggan ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>