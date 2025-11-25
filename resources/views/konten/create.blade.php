@extends('konten.layouts')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">

            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">

                    <h3 class="text-center mb-4">Tambah Konten Baru</h3>

                    {{-- Menampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('konten.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Judul Konten</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Platform</label>
                            <select name="platform" class="form-control" required>
                                <option value="">-- Pilih Platform --</option>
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
                            <select name="status" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Rencana">Rencana</option>
                                <option value="Editing">Editing</option>
                                <option value="Posted">Posted</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('konten.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
