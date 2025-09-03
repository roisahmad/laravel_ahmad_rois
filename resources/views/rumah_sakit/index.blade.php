@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Data Rumah Sakit</h2>
                <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Rumah Sakit
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Rumah Sakit</th>
                                    <th>Alamat</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rumahSakit as $rs)
                                <tr id="row-{{ $rs->id }}">
                                    <td>{{ $rs->id }}</td>
                                    <td>{{ $rs->nama_rumah_sakit }}</td>
                                    <td>{{ $rs->alamat }}</td>
                                    <td>{{ $rs->email }}</td>
                                    <td>{{ $rs->telepon }}</td>
                                    <td>
                                        <a href="{{ route('rumah-sakit.show', $rs->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('rumah-sakit.edit', $rs->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteRecord({{ $rs->id }}, 'rumah-sakit')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteRecord(id, type) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $.ajax({
                url: `/${type}/${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        $(`#row-${id}`).fadeOut(500, function() {
                            $(this).remove();
                        });
                        Swal.fire('Berhasil!', response.message, 'success');
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                }
                              
            });
        }
    });
}
</script>
@endsection