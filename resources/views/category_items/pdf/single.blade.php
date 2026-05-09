<!DOCTYPE html>
<html>

<head>

    <title>PDF Category Item</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;

            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        h2 {
            text-align: center;
        }
    </style>

</head>

<body>

    <h2>Detail Category Item</h2>

    <div style="margin-bottom: 20px;">

        <p>
            <strong>Nama Kategori:</strong>
            {{ $data->nama }}
        </p>

        <p>
            <strong>Kode Kategori:</strong>
            {{ $data->kode }}
        </p>

    </div>

    <h3>Daftar Master Item</h3>

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Harga Beli</th>
                <th>Supplier</th>
            </tr>

        </thead>

        <tbody>

            @foreach ($data->masterItems as $index => $item)

            <tr>

                <td>{{ $index + 1 }}</td>

                <td>{{ $item->kode }}</td>

                <td>{{ $item->nama }}</td>

                <td>{{ $item->jenis }}</td>

                <td>
                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                </td>

                <td>{{ $item->supplier }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="footer">
        <hr>

        <span>
            Dicetak pada:
            {{ now()->format('d-m-Y H:i:s') }}
        </span>
    </div>

</body>

</html>