@extends('layouts.dashboard', ['pageTitle' => 'Data Produk'])

@section('title', 'Data Produk — Irish')

@section('content')
    @if ($flashMessage !== '')
        <p class="sales-message alert-success" role="status" aria-live="polite">{{ $flashMessage }}</p>
    @endif
    @if ($errors->any())
        <p class="sales-message alert-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <section class="stats stats-products">
        <div class="stat-card">
            <div>
                <h3>{{ $products->count() }}</h3>
                <p>Total Produk</p>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <h3>{{ $products->where('status_pengajuan', 'disetujui')->count() }}</h3>
                <p>Produk Aktif</p>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <h3>{{ $products->where('status_pengajuan', 'menunggu')->count() }}</h3>
                <p>Menunggu Persetujuan</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Daftar Produk Preloved</h2>
            <div class="panel-head-actions">
                <a href="{{ route('dashboard.laporan.produk') }}" class="profile-edit" target="_blank">&#11015; Download Laporan PDF</a>
                <button type="button" id="open-add-product" class="btn-submit btn-inline">+ Tambah Produk</button>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $prod)
                        @php
                            $badgeClass = match($prod->status_pengajuan) {
                                'disetujui' => 'badge badge-success',
                                'menunggu' => 'badge badge-warning',
                                'ditolak' => 'badge badge-danger',
                                default => 'badge badge-neutral',
                            };
                        @endphp
                        <tr>
                            <td>{{ $prod->id }}</td>
                            <td>
                                <img src="{{ asset($prod->foto) }}" alt="{{ $prod->nama_produk }}" class="product-thumb" width="40" height="40">
                            </td>
                            <td>{{ $prod->nama_produk }}</td>
                            <td>{{ $prod->kategori }}</td>
                            <td>Rp{{ number_format((float) $prod->harga, 0, ',', '.') }}</td>
                            <td>{{ $prod->stok }}</td>
                            <td>
                                <span class="{{ $badgeClass }}">{{ ucfirst($prod->status_pengajuan) }}</span>
                            </td>
                            <td>{{ date('d M Y', strtotime($prod->created_at)) }}</td>
                            <td>
                                <div class="action-group">
                                    <button
                                        type="button"
                                        class="profile-edit js-edit-product"
                                        data-id="{{ $prod->id }}"
                                        data-nama="{{ $prod->nama_produk }}"
                                        data-kategori="{{ $prod->kategori }}"
                                        data-deskripsi="{{ $prod->deskripsi }}"
                                        data-harga="{{ $prod->harga }}"
                                        data-stok="{{ $prod->stok }}"
                                        data-status="{{ $prod->status_pengajuan }}"
                                    >Edit</button>
                                    <form action="{{ route('dashboard.produk.deactivate', $prod->id) }}" method="post" onsubmit="return confirm('Nonaktifkan produk ini? Stok akan diubah ke 0 dan status menjadi ditolak.');">
                                        @csrf
                                        <button type="submit" class="btn-delete btn-sm">Nonaktifkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Belum ada produk preloved. Klik "+ Tambah Produk" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('dialogs')
    <dialog id="product-add-dialog" class="profile-dialog" aria-labelledby="add-product-title">
        <form action="{{ route('dashboard.produk.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <h2 id="add-product-title">Tambah Produk Preloved</h2>

            <label for="add-nama">Nama Produk</label>
            <input id="add-nama" name="nama_produk" type="text" maxlength="100" required>

            <label for="add-kategori">Kategori</label>
            <input id="add-kategori" name="kategori" type="text" maxlength="50" placeholder="Misal: Pakaian, Elektronik, Buku" required>

            <label for="add-deskripsi">Deskripsi</label>
            <textarea id="add-deskripsi" name="deskripsi" rows="3" class="dialog-control" required></textarea>

            <label for="add-harga">Harga (Rp)</label>
            <input id="add-harga" name="harga" type="number" min="1" required>

            <label for="add-stok">Stok</label>
            <input id="add-stok" name="stok" type="number" min="0" value="1" required>

            <label for="add-gambar">Foto Produk</label>
            <input id="add-gambar" name="foto" type="file" accept="image/*" required>

            <div class="dialog-actions">
                <button type="button" id="cancel-add-product">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <dialog id="product-edit-dialog" class="profile-dialog" aria-labelledby="edit-product-title">
        <form id="product-edit-form" action="" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="edit-product-id" name="id" value="">
            <h2 id="edit-product-title">Edit Produk Preloved</h2>

            <label for="edit-nama">Nama Produk</label>
            <input id="edit-nama" name="nama_produk" type="text" maxlength="100" required>

            <label for="edit-kategori">Kategori</label>
            <input id="edit-kategori" name="kategori" type="text" maxlength="50" required>

            <label for="edit-deskripsi">Deskripsi</label>
            <textarea id="edit-deskripsi" name="deskripsi" rows="3" class="dialog-control" required></textarea>

            <label for="edit-harga">Harga (Rp)</label>
            <input id="edit-harga" name="harga" type="number" min="1" required>

            <label for="edit-stok">Stok</label>
            <input id="edit-stok" name="stok" type="number" min="0" required>

            <label for="edit-status">Status Pengajuan</label>
            <select id="edit-status" name="status_pengajuan" class="dialog-control" required>
                <option value="menunggu">Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>

            <label for="edit-gambar">Foto Baru (opsional)</label>
            <input id="edit-gambar" name="foto" type="file" accept="image/*">

            <div class="dialog-actions">
                <button type="button" id="cancel-edit-product">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </dialog>
@endpush

@push('scripts')
    <script>
        const addProdDialog = document.querySelector('#product-add-dialog');
        const editProdDialog = document.querySelector('#product-edit-dialog');
        document.querySelector('#open-add-product')?.addEventListener('click', () => addProdDialog?.showModal());
        document.querySelector('#cancel-add-product')?.addEventListener('click', () => addProdDialog?.close());
        document.querySelector('#cancel-edit-product')?.addEventListener('click', () => editProdDialog?.close());

        document.querySelectorAll('.js-edit-product').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                document.querySelector('#product-edit-form').action = `/dashboard/produk/${id}/update`;
                document.querySelector('#edit-product-id').value = id;
                document.querySelector('#edit-nama').value = btn.dataset.nama;
                document.querySelector('#edit-kategori').value = btn.dataset.kategori;
                document.querySelector('#edit-deskripsi').value = btn.dataset.deskripsi;
                document.querySelector('#edit-harga').value = btn.dataset.harga;
                document.querySelector('#edit-stok').value = btn.dataset.stok;
                document.querySelector('#edit-status').value = btn.dataset.status;
                editProdDialog?.showModal();
            });
        });
    </script>
@endpush
