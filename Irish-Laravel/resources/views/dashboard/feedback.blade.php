@extends('layouts.dashboard', ['pageTitle' => 'Feedback Pengguna'])

@section('title', 'Feedback Pengguna — Irish')

@section('content')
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
@endsection
