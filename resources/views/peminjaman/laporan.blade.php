<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #333;
        }

        .header h2 {
            font-size: 18px;
            font-weight: normal;
            color: #666;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 12px;
            color: #888;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .info-section div {
            flex: 1;
        }

        .info-label {
            font-weight: bold;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #2fa6f0ff 100%);
            color: white;
        }

        table th,
        table td {
            border: 1px solid #e0e0e0;
            padding: 8px;
            text-align: left;
        }

        table th {
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        table tbody tr:nth-child(odd) {
            background-color: #fff5f8;
        }

        table tbody tr:nth-child(even) {
            background-color: #f0f8ff;
        }

        table tbody tr:hover {
            background-color: #ffe5ec;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            font-size: 12px;
        }

        .summary h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .summary-item .number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .summary-item .label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .btn-print {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .btn-print:hover {
            background-color: #0056b3;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }

            @page {
                margin: 1cm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            🖨️ Cetak Laporan
        </button>
    </div>

    <div class="header">
        <h1>LAPORAN PEMINJAMAN BARANG</h1>
        <h2>Sistem Inventaris & Peminjaman</h2>
        <p>Dicetak pada: {{ now()->timezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
    </div>

    <div class="info-section">
        <div>
            <span class="info-label">Periode:</span> 
            {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->format('d/m/Y') : 'Semua' }} 
            - 
            {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->format('d/m/Y') : 'Semua' }}
        </div>
        <div style="text-align: right;">
            <span class="info-label">Status Filter:</span> {{ request('status') ?: 'Semua Status' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 20%;">Nama Barang</th>
                <th style="width: 15%;">Peminjam</th>
                <th style="width: 12%;">No. Telepon</th>
                <th style="width: 7%;">Jumlah</th>
                <th style="width: 10%;">Tgl Pinjam</th>
                <th style="width: 10%;">Tgl Kembali</th>
                <th style="width: 8%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $p)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $p->kode_peminjaman }}</strong></td>
                <td>
                    <strong>{{ $p->barang->nama_barang ?? '-' }}</strong><br>
                    <small style="color: #666;">{{ $p->barang->kode_barang ?? '-' }}</small>
                </td>
                <td>{{ $p->nama_peminjam }}</td>
                <td>{{ $p->telepon_peminjam ?? '-' }}</td>
                <td style="text-align: center;">{{ $p->jumlah_dipinjam }} Unit</td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>
                    <strong>{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}</strong>
                    @if($p->tanggal_kembali_aktual)
                        <br><small style="color: #28a745;">Kembali: {{ $p->tanggal_kembali_aktual->format('d/m/Y') }}</small>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if($p->status == 'Dipinjam')
                        <span class="badge badge-warning">Dipinjam</span>
                    @elseif($p->status == 'Terlambat')
                        <span class="badge badge-danger">Terlambat</span>
                    @else
                        <span class="badge badge-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 20px; color: #666;">
                    Tidak ada data peminjaman
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <h3>Ringkasan Data</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="number">{{ $peminjaman->count() }}</div>
                <div class="label">Total Peminjaman</div>
            </div>
            <div class="summary-item">
                <div class="number" style="color: #ffc107;">
                    {{ $peminjaman->where('status', 'Dipinjam')->count() }}
                </div>
                <div class="label">Sedang Dipinjam</div>
            </div>
            <div class="summary-item">
                <div class="number" style="color: #dc3545;">
                    {{ $peminjaman->where('status', 'Terlambat')->count() }}
                </div>
                <div class="label">Terlambat</div>
            </div>
            <div class="summary-item">
                <div class="number" style="color: #28a745;">
                    {{ $peminjaman->where('status', 'Dikembalikan')->count() }}
                </div>
                <div class="label">Dikembalikan</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <p><strong>Kepala Bagian</strong></p>
            <div class="signature-line">
                <p>(...........................)</p>
            </div>
        </div>
        <div class="signature">
            <p>Dibuat Oleh,</p>
            <p><strong>Administrator</strong></p>
            <div class="signature-line">
                <p>(...........................)</p>
            </div>
        </div>
    </div>
</body>
</html>