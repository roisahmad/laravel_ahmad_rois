@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Data Pasien</h2>
                <a href="{{ route('pasien.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Pasien
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="filterRumahSakit" class="form-label">Filter berdasarkan Rumah Sakit:</label>
                            <select class="form-select" id="filterRumahSakit">
                                <option value="">Semua Rumah Sakit</option>
                                @foreach($rumahSakitList as $rs)
                                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="pasienTable">
                        @include('pasien.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$('#filterRumahSakit').change(function() {
    let rumahSakitId = $(this).val();
    
    $.ajax({
        url: "{{ route('pasien.index') }}",
        type: 'GET',
        data: {
            rumah_sakit_id: rumahSakitId
        },
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function(response) {
            $('#pasienTable').html(response.html);
        },
        error: function(xhr) {
            console.error('Error filtering data:', xhr);
        }
    });
});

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