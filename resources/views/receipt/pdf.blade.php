<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - {{ $transaksi->idtransaksi }}</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 12px; 
            margin: 0;
            padding: 20px;
        }
        
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4B2E05;
            padding-bottom: 15px;
        }
        
        .receipt-title {
            font-size: 24px;
            font-weight: bold;
            color: #4B2E05;
            margin-bottom: 5px;
        }
        
        .receipt-subtitle {
            font-size: 14px;
            color: #8B5E3C;
            margin-bottom: 10px;
        }
        
        .receipt-info {
            font-size: 10px;
            color: #666;
        }
        
        .receipt-body {
            margin: 20px 0;
        }
        
        .receipt-section {
            margin-bottom: 15px;
        }
        
        .receipt-section h4 {
            font-size: 14px;
            color: #4B2E05;
            margin-bottom: 8px;
            border-bottom: 1px solid #C19A6B;
            padding-bottom: 3px;
        }
        
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 2px 0;
        }
        
        .receipt-row.total {
            border-top: 2px solid #4B2E05;
            padding-top: 8px;
            margin-top: 10px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .receipt-row.payment {
            background-color: #F2E8CF;
            padding: 8px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .receipt-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #C19A6B;
            font-size: 10px;
            color: #666;
        }
        
        .receipt-thanks {
            font-size: 14px;
            color: #4B2E05;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .receipt-qr {
            margin: 15px 0;
            text-align: center;
        }
        
        .receipt-qr-placeholder {
            width: 80px;
            height: 80px;
            border: 2px solid #C19A6B;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #8B5E3C;
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <div class="receipt-title">SINI MAMPIR</div>
        <div class="receipt-subtitle">Restaurant & Cafe</div>
        <div class="receipt-info">
            Jl. Restoran No. 123, Kota<br>
            Telp: (021) 1234-5678<br>
            Email: info@sinimampir.com
        </div>
    </div>

    <div class="receipt-body">
        <div class="receipt-section">
            <h4>INFORMASI TRANSAKSI</h4>
            <div class="receipt-row">
                <span>No. Struk:</span>
                <span>{{ $transaksi->idtransaksi }}</span>
            </div>
            <div class="receipt-row">
                <span>Tanggal:</span>
                <span>{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="receipt-row">
                <span>Kasir:</span>
                <span>{{ $transaksi->pesanan->user->namauser ?? 'Admin' }}</span>
            </div>
        </div>

        <div class="receipt-section">
            <h4>DETAIL PESANAN</h4>
            <div class="receipt-row">
                <span>Pelanggan:</span>
                <span>{{ $transaksi->pesanan->pelanggan->namapelanggan }}</span>
            </div>
            @if($transaksi->pesanan->items && $transaksi->pesanan->items->count())
                <div style="margin-top:8px;">
                    <table width="100%" cellspacing="0" cellpadding="4" style="border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th align="left" style="border-bottom:1px solid #C19A6B;">Menu</th>
                                <th align="right" style="border-bottom:1px solid #C19A6B;">Harga</th>
                                <th align="center" style="border-bottom:1px solid #C19A6B;">Qty</th>
                                <th align="right" style="border-bottom:1px solid #C19A6B;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->pesanan->items as $it)
                                <tr>
                                    <td>{{ $it->menu->namamenu ?? '-' }}</td>
                                    <td align="right">Rp {{ number_format($it->harga, 0, ',', '.') }}</td>
                                    <td align="center">{{ $it->jumlah }}</td>
                                    <td align="right">Rp {{ number_format($it->harga * $it->jumlah, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="receipt-row">
                    <span>Menu:</span>
                    <span>{{ $transaksi->pesanan->menu->namamenu }}</span>
                </div>
                <div class="receipt-row">
                    <span>Jumlah:</span>
                    <span>{{ $transaksi->pesanan->jumlah }}x</span>
                </div>
                <div class="receipt-row">
                    <span>Harga Satuan:</span>
                    <span>Rp {{ number_format($transaksi->pesanan->menu->harga, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="receipt-section">
            <h4>RINCIAN PEMBAYARAN</h4>
            <div class="receipt-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaksi->pesanan->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row total">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row payment">
                <span>Bayar:</span>
                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row payment">
                <span>Kembalian:</span>
                <span>Rp {{ number_format($transaksi->bayar - $transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Status:</span>
                <span style="color: #8B5E3C; font-weight: bold;">{{ strtoupper($transaksi->status) }}</span>
            </div>
        </div>
    </div>

    <div class="receipt-footer">
        <div class="receipt-thanks">TERIMA KASIH ATAS KUNJUNGAN ANDA!</div>
        <div class="receipt-qr">
            <div class="receipt-qr-placeholder">
                QR CODE<br>
                {{ $transaksi->idtransaksi }}
            </div>
        </div>
        <div>
            Struk ini adalah bukti pembayaran yang sah<br>
            Simpan struk ini untuk keperluan garansi atau komplain<br>
            <br>
            Powered by SINI MAMPIR Restaurant System
        </div>
    </div>
</body>
</html>
