{{-- Satu halaman profil untuk dua POV: admin memakai layout admin, pengunjung memakai layout user --}}
@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Perbarui data akun Anda.')

@section('content')
  @unless (Auth::user()->isAdmin())
    <h1 class="h2">Profil Saya</h1>
    <p class="text-secondary mb-4">Perbarui data akun Anda.</p>
  @endunless

  <div class="card card-meow p-4" style="max-width: 760px;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')

      <!-- Foto profil -->
<div class="mb-4">
    <label class="form-label d-block fw-semibold">Foto profil</label>

    <div class="d-flex align-items-center gap-3 flex-wrap">

        <!-- Pratinjau foto -->
        <div class="flex-shrink-0">
            <img
                id="pratinjau-foto"
                src="{{ $user->photo_url }}"
                alt="Foto profil"
                class="rounded-circle border"
                style="
                    width: 120px;
                    height: 120px;
                    object-fit: cover;
                    display: block;
                "
            >
        </div>

        <!-- Tombol upload -->
        <div class="flex-grow-1" style="min-width: 0;">
            <input
                type="file"
                id="photo"
                name="photo"
                accept="image/png,image/jpeg"
                class="form-control w-100 @error('photo') is-invalid @enderror"
            >

            <div class="form-text">
                JPG atau PNG, maksimal 2 MB.
            </div>

            @error('photo')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        </div>
    </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="name" class="form-label">Nama</label>
          <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
            class="form-control @error('name') is-invalid @enderror">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
            class="form-control @error('email') is-invalid @enderror">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="phone" class="form-label">No. telepon</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
            class="form-control @error('phone') is-invalid @enderror">
          @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="password" class="form-label">Password baru</label>
          <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak diubah"
            class="form-control @error('password') is-invalid @enderror">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label for="address" class="form-label">Alamat</label>
          <textarea id="address" name="address" rows="3"
            class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
          @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>
@endsection

@push('scripts')
  <script>
    // Pratinjau foto sebelum disimpan
    document.getElementById('photo').addEventListener('change', function () {
      if (this.files && this.files[0]) {
        document.getElementById('pratinjau-foto').src = URL.createObjectURL(this.files[0]);
      }
    });
  </script>
@endpush
