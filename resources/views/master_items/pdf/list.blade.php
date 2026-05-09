<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Master Items</title>

    <style>
        body {
            font-family: sans-serif;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 6px;
        }

        th {
            background: #f0f0f0;
        }
    </style>
</head>

<body>

    <h2>Daftar Master Item</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Nama</th>
                <th>Harga Beli</th>
                <th>Laba (%)</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
                <th>Jenis</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $index => $item)

            @php

            $harga_jual =
            $item->harga_beli +
            ($item->harga_beli * $item->laba / 100);

            $categories = $item->categoryItems
            ->pluck('nama')
            ->implode(', ');

            @endphp

            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    {{ $categories }}
                </td>

                <td>{{ $item->nama }}</td>

                <td>
                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                </td>

                <td>{{ $item->laba }}%</td>

                <td>
                    Rp {{ number_format($harga_jual, 0, ',', '.') }}
                </td>

                <td>{{ $item->supplier }}</td>

                <td>{{ $item->jenis }}</td>
            </tr>

            @endforeach

        </tbody>
    </table>

</body>

</html>