<h1>Data Publik Eksternal</h1>
<h1>Daftar Provinsi Indonesia</h1>
<p>Total Provinsi: {{ $data1 }}</p>

@foreach ($daftar as $item)
    <p>{{ $item['id'] }} - {{ $item['name'] }}</p>
@endforeach