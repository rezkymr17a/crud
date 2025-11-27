@extends('konten.layouts')

@section('content')
<div class="container mt-5">
    <div class="card border-0 shadow-sm rounded">
        <div class="card-body">

            <h3 class="text-center mb-3">Tambah Rencana Konten</h3>

            <form action="{{ route('konten.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Konten</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Platform</label>
                    <select name="platform" class="form-control">
                        <option value="Instagram">Instagram</option>
                        <option value="TikTok">TikTok</option>
                        <option value="YouTube">YouTube</option>
                        <option value="Facebook">Facebook</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Akun</label>
                    <input type="text" name="jenis_akun" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Upload</label>
                    <input type="date" name="tanggal_upload" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Belum">Belum</option>
                        <option value="Posted">Posted</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Tuliskan catatan"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('konten.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
@endsection
