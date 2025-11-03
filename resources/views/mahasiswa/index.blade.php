<!DOCTYPE html>
<html>

<head>
    <title>Daftar Mahasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary">📋 Daftar Mahasiswa</h1>
        </div>

        <!-- 🔍 Form Pencarian + Tombol Aksi -->
        <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2"
                    placeholder="Cari nama, NIM, atau email...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>

            <div class="d-flex gap-2">
                <a href="{{ route('mahasiswa.exportExcel') }}" class="btn btn-success">📗 Export Excel</a>
                <a href="{{ route('mahasiswa.cetakPDF') }}" class="btn btn-danger">🖨️ Export PDF</a>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Data</a>
            </div>
        </div>

        <!-- 💾 Tabel Data -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Email</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $m)
                        <tr>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->nim }}</td>
                            <td>{{ $m->email }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-warning btn-sm">✏
                                        Edit</a>
                                    <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus?')">🗑 Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data mahasiswa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- 🔄 Pagination Bootstrap 5 -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $mahasiswa->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>