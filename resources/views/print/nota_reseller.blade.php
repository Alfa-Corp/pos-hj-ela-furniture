<html moznomarginboxes mozdisallowselectionprint>
<head>
    <title>Nota Penjualan Reseller</title>
    <link href='https://fonts.googleapis.com/css?family=Alexandria' rel='stylesheet'>
    <style>
        * { box-sizing: border-box; }
        html { font-family: 'Alexandria', sans-serif; font-size: 13px; font-weight: bold; }
        .content { width: 58mm; padding: 8px 10px; }
        .store-name { text-align: center; font-size: 15px; text-transform: uppercase; font-weight: bold; margin-bottom: 2px; }
        .store-address { text-align: center; font-size: 10px; font-weight: normal; line-height: 1.4; }
        .dashed { border-top: 1px dashed #000; margin: 6px 0; }
        .info-table { width: 100%; font-size: 12px; border-collapse: collapse; }
        .info-table td { padding: 1px 0; vertical-align: top; }
        .info-table td:first-child { width: 55px; white-space: nowrap; }
        .info-table td:nth-child(2) { width: 10px; padding: 0 3px; }
        .items-table { width: 100%; font-size: 12px; border-collapse: collapse; }
        .items-table .col-name { width: 65%; }
        .items-table .col-total { width: 35%; text-align: right; white-space: nowrap; }
        .items-table td { padding: 3px 0; vertical-align: top; }
        .item-detail { font-weight: normal; font-size: 10px; margin-top: 1px; }
        .items-table th { font-size: 11px; padding: 2px 0; }
        .items-table th.col-total { text-align: right; }
        .summary-table { width: 100%; font-size: 12px; border-collapse: collapse; }
        .summary-table td { padding: 2px 0; }
        .summary-table .label { text-align: left; }
        .summary-table .value { text-align: right; white-space: nowrap; }
        .footer-text { text-align: center; font-size: 11px; margin-top: 10px; font-weight: normal; }
        @media print { @page { width: 58mm; margin: 0; } body { margin: 0; } }
    </style>
    <script>
        window.print();
        window.onafterprint = function() { setTimeout(function() { window.close(); }, 1000); }
    </script>
</head>
<body>
<div class="content">

    <div class="store-name">Hj Ela Furniture</div>
    <div class="store-address">
        Jl Raya Syeh Quro, Talagamulya,<br>
        Kec. Talagasari, Karawang, Jawa Barat 41381<br>
        Telp: 085779714489
    </div>

    <div class="dashed"></div>

    <table class="info-table">
        <tr><td>TANGGAL</td><td>:</td><td>{{ $transaction->created_at }}</td></tr>
        <tr><td>FAKTUR</td><td>:</td><td>{{ $transaction->invoice }}</td></tr>
        <tr><td>KASIR</td><td>:</td><td>{{ $transaction->cashier->name ?? '-' }}</td></tr>
        <tr><td>PEMBELI</td><td>:</td><td>{{ $transaction->customer->name ?? 'Umum' }}</td></tr>
        @if($transaction->is_retur)
        <tr><td>JENIS</td><td>:</td><td>RETUR</td></tr>
        <tr><td>REF</td><td>:</td><td>{{ $transaction->original_invoice }}</td></tr>
        @endif
    </table>

    <div class="dashed"></div>

    <table class="items-table">
        <thead>
            <tr>
                <th class="col-name">NAMA</th>
                <th class="col-total">TOTAL</th>
            </tr>
        </thead>
        <thead><tr><td colspan="2"><div class="dashed" style="margin:2px 0"></div></td></tr></thead>
        <tbody>
            @foreach ($transaction->reseller_transaction_details()->get() as $item)
            <tr>
                <td class="col-name">
                    {{ Str::upper($item->product->title) }}<br>
                    <div class="item-detail">{{ formatPriceWithoutRp($item->price_per_qty) }} x {{ abs($item->qty) }}</div>
                </td>
                <td class="col-total">{{ formatPriceWithoutRp($item->price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="dashed"></div>

    <table class="summary-table">
        <tr>
            <td class="label">SUB TOTAL</td>
            <td class="value">{{ formatPriceWithoutRp($transaction->grand_total + $transaction->discount) }}</td>
        </tr>
        @if($transaction->discount > 0)
        <tr>
            <td class="label">DISKON</td>
            <td class="value">{{ formatPriceWithoutRp($transaction->discount) }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">TOTAL</td>
            <td class="value">{{ formatPriceWithoutRp($transaction->grand_total) }}</td>
        </tr>
        <tr>
            <td class="label">TUNAI</td>
            <td class="value">{{ formatPriceWithoutRp($transaction->cash) }}</td>
        </tr>
        <tr>
            <td class="label">KEMBALI</td>
            <td class="value">{{ formatPriceWithoutRp($transaction->change) }}</td>
        </tr>
    </table>

    <div class="dashed"></div>
    <div class="footer-text">TERIMA KASIH<br>ATAS KUNJUNGAN ANDA</div>
</div>
</body>
</html>
