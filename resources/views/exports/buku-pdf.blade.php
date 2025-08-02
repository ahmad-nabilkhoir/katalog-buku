<!DOCTYPE html>
<html>

<head>
    <title>Daftar Buku Terpilih</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }

        img {
            max-width: 150px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <h2>Daftar Buku Terpilih</h2>
    <ul>
        @foreach ($bukus as $buku)
            <li>
                <strong>{{ $buku->judul }}</strong><br>
                Penulis: {{ $buku->penulis }}<br>
                Tahun: {{ $buku->tahun }}<br>

                @php
                    use Illuminate\Support\Str;
                @endphp

                @if ($buku->file && Str::endsWith($buku->file, ['jpg', 'jpeg', 'png']))
                    <img src="{{ public_path('storage/' . $buku->file) }}">
                @elseif ($buku->file)
                    <p>File: {{ public_path('storage/' . $buku->file) }}</p>
                @endif
            </li>
        @endforeach
    </ul>
</body>

</html>
