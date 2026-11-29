<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking — Irish</title>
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
                <h1>Data Booking</h1>
                <div class="topbar-profile">
                    <div>
                        <span id="nama_admin">{{ $adminProfile->nama_admin }}</span>
                        <small id="email_admin">{{ $adminProfile->email_admin }}</small>
                    </div>
                    <a href="{{ route('dashboard.index') }}" class="profile-edit">Ubah profil</a>
                </div>
            </div>

            @if ($flashMessage !== '')
                <p class="sales-message" role="status" aria-live="polite" style="margin-bottom: 16px; color: #2e9e5b; font-weight: 600;">{{ $flashMessage }}</p>
            @endif
            @if ($errors->any())
                <p class="sales-message" role="alert" style="margin-bottom: 16px; color: var(--red); font-weight: 600;">{{ $errors->first() }}</p>
            @endif

            <section class="panel">
                <div class="panel-head">
                    <h2>Tempat Booking</h2>
                </div>
                <div class="booking-grid">
                    @forelse ($places as $place)
                        <article class="booking-card">
                            <img src="{{ asset($place->gambar) }}" alt="{{ $place->nama_tempat }}">
                            <div class="booking-body">
                                <h3>{{ $place->nama_tempat }}</h3>
                                <p>{{ $place->deskripsi }}</p>
                                <small style="color: var(--gray); font-size: 12px;">Jadwal: {{ date('d M Y H:i', strtotime($place->waktu_booking)) }}</small>
                                <span class="booking-price">Rp{{ number_format((int) $place->harga_sewa, 0, ',', '.') }}/jam</span>
                                <div style="display: flex; gap: 8px; margin-top: 4px;">
                                    <button
                                        type="button"
                                        class="profile-edit js-edit-place"
                                        data-id="{{ $place->id }}"
                                        data-nama="{{ $place->nama_tempat }}"
                                        data-deskripsi="{{ $place->deskripsi }}"
                                        data-waktu="{{ date('Y-m-d\TH:i', strtotime($place->waktu_booking)) }}"
                                        data-harga="{{ $place->harga_sewa }}"
                                    >Edit</button>
                                    <form action="{{ route('dashboard.booking.delete', $place->id) }}" method="post" onsubmit="return confirm('Nonaktifkan tempat booking ini?');">
                                        @csrf
                                        <button type="submit" class="btn-delete" style="margin-top: 0;">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p>Belum ada tempat booking aktif. Tambahkan melalui formulir di bawah.</p>
                    @endforelse
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Tambah Data Booking</h2>
                </div>
                <form class="booking-form" action="{{ route('dashboard.booking.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama Tempat</label>
                        <input type="text" id="nama" name="nama_tempat" placeholder="Contoh: Studio Musik" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input type="text" id="deskripsi" name="deskripsi" placeholder="Deskripsi singkat tempat" required>
                    </div>
                    <div class="form-group">
                        <label for="waktu">Waktu Booking</label>
                        <input type="datetime-local" id="waktu" name="waktu_booking" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga Sewa (Rp)</label>
                        <input type="number" id="harga" name="harga_sewa" min="0" placeholder="150000" required>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar Tempat</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn-submit">Tambah Tempat</button>
                </form>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Reservasi Pelanggan</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Pemesan</th>
                                <th>Tempat</th>
                                <th>Jadwal</th>
                                <th>Keperluan</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $res)
                                <tr>
                                    <td>
                                        {{ $res->nama_pemesan }}<br>
                                        <small style="color: var(--gray);">{{ $res->nomor_hp }}</small>
                                    </td>
                                    <td>{{ $res->tempat?->nama_tempat ?? '-' }}</td>
                                    <td>
                                        {{ date('d M Y', strtotime($res->tanggal)) }}<br>
                                        <small style="color: var(--gray);">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }}</small>
                                    </td>
                                    <td>{{ $res->keperluan }}</td>
                                    <td>Rp{{ number_format((int) $res->total_biaya, 0, ',', '.') }}</td>
                                    <td>{{ $res->status }}</td>
                                    <td>
                                        <form action="{{ route('dashboard.booking.status', $res->id) }}" method="post" style="display: flex; gap: 6px; align-items: center;">
                                            @csrf
                                            <select name="status" style="padding: 6px 8px; border: 1px solid var(--line); border-radius: 6px;">
                                                @foreach (['menunggu', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'] as $st)
                                                    <option value="{{ $st }}" {{ $res->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="receipt-button">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">Belum ada data reservasi pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <dialog id="edit-place-dialog" class="profile-dialog" aria-labelledby="edit-place-title">
        <form id="edit-place-form" action="" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="edit-place-id" name="id" value="">
            <h2 id="edit-place-title">Ubah Tempat Booking</h2>
            <label for="edit-place-nama">Nama Tempat</label>
            <input id="edit-place-nama" name="nama_tempat" type="text" maxlength="100" required>
            <label for="edit-place-deskripsi">Deskripsi</label>
            <textarea id="edit-place-deskripsi" name="deskripsi" rows="3" style="width:100%; border:1px solid var(--line); border-radius:8px; padding:10px; font:inherit;" required></textarea>
            <label for="edit-place-waktu">Waktu Booking</label>
            <input id="edit-place-waktu" name="waktu_booking" type="datetime-local" required>
            <label for="edit-place-harga">Harga</label>
            <input id="edit-place-harga" name="harga_sewa" type="number" min="0" required>
            <label for="edit-place-gambar">Gambar Baru (opsional)</label>
            <input id="edit-place-gambar" name="gambar" type="file" accept="image/*">
            <div class="dialog-actions">
                <button type="button" id="cancel-edit-place">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    @include('dashboard.partials.profile_dialog')
    <script>
        const editDialog = document.querySelector('#edit-place-dialog');
        const cancelEditBtn = document.querySelector('#cancel-edit-place');
        document.querySelectorAll('.js-edit-place').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                document.querySelector('#edit-place-form').action = `/dashboard/booking/${id}/update`;
                document.querySelector('#edit-place-id').value = id;
                document.querySelector('#edit-place-nama').value = btn.dataset.nama;
                document.querySelector('#edit-place-deskripsi').value = btn.dataset.deskripsi;
                document.querySelector('#edit-place-waktu').value = btn.dataset.waktu;
                document.querySelector('#edit-place-harga').value = btn.dataset.harga;
                editDialog?.showModal();
            });
        });
        cancelEditBtn?.addEventListener('click', () => editDialog?.close());
    </script>
</body>
</html>
