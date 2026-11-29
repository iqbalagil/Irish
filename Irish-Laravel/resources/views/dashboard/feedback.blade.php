<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Pengguna — Irish</title>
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
                <h1>Feedback Pengguna</h1>
                <div class="topbar-profile">
                    <div>
                        <span id="nama_admin">{{ $adminProfile->nama_admin }}</span>
                        <small id="email_admin">{{ $adminProfile->email_admin }}</small>
                    </div>
                    <a href="{{ route('dashboard.index') }}" class="profile-edit">Ubah profil</a>
                </div>
            </div>

            <section class="panel">
                <div class="panel-head">
                    <h2>Daftar Feedback</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Produk / Tempat</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($feedbacks as $fb)
                                <tr>
                                    <td>{{ $fb->nama_pengguna }}</td>
                                    <td>{{ $fb->produk?->nama_produk ?? $fb->tempat?->nama_tempat ?? 'Umum' }}</td>
                                    <td>{{ $fb->pesan }}</td>
                                    <td>{{ date('d M Y', strtotime($fb->tanggal)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Belum ada feedback pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    @include('dashboard.partials.profile_dialog')
</body>
</html>
