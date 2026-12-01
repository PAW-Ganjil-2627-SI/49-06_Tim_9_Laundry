<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Bahan Pembersih Laundry</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="container">
        <header>
            <h1>Manajemen Bahan Pembersih</h1>
            <p>Modul Pengelolaan Operasional Bahan Pembersih Laundry</p>
            
            @auth
                <div style="margin-top: 10px; font-size: 14px; background: rgba(255,255,255,0.1); padding: 8px; border-radius: 5px;">
                    Login sebagai: <b>{{ auth()->user()->name }}</b> | Role: <b>{{ auth()->user()->role }}</b>
                </div>
            @endauth

            <form action="{{ route('logout') }}" method="POST" style="margin-top: 10px;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 8px 20px; cursor: pointer; font-size: 14px;">Exit / Logout</button>
            </form>
        </header>

        <main>
            <!-- Form Input Hanya untuk Admin & Petugas -->
            @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->role === 'petugas'))
                <section class="form-section">
                    <h2>{{ isset($edit_data) ? 'Edit Bahan Pembersih' : 'Tambah Bahan Pembersih' }}</h2>
                    
                    <form action="{{ route('bahan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $edit_data->id ?? '' }}">
                        
                        <div class="form-group">
                            <label>Nama Bahan:</label>
                            <input type="text" name="nama_bahan" value="{{ $edit_data->nama_bahan ?? old('nama_bahan') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori:</label>
                            <input type="text" name="kategori" value="{{ $edit_data->kategori ?? old('kategori') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Merek:</label>
                            <input type="text" name="merek" value="{{ $edit_data->merek ?? old('merek') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Stok:</label>
                            <input type="number" name="stok" value="{{ $edit_data->stok ?? old('stok') }}" min="0" required>
                        </div>

                        <div class="form-group">
                            <label>Satuan:</label>
                            <input type="text" name="satuan" value="{{ $edit_data->satuan ?? old('satuan') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Supplier:</label>
                            <input type="text" name="nama_supplier" value="{{ $edit_data->nama_supplier ?? old('nama_supplier') }}" required>
                        </div>

                        <button type="submit" class="btn-submit" style="margin-top: 15px;">Simpan Data</button>
                        
                        @isset($edit_data)
                            <a href="{{ route('bahan.index') }}" class="btn-cancel">Batal</a>
                        @endisset
                    </form>
                </section>
            @endif

            <!-- Tabel Data -->
            <section class="table-section" style="margin-top: 30px;">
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
                            @if(auth()->check() && auth()->user()->role !== 'pelanggan')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($list_bahan as $index =>$item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_bahan }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->merek }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>{{ $item->satuan }}</td>
                            <td>{{ $item->nama_supplier }}</td>
                            
                            @if(auth()->check() && auth()->user()->role !== 'pelanggan')
                                <td>
                                    <a href="{{ route('bahan.edit', $item->id) }}" class="btn-edit">Edit</a>
                                    
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('bahan.destroy', $item->id) }}" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    @endif
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->check() && auth()->user()->role !== 'pelanggan' ? 8 : 7 }}" style="text-align: center; color: #7f8c8d; padding: 20px;">Belum ada data bahan pembersih.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>
