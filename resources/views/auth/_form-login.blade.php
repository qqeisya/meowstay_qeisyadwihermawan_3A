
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
      <h2 class="h3 text-center">Masuk</h2>
      <p class="text-center">
        Pastikan Anda telah mendaftar sebelum masuk.
      </p>

      <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="login-email" class="form-label">Email</label>
          <input
            type="email"
            id="login-email"
            name="email"
            value="{{ old('email') }}"
            class="form-control"
            placeholder="email@contoh.com"
            required
          >
        </div>

        <div class="mb-3">
          <label for="login-password" class="form-label">Password</label>
          <input
            type="password"
            id="login-password"
            name="password"
            class="form-control"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Masuk
        </button>
      </form>

      <p class="mt-3">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
      </p>
    </div>
  </div>
</div>
