<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; margin: 0; padding: 0; }
  .header { background: #DB4141; color: #fff; padding: 18px 24px; margin-bottom: 20px; }
  .header h1 { font-size: 20px; margin: 0; letter-spacing: 1px; }
  .header p  { font-size: 11px; margin: 4px 0 0; opacity: 0.85; }
  table { border-collapse: collapse; }
  thead th { background: #DB4141; color: #fff; padding: 9px 10px; text-align: left; font-size: 11px; letter-spacing: 0.5px; }
  .footer { text-align: right; font-size: 10px; color: #999; padding: 16px 24px; }
</style>
</head>
<body>
  <div class="header">
    <h1>IRISH — Laporan Produk Preloved</h1>
    <p>Dicetak pada: {{ $tanggalCetak }} &nbsp;|&nbsp; Total {{ (int) ($statsRow->total ?? 0) }} produk</p>
  </div>

  <table style="margin: 0 24px 20px; width: calc(100% - 48px);">
    <tr>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#DB4141;">{{ (int) ($statsRow->total ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Total Produk</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#2e9e5b;">{{ (int) ($statsRow->aktif ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Disetujui</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#c98a12;">{{ (int) ($statsRow->menunggu ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Menunggu</span>
      </td>
      <td style="padding:12px 16px; background:#fff9f9; border:1px solid #ddd; width:25%;">
        <strong style="font-size:16px; color:#DB4141;">{{ (int) ($statsRow->ditolak ?? 0) }}</strong><br>
        <span style="font-size:11px; color:#666;">Ditolak</span>
      </td>
    </tr>
  </table>

  <table style="margin: 0 24px; width: calc(100% - 48px);">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th style="text-align:right;">Harga</th>
        <th style="text-align:right;">Stok</th>
        <th>Status</th>
        <th>Dibuat</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($products as $i => $p)
        @php
          $col = match($p->status_pengajuan) {
            'disetujui' => '#2e9e5b',
            'menunggu' => '#c98a12',
            'ditolak' => '#DB4141',
            default => '#888',
          };
        @endphp
        <tr style="background: {{ $i % 2 === 0 ? '#fff' : '#fafafa' }}">
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $i + 1 }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $p->nama_produk }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">{{ $p->kategori }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; text-align:right;">Rp{{ number_format((float) $p->harga, 0, ',', '.') }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; text-align:right;">{{ (int) $p->stok }}</td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee;">
            <span style="color:{{ $col }}; font-weight:600;">{{ ucfirst($p->status_pengajuan) }}</span>
          </td>
          <td style="padding:7px 10px; border-bottom:1px solid #eee; font-size:11px;">{{ date('d M Y', strtotime($p->created_at)) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="padding:14px; text-align:center; color:#666;">Belum ada data produk.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">Irish &copy; {{ date('Y') }}</div>
</body>
</html>
