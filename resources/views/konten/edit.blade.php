@extends('konten.layouts')

@section('content')
<div class="container mt-5">
    <div class="card border-0 shadow-sm rounded">
        <div class="card-body">

            <h3 class="text-center mb-3">Edit Konten</h3>

            <form action="{{ route('konten.update', $konten->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Konten</label>
                    <input type="text" name="judul" class="form-control" value="{{ $konten->judul }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Platform</label>
                    <select name="platform" class="form-control">
                        <option value="Instagram" {{ $konten->platform=='Instagram'?'selected':'' }}>Instagram</option>
                        <option value="TikTok" {{ $konten->platform=='TikTok'?'selected':'' }}>TikTok</option>
                        <option value="YouTube" {{ $konten->platform=='YouTube'?'selected':'' }}>YouTube</option>
                        <option value="Facebook" {{ $konten->platform=='Facebook'?'selected':'' }}>Facebook</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Akun</label>
                    <input type="text" name="jenis_akun" class="form-control" value="{{ $konten->jenis_akun }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Upload</label>
                    <input type="date" name="tanggal_upload" class="form-control" value="{{ $konten->tanggal_upload }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Belum" {{ $konten->status=='Belum'?'selected':'' }}>Belum</option>
                        <option value="Posted" {{ $konten->status=='Posted'?'selected':'' }}>Posted</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3">{{ $konten->catatan }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('konten.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
@endsection
