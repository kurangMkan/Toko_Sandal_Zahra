<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Toko Sendal Zahra</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #0f172a;
            --gray: #64748b;
            --light-gray: #f1f5f9;
            --border: #cbd5e1;
        }

        body {
            background-color: white;
            color: var(--dark);
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 2rem;
            font-size: 10pt;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 3px double var(--dark);
            padding-bottom: 1rem;
        }

        .header h1 {
            font-size: 24pt;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header p {
            margin: 0;
            color: var(--gray);
            font-size: 11pt;
        }

        .report-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 10pt;
        }

        .report-info div {
            flex: 1;
        }

        .report-info div.right {
            text-align: right;
        }

        .report-title {
            font-size: 14pt;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        th, td {
            border: 1px solid var(--border);
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: var(--light-gray);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 9pt;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: 700;
        }

        .summary-box {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 3rem;
        }

        .summary-table {
            width: 300px;
            margin-bottom: 0;
        }

        .summary-table td {
            border: none;
            padding: 5px 0;
        }

        .summary-table tr.total-row td {
            border-top: 1px solid var(--dark);
            border-bottom: 2px double var(--dark);
            font-size: 11pt;
            font-weight: 700;
        }

        .signature-section {
            display: flex;
            justify-content: right;
            margin-top: 4rem;
        }

        .signature-box {
            text-align: center;
            width: 250px;
        }

        .signature-space {
            height: 70px;
        }

        .no-print-btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 10px 20px;
            font-family: 'Outfit', sans-serif;
            font-size: 10pt;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
            transition: all 0.2s;
        }

        .no-print-btn:hover {
            background: #4338ca;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: right;">
        <button class="no-print-btn" onclick="window.print()">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle;">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            Cetak Dokumen / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h1>TOKO SENDAL ZAHRA</h1>
        <p>Jl. Raya Utama No. 12, Jakarta | Telp: 0812-3456-7890 | Email: zahra.shoes@gmail.com</p>
    </div>

    <div class="report-title">
        Laporan Riwayat {{ $type === 'restocks' ? 'Restock (Pengeluaran)' : 'Penjualan (Pemasukan)' }}
    </div>

    <div class="report-info">
        <div>
            <strong>Periode Laporan:</strong> 
            @if($startDate && $endDate)
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @elseif($startDate)
                Mulai {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            @elseif($endDate)
                Sampai {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @else
                Semua Periode (Hingga Hari Ini)
            @endif
        </div>
        <div class="right">
            <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y H:i') }}<br>
            <strong>Dicetak Oleh:</strong> {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
        </div>
    </div>

    @if($type === 'restocks')
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;" class="text-center">No</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 35%;">Nama Produk</th>
                    <th style="width: 15%;" class="text-center">Ukuran</th>
                    <th style="width: 10%;" class="text-center">Jumlah</th>
                    <th style="width: 15%;" class="text-right">Total Biaya</th>
                </tr>
            </thead>
            <tbody>
                @php $totalCost = 0; @endphp
                @forelse($data as $index => $restock)
                    @php $totalCost += $restock->total_cost; @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $restock->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $restock->product->name ?? 'Produk Dihapus' }}</td>
                        <td class="text-center">{{ $restock->size ?? '-' }}</td>
                        <td class="text-center">{{ $restock->quantity }} unit</td>
                        <td class="text-right">Rp {{ number_format($restock->total_cost, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="color: var(--gray); padding: 1.5rem;">Tidak ada data pengeluaran restock untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <table class="summary-table">
                <tr>
                    <td>Total Transaksi Restock</td>
                    <td class="text-right font-bold">{{ $data->count() }} kali</td>
                </tr>
                <tr>
                    <td>Total Kuantitas Masuk</td>
                    <td class="text-right font-bold">{{ $data->sum('quantity') }} unit</td>
                </tr>
                <tr class="total-row">
                    <td>Total Pengeluaran</td>
                    <td class="text-right">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;" class="text-center">No</th>
                    <th style="width: 15%;">ID Transaksi</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 45%;">Item Terjual</th>
                    <th style="width: 15%;" class="text-right">Total Pemasukan</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSales = 0; @endphp
                @forelse($data as $index => $sale)
                    @php $totalSales += $sale->total_amount; @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>#TRX-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <ul style="list-style-type: none; margin: 0; padding: 0;">
                                @foreach($sale->items as $item)
                                    <li>- {{ $item->product->name ?? 'Produk Dihapus' }} (Ukuran: {{ $item->size }}, x{{ $item->quantity }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="color: var(--gray); padding: 1.5rem;">Tidak ada data penjualan untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <table class="summary-table">
                <tr>
                    <td>Total Transaksi Penjualan</td>
                    <td class="text-right font-bold">{{ $data->count() }} kali</td>
                </tr>
                <tr class="total-row">
                    <td>Total Pemasukan</td>
                    <td class="text-right">Rp {{ number_format($totalSales, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <p>Jakarta, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
            <p style="margin-top: 5px; font-weight: 500;">Dibuat Oleh,</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: 700; margin-bottom: 2px;">{{ auth()->user()->name }}</p>
            <p style="color: var(--gray); margin: 0; text-transform: capitalize;">{{ auth()->user()->role }} Toko</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Delay slightly to ensure page rendering is fully completed
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
