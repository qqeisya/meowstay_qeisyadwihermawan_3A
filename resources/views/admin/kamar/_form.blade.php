<div class="row g-3 mb-4">
  <div class="col-md-6">
    <label for="name" class="form-label">Nama kamar</label>
    <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" placeholder="Kamar Deluxe"
      class="form-control @error('name') is-invalid @enderror">
    @error('name')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="category" class="form-label">Kategori</label>
    <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
      <option value="">-- Pilih kategori --</option>
      @foreach (['Regular', 'Deluxe', 'VIP', 'Suite'] as $kategori)
        <option value="{{ $kategori }}" @selected(old('category', $room->category) == $kategori)>{{ $kategori }}</option>
      @endforeach
    </select>
    @error('category')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="price_per_day" class="form-label">Harga per hari</label>
    <input type="number" id="price_per_day" name="price_per_day" min="0" placeholder="90000"
      value="{{ old('price_per_day', $room->price_per_day) }}"
      class="form-control @error('price_per_day') is-invalid @enderror">
    @error('price_per_day')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="stock" class="form-label">Stok kandang</label>
    <input type="number" id="stock" name="stock" min="0" placeholder="4" value="{{ old('stock', $room->stock) }}"
      class="form-control @error('stock') is-invalid @enderror">
    @error('stock')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-12">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="3"
      class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description) }}</textarea>
    @error('description')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-12">
    <label for="image" class="form-label">Foto kamar (JPG/PNG maks 2 MB)</label>
    <div class="d-flex align-items-center gap-3">
      <img id="pratinjau-foto" src="{{ $room->image_url }}" alt="Pratinjau" class="foto-pratinjau">
      <div class="flex-grow-1">
        <input type="file" id="image" name="image" accept="image/png,image/jpeg"
          class="form-control @error('image') is-invalid @enderror">
        @error('image')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    // Pratinjau foto sebelum disimpan
    document.getElementById('image').addEventListener('change', function () {
      if (this.files && this.files[0]) {
        document.getElementById('pratinjau-foto').src = URL.createObjectURL(this.files[0]);
      }
    });
  </script>
@endpush
