
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $pesan)
        <li>{{ $pesan }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row g-3 justify-content-center">
  <div class="col-12 col-md-6">
    <div class="card-meow p-4 h-100">
      <h2 class="h3 text-center">Daftar</h2>
      <p class="text-center">
        Buat akun baru untuk mengakses layanan kami.
      </p>

      <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="reg-name" class="form-label">Nama lengkap</label>
          <input
            type="text"
            id="reg-name"
            name="name"
            value="{{ old('name') }}"
            class="form-control"
            placeholder="Nama Anda"
            required
          >
        </div>

        <div class="mb-3">
          <label for="reg-email" class="form-label">Email</label>
          <input
            type="email"
            id="reg-email"
            name="email"
            value="{{ old('email') }}"
            class="form-control"
            placeholder="email@contoh.com"
            required
          >
        </div>

        <div class="mb-3">
          <label for="reg-password" class="form-label">Password</label>
          <input
            type="password"
            id="reg-password"
            name="password"
            class="form-control"
            placeholder="Minimal 8 karakter"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Buat Akun
        </button>
      </form>

      <p class="mt-3">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
      </p>
    </div>
  </div>
</div>
