
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Bahan Pembersih Laundry</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<div class="container">

    <header>
        <h1>Manajemen Bahan Pembersih</h1>
        <p>Pengelolaan Bahan Pembersih dan Mesin Laundry</p>

        @auth
            <div style="margin-top:10px;font-size:14px;">
                Login sebagai:
                <b>{{ auth()->user()->name }}</b>
                | Role:
                <b>{{ auth()->user()->role }}</b>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-delete">
                    Exit / Logout
                </button>
            </form>
        @endauth
    </header>

    <main>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <p style="color:green">
                {{ session('success') }}
            </p>
        @endif

        @if(session('error'))
            <p style="color:red">
                {{ session('error') }}
            </p>
        @endif

        @if($errors->any())
            <div style="color:#b91c1c;margin:12px 0;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM TAMBAH DAN EDIT --}}
        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']))

            <section class="form-section">

                <h2>
                    {{ isset($edit_data) ? 'Edit' : 'Tambah' }}
                    Bahan Pembersih
                </h2>

                <form action="{{ isset($edit_data)
                    ? route('bahan.update', $edit_data->id)
                    : route('bahan.store') }}"
                    method="POST">

                    @csrf

                    @if(isset($edit_data))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama Bahan:</label>
                        <input type="text"
                            name="nama_bahan"
                            value="{{ old('nama_bahan', $edit_data->nama_bahan ?? '') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Kategori:</label>
                        <input type="text"
                            name="kategori"
                            value="{{ old('kategori', $edit_data->kategori ?? '') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Merek:</label>
                        <input type="text"
                            name="merek"
                            value="{{ old('merek', $edit_data->merek ?? '') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Stok:</label>
                        <input type="number"
                            name="stok"
                            min="0"
                            value="{{ old('stok', $edit_data->stok ?? '') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Satuan:</label>
                        <input type="text"
                            name="satuan"
                            value="{{ old('satuan', $edit_data->satuan ?? '') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Nama Supplier:</label>
                        <input type="text"
                            name="nama_supplier"
                            value="{{ old('nama_supplier', $edit_data->nama_supplier ?? '') }}"
                            required>
                    </div>

                    {{-- TANTANGAN A: DROPDOWN MESIN --}}
                    <div class="form-group">

                        <label for="mesin_id">
                            Mesin yang Menggunakan:
                        </label>

                        <select name="mesin_id" id="mesin_id">

                            <option value="">
                                -- Belum ditentukan --
                            </option>

                            @foreach($daftarMesin as $mesin)

                                <option value="{{ $mesin->id }}"
                                    @selected(
                                        (string) old(
                                            'mesin_id',
                                            $edit_data->mesin_id ?? ''
                                        ) === (string) $mesin->id
                                    )>

                                    {{ $mesin->jenis }}
                                    -
                                    {{ $mesin->kode }}
                                    ({{ $mesin->merek }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Data
                    </button>

                    @isset($edit_data)
                        <a href="{{ route('bahan.index') }}"
                            class="btn-cancel">
                            Batal
                        </a>
                    @endisset

                </form>

            </section>

        @endif

        {{-- TANTANGAN A: DAFTAR BAHAN PEMBERISH --}}
        <section class="table-section" style="margin-top:30px;">

            <h2>Daftar Bahan Pembersih</h2>

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Merek</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Supplier</th>
                        <th>Mesin</th>

                        @if(auth()->check() && auth()->user()->role !== 'pelanggan')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($list_bahan as $index => $item)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $item->nama_bahan }}</td>

                            <td>{{ $item->kategori }}</td>

                            <td>{{ $item->merek }}</td>

                            <td>{{ $item->stok }}</td>

                            <td>{{ $item->satuan }}</td>

                            <td>{{ $item->nama_supplier }}</td>

                            {{-- MENAMPILKAN NAMA MESIN --}}
                            <td>
                                {{ $item->mesin
                                    ? $item->mesin->jenis . ' - ' . $item->mesin->kode
                                    : 'Belum ditentukan' }}
                            </td>

                            @if(auth()->check() && auth()->user()->role !== 'pelanggan')

                                <td>

                                    <a href="{{ route('bahan.edit', $item->id) }}"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    @if(auth()->user()->role === 'admin')

                                        <form action="{{ route('bahan.destroy', $item->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </td>

                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" style="text-align:center;padding:20px;">
                                Belum ada data bahan pembersih.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </section>

    </main>

</div>

</body>
</html>
