<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; margin: 0; padding: 0; }
  .header { background: #da4242; color: #fff; padding: 18px 24px; margin-bottom: 20px; }
  .header h1 { font-size: 20px; margin: 0; letter-spacing: 1px; }
  .header p  { font-size: 11px; margin: 4px 0 0; opacity: 0.85; }
  table { border-collapse: collapse; }
  thead th { background: #da4242; color: #fff; padding: 9px 10px; text-align: left; font-size: 11px; letter-spacing: 0.5px; }
  .footer { text-align: right; font-size: 10px; color: #999; padding: 16px 24px; }
</style>
</head>
<body>
  <div class="header">
    <h1>IRISH — Laporan Penjualan</h1>
    <p>Dicetak pada: {{ $tanggalCetak }} &nbsp;|&nbsp; Total {{ (int) ($summary->total_penjualan ?? 0) }} transaksi aktif</p>
  </div>

  <table style="margin: 0 24px 20px; width: calc(100% - 48px);">
    <tr>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#da4242;">{{ (int) ($summary->total_penjualan ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Total Transaksi</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#da4242;">Rp{{ number_format((float) ($summary->total_pendapatan ?? 0), 0, ',', '.') }}</strong><br>
        <span style="font-size:11px; color:#666;">Total Pendapatan</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#da4242;">{{ (int) ($summary->penjualan_bulan_ini ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Penjualan Bulan Ini</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#da4242;">Rp{{ number_format((float) ($summary->pendapatan_hari_ini ?? 0), 0, ',', '.') }}</strong><br>
        <span style="font-size:11px; color:#666;">Pendapatan Hari Ini</span>
      </td>
    </tr>
  </table>

  <table style="margin: 0 24px; width: calc(100% - 48px);">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Produk</th>
        <th>Pembeli</th>
        <th style="text-align:right;">Qty</th>
        <th style="text-align:right;">Harga Satuan</th>
        <th style="text-align:right;">Total</th>
        <th>Metode</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($transaksi as $i => $trx)
        <tr style="background: {{ $i % 2 === 0 ? '#fff' : '#fafafa' }}">
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $i + 1 }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $trx->kode_transaksi }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $trx->nama_produk }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $trx->nama_pembeli }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; text-align:right;">{{ (int) $trx->jumlah }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; text-align:right;">Rp{{ number_format((float) $trx->harga_satuan, 0, ',', '.') }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; text-align:right; font-weight:600;">Rp{{ number_format((float) $trx->total, 0, ',', '.') }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $trx->metode_pembayaran }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $trx->status }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; font-size:11px;">{{ date('d M Y H:i', strtotime($trx->tanggal)) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="10" style="padding:14px; text-align:center; color:#666;">Belum ada data transaksi aktif.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">Irish &copy; {{ date('Y') }}</div>
</body>
</html>
