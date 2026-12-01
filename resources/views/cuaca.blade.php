<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Prakiraan Cuaca - Housekeeping</title>
</head>
<body>
    <h1>Prakiraan Cuaca untuk Jadwal Housekeeping</h1>

    <p>Lokasi: {{ $lokasi['desa'] }}, {{ $lokasi['kecamatan'] }}, {{ $lokasi['kotkab'] }}, {{ $lokasi['provinsi'] }}</p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Waktu</th>
            <th>Cuaca</th>
            <th>Suhu</th>
            <th>Kelembapan</th>
            <th>Saran Jemur</th>
        </tr>

        @foreach ($cuaca as $hari)
            @foreach ($hari as $item)
                <tr>
                    <td>{{ $item['local_datetime'] }}</td>
                    <td>{{ $item['weather_desc'] }}</td>
                    <td>{{ $item['t'] }} °C</td>
                    <td>{{ $item['hu'] }}%</td>
                    <td>
                        @php
                            $jam = substr($item['local_datetime'], 11, 2);
                        @endphp

                        @if ($jam < 6 || $jam > 15)
                            Di luar jam jemur
                        @elseif (str_contains($item['weather_desc'], 'Hujan'))
                            Tunda jemur
                        @else
                            Bisa jemur
                        @endif
                    </td>
                </tr>
            @endforeach
        @endforeach
    </table>

    <p>Sumber data: BMKG</p>
</body>
</html>