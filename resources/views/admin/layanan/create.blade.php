@extends('layout.admin')

@section('title', 'Tambah Layanan')
@section('subtitle', 'Tambahkan layanan tambahan baru.')

@section('content')
  <div class="card p-4">
    <form action="{{ route('admin.layanan.store') }}" method="POST">
      @csrf

      @include('admin.layanan._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-primary">Batal</a>
      </div>
    </form>
  </div>
@endsection
