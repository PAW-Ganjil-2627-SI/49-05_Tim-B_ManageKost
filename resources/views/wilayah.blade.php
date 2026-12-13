<h1>Wilayah Cabang Kost</h1>
<ul>
    @foreach ($json as $item)
        <li>{{ $item['name'] }}</li>
    @endforeach
</ul>