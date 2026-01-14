<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran Resep</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
        .receipt-info {
            margin-bottom: 30px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 200px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table thead {
            background-color: #f0f0f0;
        }
        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            font-weight: bold;
        }
        .table tfoot {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background-color: #f0f0f0;
            font-size: 16px;
        }
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            text-align: center;
        }
        .signature-block {
            width: 200px;
        }
        .signature-block p {
            margin-bottom: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>KWITANSI PEMBAYARAN RESEP</h1>
        <p>Aplikasi Resep Obat</p>
        <p>{{ date('d-m-Y H:i:s') }}</p>
    </div>

    <div class="receipt-info">
        <h3>INFORMASI PASIEN</h3>
        <div class="info-row">
            <div class="info-label">Nama Pasien</div>
            <div class="info-value">: {{ $payment->prescription->examination->patient->name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Lahir</div>
            <div class="info-value">: {{ $payment->prescription->examination->patient->date_of_birth->format('d-m-Y') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Umur</div>
            <div class="info-value">: {{ $payment->prescription->examination->patient->age }} tahun</div>
        </div>

        <h3 style="margin-top: 20px;">INFORMASI PEMBAYARAN</h3>
        <div class="info-row">
            <div class="info-label">Nomor Resep</div>
            <div class="info-value">: {{ str_pad($payment->prescription->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Dokter Pemeriksa</div>
            <div class="info-value">: {{ $payment->prescription->examination->doctor->name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Pemeriksaan</div>
            <div class="info-value">: {{ $payment->prescription->examination->examined_at->format('d-m-Y H:i') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Pembayaran</div>
            <div class="info-value">: {{ $payment->paid_at->format('d-m-Y H:i') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Farmasis</div>
            <div class="info-value">: {{ $payment->pharmacist->name }}</div>
        </div>
    </div>

    <h3>DAFTAR OBAT</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payment->prescription->items as $item)
                <tr>
                    <td>{{ $item->medicine_name }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL PEMBAYARAN</td>
                <td class="text-right">Rp {{ number_format($payment->total_amount, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="signature-block">
            <p>Pasien</p>
            <p style="border-top: 1px solid #000; display: inline-block; width: 150px;">&nbsp;</p>
        </div>
        <div class="signature-block">
            <p>Farmasis</p>
            <p style="border-top: 1px solid #000; display: inline-block; width: 150px;">{{ $payment->pharmacist->name }}</p>
        </div>
    </div>

    <div style="margin-top: 50px; text-align: center; color: #999; font-size: 12px;">
        <p>Terima kasih telah menggunakan layanan kami</p>
        <p>Kwitansi ini telah dibuat secara digital dan sah</p>
    </div>
</body>
</html>
