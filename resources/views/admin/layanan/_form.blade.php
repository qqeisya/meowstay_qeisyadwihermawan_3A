<div class="row g-3 mb-4">
  <div class="col-md-6">
    <label for="name" class="form-label">Nama layanan</label>
    <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" placeholder="Grooming"
      class="form-control @error('name') is-invalid @enderror">
    @error('name')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="price" class="form-label">Harga</label>
    <input type="number" id="price" name="price" min="0" placeholder="40000" value="{{ old('price', $service->price) }}"
      class="form-control @error('price') is-invalid @enderror">
    @error('price')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>
