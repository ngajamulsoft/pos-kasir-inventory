<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>

    <h2>History Transaksi</h2>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Cashier</th>
                <th>Items</th>
                <th>Payment Method</th>
                <th>ID Transaksi</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($transactions as $transaction)
                <tr>
                    <td>
                        {{ $transaction->created_at->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ $transaction->user->name }}
                    </td>

                    <td>
                        {{ $transaction->transaction_details->count() }}
                    </td>

                    <td>
                        {{ $transaction->payment_method }}
                    </td>

                    <td>
                        {{ $transaction->invoice }}
                    </td>

                    <td>
                        Rp. {{ number_format($transaction->total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>