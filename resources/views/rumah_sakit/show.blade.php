@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Detail Rumah Sakit</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">ID</th>
                            <td>{{ $rumahSakit->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama Rumah Sakit</th>
                            <td>{{ $rumahSakit->nama_rumah_sakit }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $rumahSakit->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $rumahSakit->email }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $rumahSakit->telepon }}</td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('rumah-sakit.edit', $rumahSakit->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection