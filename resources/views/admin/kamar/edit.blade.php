@extends('layout.admin')

@section('title', 'Ubah Kamar')
@section('subtitle', 'Perbarui data kamar yang dipilih.')

@section('content')
  <div class="card p-4">
    <form action="{{ route('admin.kamar.update', $room) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('admin.kamar._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-primary">Batal</a>
      </div>
    </form>
  </div>
@endsection
