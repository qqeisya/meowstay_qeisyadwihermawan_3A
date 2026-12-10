@extends('layout.user')

@section('title', 'Ubah Kucing - MeowStay')

@section('content')
  <h1 class="h2">Ubah Data Kucing</h1>
  <p class="text-secondary mb-4">Perbarui data kucing yang dipilih.</p>

  <div class="card-meow p-4" style="max-width: 520px;">
    <form action="{{ route('user.kucing.update', $cat) }}" method="POST">
      @csrf
      @method('PUT')

      @include('user.kucing._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('user.kucing.index') }}" class="btn btn-outline-primary">Batal</a>
      </div>
    </form>
  </div>
@endsection
