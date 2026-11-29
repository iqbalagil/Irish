<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan — Irish</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <div class="dashboard">
        @include('dashboard.partials.sidebar')

        <main class="main">
            <div class="topbar">
                <h1>Data Penjualan</h1>
                <div class="topbar-profile">
                    <div>
                        <span id="nama_admin">{{ $adminProfile->nama_admin }}</span>
                        <small id="email_admin">{{ $adminProfile->email_admin }}</small>
                    </div>
                    <button type="button" id="edit-profile" class="profile-edit">Ubah profil</button>
                </div>
            </div>

            <section class="stats stats-sales">
                <div class="stat-card">
                    <div>
                        <h3 id="total-sales">{{ (int) $summary->total_penjualan }}</h3>
                        <p>Total Penjualan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3 id="total-revenue">Rp{{ number_format((float) ($summary->total_pendapatan ?? 0), 0, ',', '.') }}</h3>
                        <p>Total Pendapatan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3 id="monthly-sales">{{ (int) $summary->penjualan_bulan_ini }}</h3>
                        <p>Penjualan Bulan Ini</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3 id="today-revenue">Rp{{ number_format((float) ($summary->pendapatan_hari_ini ?? 0), 0, ',', '.') }}</h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                </div>
            </section>

            <h2 class="section-title">Ringkasan Data</h2>
            <section class="stats stats-overview">
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->total_produk_aktif }}</h3>
                        <p>Produk Aktif</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->produk_menunggu }}</h3>
                        <p>Produk Menunggu</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->booking_menunggu }}</h3>
                        <p>Booking Menunggu</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->booking_dikonfirmasi }}</h3>
                        <p>Booking Dikonfirmasi</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->total_pengguna }}</h3>
                        <p>Total Pengguna</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div>
                        <h3>{{ (int) $widgetStats->total_feedback }}</h3>
                        <p>Total Feedback</p>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Rincian Penjualan</h2>
                    <a href="{{ route('dashboard.laporan.penjualan') }}" class="profile-edit" target="_blank">&#11015; Download Laporan PDF</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Produk</th>
                                <th>Pembeli</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sales-rows">
                            @forelse ($transactions as $trx)
                                <tr>
                                    <td>{{ $trx->kode_transaksi }}</td>
                                    <td>{{ $trx->nama_produk }}</td>
                                    <td>{{ $trx->nama_pembeli }}</td>
                                    <td>{{ date('d M Y, H:i', strtotime($trx->tanggal)) }}</td>
                                    <td>{{ (int) $trx->jumlah }}</td>
                                    <td>Rp{{ number_format((float) $trx->total, 0, ',', '.') }}</td>
                                    <td>{{ $trx->status }}</td>
                                    <td>
                                        <button
                                            type="button"
                                            class="receipt-button"
                                            data-transaction-id="{{ $trx->kode_transaksi }}"
                                            data-product-name="{{ $trx->nama_produk }}"
                                            data-quantity="{{ (int) $trx->jumlah }}"
                                            data-buyer-name="{{ $trx->nama_pembeli }}"
                                            data-buyer-email="{{ $trx->email_pembeli }}"
                                            data-payment-method="{{ $trx->metode_pembayaran }}"
                                            data-total="{{ (int) $trx->total }}"
                                            data-status="{{ $trx->status }}"
                                        >Lihat detail</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">Belum ada transaksi. Pilih produk dari halaman utama.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <p id="sales-message" class="sales-message" role="status" aria-live="polite">
                @if (request('profile') === 'updated')
                    Profil admin berhasil disimpan ke database.
                @elseif (session('profile_error'))
                    {{ session('profile_error') }}
                @endif
            </p>
        </main>
    </div>

    <dialog id="receipt-dialog" class="profile-dialog" aria-labelledby="receipt-title">
        <h2 id="receipt-title">Detail Transaksi</h2>
        <div id="receipt-body"></div>
        <div class="dialog-actions">
            <button type="button" id="close-receipt">Tutup</button>
        </div>
    </dialog>

    @include('dashboard.partials.profile_dialog')
</body>
</html>
