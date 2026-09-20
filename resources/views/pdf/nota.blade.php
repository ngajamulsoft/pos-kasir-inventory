<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .nota {
            width: 100%;
        }

        .text-center {
            text-align: center;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        hr {
            border: 0;
            border-top: 1px dashed #aaa;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px 0;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>

<div class="nota">

    <div class="text-center">
        <h3>NOTA TRANSAKSI</h3>

        <hr>

        <img
            src="{{ public_path('assets/img/logo.svg') }}"
            width="60"
        >

        <h3>Kedai Thaitea Lumajang</h3>

        <hr>
    </div>

    <p>
        Invoice : {{ $transaction->invoice }}
    </p>

    <table>
        <thead>
            <tr>
                <th align="left">Produk</th>
                <th>Qty</th>
                <th align="right">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($transaction->transaction_details as $detail)
                <tr>
                    <td>
                        {{ $detail->product_name }}
                    </td>

                    <td align="center">
                        {{ $detail->qty }}
                    </td>

                    <td align="right">
                        {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h3>
        Total :
        Rp {{ number_format($transaction->total, 0, ',', '.') }}
    </h3>

    <p>
        Dibayar :
        Rp {{ number_format($transaction->bayar, 0, ',', '.') }}
    </p>

    <p>
        Kembali :
        Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}
    </p>

    <hr>

    <div class="text-center">
        <p>Terima kasih</p>
    </div>

</div>

</body>
</html>