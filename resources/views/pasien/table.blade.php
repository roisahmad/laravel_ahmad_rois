<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Rumah Sakit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasien as $p)
        <tr id="row-{{ $p->id }}">
            <td>{{ $p->id }}</td>
            <td>{{ $p->nama_pasien }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->no_telepon }}</td>
            <td>{{ $p->rumahSakit->nama_rumah_sakit }}</td>
            <td>
                <a href="{{ route('pasien.show', $p->id) }}" class="btn btn-info btn-sm">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('pasien.edit', $p->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i>
                </a>
                <button type="button" class="btn btn-danger btn-sm" onclick="deleteRecord({{ $p->id }}, 'pasien')">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data pasien</td>
        </tr>
        @endforelse
    </tbody>
</table>