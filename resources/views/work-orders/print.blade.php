<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $workOrder->wo_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; background: #eef0f2; color: #172033; font: 13px/1.45 Arial, sans-serif; }
        .receipt { width: 320px; max-width: 100%; margin: 0 auto; padding: 22px 18px; background: #fff; box-shadow: 0 5px 22px #17203320; }
        .center { text-align: center; }
        h1 { margin: 0; font-size: 21px; letter-spacing: 2px; }
        .subtitle, .muted { color: #657184; }
        .subtitle { margin: 2px 0 14px; font-size: 10px; letter-spacing: 1.2px; }
        .rule { margin: 12px 0; border: 0; border-top: 1px dashed #8993a0; }
        .meta { display: grid; grid-template-columns: 75px 1fr; gap: 3px 7px; font-size: 11px; }
        .meta span:nth-child(odd) { color: #657184; }
        .items { width: 100%; border-collapse: collapse; font-size: 11px; }
        .items th { padding: 5px 0; border-bottom: 1px solid #cbd2da; text-align: left; }
        .items td { padding: 6px 0; vertical-align: top; }
        .items .price { text-align: right; white-space: nowrap; }
        .item-name { font-weight: 700; }
        .item-detail { color: #657184; font-size: 10px; }
        .total { display: flex; justify-content: space-between; gap: 10px; margin-top: 10px; font-size: 13px; font-weight: 700; }
        .grand { padding-top: 8px; border-top: 1px dashed #8993a0; font-size: 16px; }
        .paid { margin-top: 10px; padding: 8px; background: #edf6ef; text-align: center; font-weight: 700; }
        .footer { margin-top: 16px; font-size: 10px; }
        .print-actions { margin: 14px auto 0; text-align: center; }
        button, a { display: inline-block; padding: 8px 12px; border: 1px solid #cbd2da; border-radius: 4px; background: #fff; color: #172033; font: inherit; text-decoration: none; cursor: pointer; }
        @media print { @page { size: 80mm auto; margin: 4mm; } body { padding: 0; background: #fff; } .receipt { width: 72mm; max-width: none; margin: 0; padding: 0; box-shadow: none; } .print-actions { display: none; } }
    </style>
</head>
<body>
<main class="receipt">
    <header class="center"><h1>SERVISIN</h1><div class="subtitle">BENGKEL &amp; SERVIS</div><strong>NOTA SERVIS</strong></header>
    <hr class="rule">
    <div class="meta">
        <span>No. WO</span><strong>{{ $workOrder->wo_number }}</strong>
        <span>Tanggal</span><span>{{ $workOrder->created_at->format('d/m/Y H:i') }}</span>
        <span>Nama</span><span>{{ $workOrder->vehicle->owner_name }}</span>
        <span>Kendaraan</span><span>{{ $workOrder->vehicle->plate_number }} — {{ $workOrder->vehicle->brand_model }}</span>
        <span>Mekanik</span><span>{{ $workOrder->mechanic?->name ?: 'Belum ditentukan' }}</span>
    </div>
    <hr class="rule">
    <table class="items"><thead><tr><th>Item</th><th class="price">Jumlah</th></tr></thead><tbody>
    @foreach ($workOrder->items as $line)
        <tr><td><div class="item-name">{{ $line->catalogItem->name }}</div><div class="item-detail">{{ $line->item_type === 'service' ? 'Jasa' : 'Sparepart' }} · {{ number_format((int) $line->qty, 0, ',', '.') }} {{ $line->catalogItem->unit }} × Rp {{ number_format((float) $line->unit_price, 0, ',', '.') }}</div></td><td class="price">Rp {{ number_format((float) $line->subtotal, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody></table>
    <hr class="rule">
    <div class="total"><span>Total jasa</span><span>Rp {{ number_format((float) $workOrder->total_service, 0, ',', '.') }}</span></div>
    <div class="total"><span>Total sparepart</span><span>Rp {{ number_format((float) $workOrder->total_part, 0, ',', '.') }}</span></div>
    <div class="total grand"><span>TOTAL</span><span>Rp {{ number_format((float) $workOrder->grand_total, 0, ',', '.') }}</span></div>
    @if ($documentType === 'receipt')
        <div class="paid">LUNAS · TUNAI</div>
        <div class="total"><span>Uang diterima</span><span>Rp {{ number_format((float) $payment->paid_amount, 0, ',', '.') }}</span></div>
        <div class="total"><span>Kembalian</span><span>Rp {{ number_format((float) $payment->change_amount, 0, ',', '.') }}</span></div>
        <div class="center muted" style="margin-top:5px;font-size:10px">Dibayar {{ $payment->paid_at?->format('d/m/Y H:i') }}</div>
    @else
        <div class="paid" style="background:{{ $workOrder->payment_status === 'paid' ? '#edf6ef' : '#fff1ee' }}">{{ $workOrder->payment_status === 'paid' ? 'LUNAS' : 'BELUM DIBAYAR' }}</div>
    @endif
    <hr class="rule">
    <footer class="footer center">Terima kasih telah mempercayakan kendaraan Anda kepada kami.</footer>
</main>
<div class="print-actions"><button type="button" onclick="window.print()">Cetak nota</button> <a href="{{ route('work-orders.show', $workOrder) }}">Kembali ke WO</a></div>
</body>
</html>
