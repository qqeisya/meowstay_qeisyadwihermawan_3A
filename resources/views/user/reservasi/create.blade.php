@extends('layout.user')

@section('title', 'Buat Reservasi - MeowStay')

@section('content')
  <h1 class="h2">Buat Reservasi</h1>
  <p class="text-secondary mb-4">Isi data penitipan, total biaya dihitung otomatis.</p>

  <div class="row g-3">
    <!-- FORM -->
    <div class="col-lg-8">
      <div class="card-meow p-4">
        <form id="form-reservasi" action="{{ route('user.reservasi.store') }}" method="POST">
          @csrf

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $pesan)
                  <li>{{ $pesan }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="row g-3">
            <div class="col-md-6">
              <label for="cat_id" class="form-label">Kucing</label>
              <select id="cat_id" name="cat_id" class="form-select @error('cat_id') is-invalid @enderror">
                <option value="">-- Pilih kucing --</option>
                @foreach ($cats as $cat)
                  <option value="{{ $cat->id }}" @selected(old('cat_id') == $cat->id)>
                    {{ $cat->name }} ({{ $cat->breed }}, {{ $cat->age }} th)
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label for="room_id" class="form-label">Kamar</label>
              <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror">
                <option value="">-- Pilih kamar --</option>
                @foreach ($rooms as $room)
                  <option value="{{ $room->id }}" data-name="{{ $room->name }}" data-price="{{ $room->price_per_day }}"
                    @selected(old('room_id', $roomDipilih) == $room->id) @disabled($room->stock < 1)>
                    {{ $room->category }} - Rp {{ number_format($room->price_per_day, 0, ',', '.') }} / hari
                    @if ($room->stock < 1) (penuh) @endif
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label for="check_in" class="form-label">Tanggal masuk</label>
              <input type="date" id="check_in" name="check_in" min="{{ date('Y-m-d') }}" value="{{ old('check_in') }}"
                class="form-control @error('check_in') is-invalid @enderror">
            </div>

            <div class="col-md-6">
              <label for="check_out" class="form-label">Tanggal keluar</label>
              <input type="date" id="check_out" name="check_out" min="{{ date('Y-m-d') }}" value="{{ old('check_out') }}"
                class="form-control @error('check_out') is-invalid @enderror">
            </div>

            <div class="col-12">
              <label class="form-label d-block">Layanan tambahan</label>
              @foreach ($services as $service)
                <div class="form-check form-check-inline">
                  <input class="form-check-input layanan" type="checkbox" name="services[]" id="layanan-{{ $service->id }}"
                    value="{{ $service->id }}" data-name="{{ $service->name }}" data-price="{{ $service->price }}"
                    @checked(in_array($service->id, old('services', [])))>
                  <label class="form-check-label" for="layanan-{{ $service->id }}">
                    {{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})
                  </label>
                </div>
              @endforeach
            </div>

            <div class="col-12">
              <label for="notes" class="form-label">Catatan khusus</label>
              <textarea id="notes" name="notes" rows="3"
                class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- RINGKASAN -->
    <div class="col-lg-4">
      <div class="card-meow p-4">
        <h2 class="h5" style="font-family: inherit;">Ringkasan</h2>

        <div class="d-flex justify-content-between mb-1">
          <span>Lama titip</span><strong id="ringkas-lama">0 hari</strong>
        </div>
        <div class="d-flex justify-content-between mb-1">
          <span id="ringkas-kamar-nama">Kamar</span><strong id="ringkas-kamar">Rp 0</strong>
        </div>
        <div id="ringkas-layanan"></div>

        <hr>
        <div class="d-flex justify-content-between mb-3">
          <strong class="fs-5">Total</strong>
          <strong class="fs-5" style="color: var(--violet-sedang);" id="ringkas-total">Rp 0</strong>
        </div>

        {{-- Tombol ada di luar form, jadi dihubungkan dengan atribut form="..." --}}
        <button type="submit" form="form-reservasi" class="btn btn-primary w-100">Konfirmasi Reservasi</button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // Menghitung total biaya di browser. Server tetap menghitung ulang saat menyimpan.
    const pilihKamar = document.getElementById('room_id');
    const tglMasuk = document.getElementById('check_in');
    const tglKeluar = document.getElementById('check_out');
    const daftarLayanan = document.querySelectorAll('.layanan');

    function rupiah(angka) {
      return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
      // Harga kamar per hari
      const opsi = pilihKamar.options[pilihKamar.selectedIndex];
      const hargaKamar = Number(opsi.dataset.price || 0);
      const namaKamar = opsi.dataset.name || 'Kamar';

      // Lama titip (minimal 1 hari jika kedua tanggal sudah diisi)
      let lama = 0;
      if (tglMasuk.value && tglKeluar.value) {
        const selisih = (new Date(tglKeluar.value) - new Date(tglMasuk.value)) / 86400000;
        lama = Math.max(1, Math.round(selisih));
      }

      // Layanan yang dicentang
      let totalLayanan = 0;
      let htmlLayanan = '';
      daftarLayanan.forEach(function (cek) {
        if (cek.checked) {
          const harga = Number(cek.dataset.price);
          totalLayanan += harga;
          htmlLayanan += '<div class="d-flex justify-content-between mb-1"><span>' + cek.dataset.name +
            '</span><strong>' + rupiah(harga) + '</strong></div>';
        }
      });

      const biayaKamar = lama * hargaKamar;

      document.getElementById('ringkas-lama').textContent = lama + ' hari';
      document.getElementById('ringkas-kamar-nama').textContent = namaKamar;
      document.getElementById('ringkas-kamar').textContent = rupiah(biayaKamar);
      document.getElementById('ringkas-layanan').innerHTML = htmlLayanan;
      document.getElementById('ringkas-total').textContent = rupiah(biayaKamar + totalLayanan);
    }

    // Hitung ulang setiap ada perubahan
    pilihKamar.addEventListener('change', hitungTotal);
    tglMasuk.addEventListener('change', hitungTotal);
    tglKeluar.addEventListener('change', hitungTotal);
    daftarLayanan.forEach(function (cek) {
      cek.addEventListener('change', hitungTotal);
    });

    hitungTotal();   // hitung saat halaman dibuka
  </script>
@endpush
