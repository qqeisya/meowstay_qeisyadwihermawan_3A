@extends('layout.admin')

@section('title', 'Tambah Kamar')
@section('subtitle', 'Isi data kamar dan unggah fotonya.')

@section('content')
  <div class="card p-4">
    <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      @include('admin.kamar._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-primary">Batal</a>
      </div>
    </form>
  </div>
@endsection
