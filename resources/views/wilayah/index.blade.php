
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Data Wilayah Indonesia</h3>
        <p class="text-muted">
            Daftar provinsi di Indonesia yang diambil dari API publik.
        </p>
    </div>

    <div class="card border-dark shadow-sm">
        <div class="card-header bg-white border-dark py-3">
            <h5 class="fw-bold mb-0">Daftar Provinsi</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%">No</th>
                            <th width="20%">ID Provinsi</th>
                            <th>Nama Provinsi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftar as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['name'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

@endsection
