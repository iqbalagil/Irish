@extends('layouts.dashboard', ['pageTitle' => 'Data Penjualan'])

@section('title', 'Data Penjualan — Irish')

@section('content')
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

    <h2 class="section-title">Tren Aktivitas 7 Hari Terakhir</h2>
    <section class="charts-grid" aria-label="Grafik Tren Data">
        <article class="chart-card">
            <div class="chart-card-head">
                <div>
                    <span class="chart-category">Data Penjualan</span>
                    <h3>Seberapa banyak transaksi terjadi per hari?</h3>
                </div>
                <strong class="chart-total">{{ $chartTotals['sales'] }} transaksi</strong>
            </div>
            @if ($chartTotals['sales'] > 0)
                <div class="chart-canvas-wrap">
                    {!! $salesChart->container() !!}
                </div>
            @else
                <p class="chart-empty">Belum ada transaksi dalam 7 hari terakhir. Transaksi baru dari katalog akan muncul di sini.</p>
            @endif
        </article>

        <article class="chart-card">
            <div class="chart-card-head">
                <div>
                    <span class="chart-category">Data Booking Reservasi</span>
                    <h3>Seberapa banyak reservasi masuk per hari?</h3>
                </div>
                <strong class="chart-total">{{ $chartTotals['booking'] }} booking</strong>
            </div>
            @if ($chartTotals['booking'] > 0)
                <div class="chart-canvas-wrap">
                    {!! $bookingChart->container() !!}
                </div>
            @else
                <p class="chart-empty">Belum ada booking dalam 7 hari terakhir. Pengajuan reservasi baru akan muncul di sini.</p>
            @endif
        </article>

        <article class="chart-card">
            <div class="chart-card-head">
                <div>
                    <span class="chart-category">Data User</span>
                    <h3>Seberapa banyak user baru mendaftar per hari?</h3>
                </div>
                <strong class="chart-total">{{ $chartTotals['user'] }} user</strong>
            </div>
            @if ($chartTotals['user'] > 0)
                <div class="chart-canvas-wrap">
                    {!! $userChart->container() !!}
                </div>
            @else
                <p class="chart-empty">Belum ada pendaftaran user dalam 7 hari terakhir. Akun baru akan muncul di sini.</p>
            @endif
        </article>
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
@endsection

@push('dialogs')
    <dialog id="receipt-dialog" class="profile-dialog" aria-labelledby="receipt-title">
        <h2 id="receipt-title">Detail Transaksi</h2>
        <div id="receipt-body" class="receipt-body"></div>
        <div class="dialog-actions">
            <button type="button" id="close-receipt">Tutup</button>
        </div>
    </dialog>
@endpush

@push('scripts')
    @if ($chartTotals['sales'] > 0 || $chartTotals['booking'] > 0 || $chartTotals['user'] > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
        @if ($chartTotals['sales'] > 0)
            {!! $salesChart->script() !!}
        @endif
        @if ($chartTotals['booking'] > 0)
            {!! $bookingChart->script() !!}
        @endif
        @if ($chartTotals['user'] > 0)
            {!! $userChart->script() !!}
        @endif
    @endif
@endpush
