@extends('layouts.public')

@section('title', 'Booking Tempat — IRISH')

@section('content')
    <section class="style catalog-page public-booking-page">
        <h2>BOOKING TEMPAT</h2>
        <p class="shop-status">Pilih ruangan yang tersedia dan ajukan jadwal reservasi kamu.</p>

        @if (session('booking_success'))
            <p class="public-alert public-alert-success" role="status">{{ session('booking_success') }}</p>
        @endif
        @if (session('booking_error'))
            <p class="public-alert public-alert-error" role="alert">{{ session('booking_error') }}</p>
        @endif
        @if ($errors->any())
            <p class="public-alert public-alert-error" role="alert">{{ $errors->first() }}</p>
        @endif

        <div class="public-booking-grid">
            @forelse ($places as $place)
                <article class="product-card">
                    <img src="{{ asset($place->gambar) }}" alt="{{ $place->nama_tempat }}" width="300" height="200" style="width:100%; height:200px; object-fit:cover;">
                    <div class="product-body">
                        <h3>{{ $place->nama_tempat }}</h3>
                        <p>{{ $place->deskripsi }}</p>
                        <strong>Rp{{ number_format((int) $place->harga_sewa, 0, ',', '.') }} / jam</strong>
                        <span class="product-stock">Jadwal tersedia: {{ date('d M Y H:i', strtotime($place->waktu_booking)) }}</span>
                        <div class="product-card-actions">
                            @if (session('user_id'))
                                <button
                                    type="button"
                                    class="js-book-place"
                                    data-place-id="{{ $place->id }}"
                                    data-place-name="{{ $place->nama_tempat }}"
                                    data-place-price="{{ (int) $place->harga_sewa }}"
                                >Pilih Tempat Ini</button>
                            @elseif (session('admin_id'))
                                <a href="{{ route('dashboard.booking') }}" class="nav-btn nav-btn-outline nav-btn-full">Kelola di Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="nav-btn nav-btn-primary nav-btn-full">Masuk untuk Booking</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="shop-status">Belum ada ruangan yang tersedia saat ini.</p>
            @endforelse
        </div>

        @if (session('user_id') && $myBookings->isNotEmpty())
            <div class="public-my-bookings">
                <h3>Riwayat Reservasi Kamu</h3>
                <div class="public-booking-table-wrap">
                    <table class="public-booking-table">
                        <thead>
                            <tr>
                                <th>Tempat</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($myBookings as $item)
                                <tr>
                                    <td>{{ $item->tempat?->nama_tempat ?? '-' }}</td>
                                    <td>{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                                    <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                                    <td>Rp{{ number_format((int) $item->total_biaya, 0, ',', '.') }}</td>
                                    <td><span class="feedback-item-product">{{ ucfirst($item->status) }}</span></td>
                                    <td>
                                        @if ($item->status === 'menunggu')
                                            <div class="public-booking-actions">
                                                <button
                                                    type="button"
                                                    class="public-action-btn js-edit-my-booking"
                                                    data-booking-id="{{ $item->id }}"
                                                    data-tempat-id="{{ $item->tempat_id }}"
                                                    data-nama="{{ $item->nama_pemesan }}"
                                                    data-hp="{{ $item->nomor_hp }}"
                                                    data-tanggal="{{ date('Y-m-d', strtotime($item->tanggal)) }}"
                                                    data-mulai="{{ substr($item->jam_mulai, 0, 5) }}"
                                                    data-selesai="{{ substr($item->jam_selesai, 0, 5) }}"
                                                    data-keperluan="{{ $item->keperluan }}"
                                                >Ubah</button>
                                                <form method="post" action="{{ route('booking.public.cancel', $item->id) }}" onsubmit="return confirm('Batalkan reservasi ini?');">
                                                    @csrf
                                                    <button type="submit" class="public-action-btn public-action-danger">Batalkan</button>
                                                </form>
                                            </div>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('dialogs')
    @if (session('user_id'))
        <dialog id="public-booking-dialog" class="shop-dialog" aria-labelledby="pb-dialog-title">
            <form method="post" action="{{ route('booking.public.store') }}">
                @csrf
                <input type="hidden" id="pb-tempat-id" name="tempat_id" value="{{ old('tempat_id') }}">
                <div class="dialog-heading">
                    <h2 id="pb-dialog-title">Ajukan Reservasi</h2>
                    <button type="button" id="close-public-booking" class="close-dialog" aria-label="Tutup">&times;</button>
                </div>
                <p id="pb-place-info" class="selected-product"></p>
                <label for="pb-nama">Nama Pemesan</label>
                <input id="pb-nama" name="nama_pemesan" type="text" maxlength="50" value="{{ old('nama_pemesan', session('username')) }}" required>
                <label for="pb-hp">Nomor HP</label>
                <input id="pb-hp" name="nomor_hp" type="tel" maxlength="15" value="{{ old('nomor_hp') }}" placeholder="08123456789" required>
                <label for="pb-tanggal">Tanggal</label>
                <input id="pb-tanggal" name="tanggal" type="date" min="{{ date('Y-m-d') }}" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                <label for="pb-mulai">Jam Mulai</label>
                <input id="pb-mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai', '10:00') }}" required>
                <label for="pb-selesai">Jam Selesai</label>
                <input id="pb-selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai', '12:00') }}" required>
                <label for="pb-keperluan">Keperluan</label>
                <input id="pb-keperluan" name="keperluan" type="text" maxlength="100" value="{{ old('keperluan') }}" placeholder="Misal: Foto katalog / fitting" required>
                <button type="submit" class="pay-button">Kirim Reservasi</button>
            </form>
        </dialog>

        <dialog id="edit-public-booking-dialog" class="shop-dialog" aria-labelledby="epb-dialog-title">
            <form id="edit-public-booking-form" method="post" action="">
                @csrf
                <div class="dialog-heading">
                    <h2 id="epb-dialog-title">Ubah Reservasi</h2>
                    <button type="button" id="close-edit-public-booking" class="close-dialog" aria-label="Tutup">&times;</button>
                </div>
                <label for="epb-tempat-id">Tempat</label>
                <select id="epb-tempat-id" name="tempat_id" required>
                    @foreach ($places as $place)
                        <option value="{{ $place->id }}">{{ $place->nama_tempat }} (Rp{{ number_format((int) $place->harga_sewa, 0, ',', '.') }}/jam)</option>
                    @endforeach
                </select>
                <label for="epb-nama">Nama Pemesan</label>
                <input id="epb-nama" name="nama_pemesan" type="text" maxlength="50" required>
                <label for="epb-hp">Nomor HP</label>
                <input id="epb-hp" name="nomor_hp" type="tel" maxlength="15" required>
                <label for="epb-tanggal">Tanggal</label>
                <input id="epb-tanggal" name="tanggal" type="date" min="{{ date('Y-m-d') }}" required>
                <label for="epb-mulai">Jam Mulai</label>
                <input id="epb-mulai" name="jam_mulai" type="time" required>
                <label for="epb-selesai">Jam Selesai</label>
                <input id="epb-selesai" name="jam_selesai" type="time" required>
                <label for="epb-keperluan">Keperluan</label>
                <input id="epb-keperluan" name="keperluan" type="text" maxlength="100" required>
                <button type="submit" class="pay-button">Simpan Perubahan</button>
            </form>
        </dialog>
    @endif
@endpush
