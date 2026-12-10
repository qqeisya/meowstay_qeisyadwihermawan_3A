@extends('layout.admin')

@section('title', 'Ubah Layanan')
@section('subtitle', 'Perbarui layanan yang dipilih.')

@section('content')
  <div class="card p-4">
    <form action="{{ route('admin.layanan.update', $service) }}" method="POST">
      @csrf
      @method('PUT')

      @include('admin.layanan._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-primary">Batal</a>
      </div>
    </form>
  </div>
@endsection
