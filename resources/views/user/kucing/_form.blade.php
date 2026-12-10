<div class="mb-3">
  <label for="name" class="form-label">Nama</label>
  <input type="text" id="name" name="name" value="{{ old('name', $cat->name) }}"
    class="form-control @error('name') is-invalid @enderror" placeholder="Nama kucing">
  @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>

<div class="mb-3">
  <label for="breed" class="form-label">Ras</label>
  <input type="text" id="breed" name="breed" value="{{ old('breed', $cat->breed) }}"
    class="form-control @error('breed') is-invalid @enderror" placeholder="Ras">
  @error('breed')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>

<div class="mb-3">
  <label for="age" class="form-label">Umur (tahun)</label>
  <input type="number" id="age" name="age" min="0" value="{{ old('age', $cat->age) }}"
    class="form-control @error('age') is-invalid @enderror" placeholder="Tahun">
  @error('age')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>

<div class="mb-3">
  <label for="notes" class="form-label">Catatan</label>
  <textarea id="notes" name="notes" rows="3"
    class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $cat->notes) }}</textarea>
  @error('notes')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
