@extends($layout ?? 'layouts.app')

@section('title', '| Edit Menu')

@section('content')

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Edit Menu</h4>
        <small class="text-muted">Ubah informasi menu yang sudah ada</small>
    </div>
    <a href="{{ route('menus.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <!-- Form -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ $menu->name }}"
                               placeholder="contoh: Nasi Goreng Spesial">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Deskripsi singkat menu...">{{ $menu->description }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ $menu->price }}"
                                   placeholder="0">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="available"   {{ $menu->status == 'available'   ? 'selected' : '' }}>Tersedia</option>
                            <option value="unavailable" {{ $menu->status == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ganti Gambar</label>
                        <input type="file" name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/*"
                               onchange="previewImage(this)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Menu
                        </button>
                        <a href="{{ route('menus.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Preview Gambar -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 text-center">
                <p class="fw-semibold mb-3">Gambar Sekarang</p>
                <div id="preview-container"
                     class="bg-light rounded d-flex align-items-center
                            justify-content-center" style="height: 200px">
                    @if($menu->image)
                        <img id="preview-image"
                             src="{{ asset('storage/'.$menu->image) }}"
                             alt="Preview"
                             class="img-fluid rounded"
                             style="max-height: 200px">
                    @else
                        <div id="preview-placeholder">
                            <i class="bi bi-image text-muted fs-1 d-block"></i>
                            <small class="text-muted">Belum ada gambar</small>
                        </div>
                        <img id="preview-image" src="" alt="Preview"
                             class="img-fluid rounded d-none"
                             style="max-height: 200px">
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Menu -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body p-4">
                <p class="fw-semibold mb-2">
                    <i class="bi bi-info-circle text-primary"></i> Info Menu
                </p>
                <ul class="text-muted small mb-0">
                    <li>Dibuat: {{ $menu->created_at->format('d M Y') }}</li>
                    <li>Diupdate: {{ $menu->updated_at->format('d M Y') }}</li>
                    <li>Kategori: {{ $menu->category->name }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const image       = document.getElementById('preview-image');
    const placeholder = document.getElementById('preview-placeholder');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            image.src = e.target.result;
            image.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection