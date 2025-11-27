@extends('konten.layouts')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">
                    <a href="{{ route('logout') }}" 
   onclick="return confirm('Yakin mau logout?')" 
   class="btn btn-danger btn-sm">
   Logout
</a>
                    <h3 class="text-center my-4">Daftar Rencana Konten</h3>
                    
                    
                    <a href="{{ route('konten.create') }}" class="btn btn-md btn-success mb-3 shadow">
                        + Tambah Konten
                    </a>

                    {{-- Pesan Sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Pesan Error Global (Opsional, untuk debug) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Whoops!</strong> Ada input yang belum sesuai, silakan cek form kembali.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Tabel Responsive (Sama seperti sebelumnya) --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Platform</th>
                                    <th>Jenis Akun</th>
                                    <th>Tgl Upload</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($konten as $k)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td> 
                                        <td class="fw-bold">{{ $k->judul }}</td>
                                        <td>
                                            @if($k->platform == 'Instagram') <span class="badge bg-danger">Instagram</span>
                                            @elseif($k->platform == 'TikTok') <span class="badge bg-dark">TikTok</span>
                                            @else <span class="badge bg-primary">{{ $k->platform }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $k->jenis_akun }}</td>
                                        <td>{{ date('d M Y', strtotime($k->tanggal_upload)) }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $k->status == 'Posted' ? 'bg-success' : 'bg-warning' }}">
                                                {{ $k->status }}
                                            </span>
                                        </td>

                                        <td>{{ $k->catatan }}</td>
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('konten.destroy', $k->id) }}" method="POST">
                                                <a href="{{ route('konten.edit', $k->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Data Kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection