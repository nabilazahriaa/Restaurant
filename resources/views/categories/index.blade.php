@extends($layout ?? 'layouts.app')

@section('title', '| Kategori')

@section('content')

<!-- Header Banner -->
<div class="mb-5 rounded-4 overflow-hidden"
     style="background: linear-gradient(135deg, #1a5c38 0%, #2ecc71 100%); min-height: 160px;">
    <div class="p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-white text-success fw-semibold mb-2 px-3 py-2">
                    🗂️ Restoran App
                </span>
                <h2 class="text-white fw-bold mb-1">Daftar Kategori</h2>
                <p class="text-white opacity-75 mb-0">
                    {{ $categories->count() }} kategori tersedia
                </p>
            </div>
            <a href="{{ route('categories.create') }}"
               class="btn fw-semibold px-4 py-2 rounded-pill shadow"
               style="background:white; color:#1a5c38">
                <i class="bi bi-plus-circle me-2"></i> Tambah Kategori
            </a>
        </div>
    </div>
</div>

<!-- Stats Bar -->
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#e8f5e9">
                <i class="bi bi-grid fs-4" style="color:#1a5c38"></i>
            </div>
            <div>
                <div class="text-muted small">Total Kategori</div>
                <div class="fw-bold fs-5">{{ $categories->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#e8f5e9">
                <i class="bi bi-journal-text fs-4" style="color:#2ecc71"></i>
            </div>
            <div>
                <div class="text-muted small">Total Menu</div>
                <div class="fw-bold fs-5">{{ $totalMenus }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#e8f5e9">
                <i class="bi bi-check-circle fs-4" style="color:#2ecc71"></i>
            </div>
            <div>
                <div class="text-muted small">Kategori Aktif</div>
                <div class="fw-bold fs-5">{{ $activeCategories }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Magazine Grid -->
@if($categories->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
        <h5 class="text-muted">Belum ada kategori</h5>
        <p class="text-muted small">Tambah kategori pertamamu sekarang!</p>
        <a href="{{ route('categories.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Tambah Kategori
        </a>
    </div>
@else
    <div class="row g-4">
        @foreach($categories as $index => $category)

        @if($index === 0)
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100"
                 style="transition: transform 0.2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="row g-0 h-100">
                    <div class="col-md-5 d-flex align-items-center justify-content-center"
                         style="background:linear-gradient(135deg,#1a5c38,#2ecc71);
                                min-height:280px;">
                        <i class="bi bi-grid"
                           style="font-size:100px;color:rgba(255,255,255,0.3)"></i>
                    </div>
                    <div class="col-md-7 d-flex flex-column justify-content-between p-4">
                        <div>
                            <span class="badge rounded-pill mb-2 px-3"
                                  style="background:#e8f5e9;color:#1a5c38;font-size:12px">
                                ⭐ Featured
                            </span>
                            <h4 class="fw-bold mt-2 mb-2">{{ $category->name }}</h4>
                            <p class="text-muted small">
                                {{ $category->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </div>
                        <div>
                            <div class="mb-3">
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#e8f5e9;color:#1a5c38">
                                    <i class="bi bi-journal-text me-1"></i>
                                    {{ $category->menus->count() }} Menu
                                </span>
                            </div>
                            @if($category->menus->count() > 0)
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach($category->menus->take(3) as $menu)
                                        <span class="badge rounded-pill px-2 py-1"
                                              style="background:#f5f5f5;color:#555;font-size:11px">
                                            {{ $menu->name }}
                                        </span>
                                    @endforeach
                                    @if($category->menus->count() > 3)
                                        <span class="badge rounded-pill px-2 py-1"
                                              style="background:#f5f5f5;color:#555;font-size:11px">
                                            +{{ $category->menus->count() - 3 }} lainnya
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <div class="d-flex gap-2">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-sm rounded-pill px-3"
                                   style="background:#fff8e1;color:#f39c12">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm rounded-pill px-3"
                                            style="background:#fce4e4;color:#e74c3c">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @elseif($index === 1)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100"
                 style="transition: transform 0.2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center justify-content-center"
                     style="height:160px;background:linear-gradient(135deg,#256d45,#2ecc71)">
                    <i class="bi bi-grid"
                       style="font-size:60px;color:rgba(255,255,255,0.3)"></i>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $category->name }}</h6>
                        <p class="text-muted small mb-2">
                            {{ Str::limit($category->description, 60) ?? '-' }}
                        </p>
                        <span class="badge rounded-pill px-3"
                              style="background:#e8f5e9;color:#1a5c38;font-size:11px">
                            {{ $category->menus->count() }} Menu
                        </span>
                    </div>
                    @if($category->menus->count() > 0)
                        <div class="d-flex flex-wrap gap-1 my-2">
                            @foreach($category->menus->take(2) as $menu)
                                <span class="badge rounded-pill px-2"
                                      style="background:#f5f5f5;color:#555;font-size:10px">
                                    {{ $menu->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                    <div class="d-flex gap-1 mt-2">
                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="btn btn-sm rounded-circle"
                           style="background:#fff8e1;color:#f39c12;
                                  width:32px;height:32px;line-height:20px;text-align:center">
                            <i class="bi bi-pencil" style="font-size:12px"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm rounded-circle"
                                    style="background:#fce4e4;color:#e74c3c;
                                           width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-trash" style="font-size:12px"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @else
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden"
                 style="transition: transform 0.2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                @if($index % 2 == 0)
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:140px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                        <i class="bi bi-grid" style="font-size:50px;color:#a5d6a7"></i>
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:140px;background:linear-gradient(135deg,#e3f2fd,#bbdefb)">
                        <i class="bi bi-grid" style="font-size:50px;color:#90caf9"></i>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">{{ $category->name }}</h6>
                        <span class="badge rounded-pill px-2"
                              style="background:#e8f5e9;color:#1a5c38;font-size:11px">
                            {{ $category->menus->count() }} Menu
                        </span>
                    </div>
                    <p class="text-muted small mb-2">
                        {{ Str::limit($category->description, 50) ?? '-' }}
                    </p>
                    @if($category->menus->count() > 0)
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach($category->menus->take(2) as $menu)
                                <span class="badge rounded-pill px-2"
                                      style="background:#f5f5f5;color:#555;font-size:10px">
                                    {{ $menu->name }}
                                </span>
                            @endforeach
                            @if($category->menus->count() > 2)
                                <span class="badge rounded-pill px-2"
                                      style="background:#f5f5f5;color:#555;font-size:10px">
                                    +{{ $category->menus->count() - 2 }} lainnya
                                </span>
                            @endif
                        </div>
                    @endif
                    <div class="d-flex gap-1">
                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="btn btn-sm rounded-circle"
                           style="background:#fff8e1;color:#f39c12;
                                  width:32px;height:32px;line-height:20px;text-align:center">
                            <i class="bi bi-pencil" style="font-size:12px"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm rounded-circle"
                                    style="background:#fce4e4;color:#e74c3c;
                                           width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-trash" style="font-size:12px"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @endforeach
    </div>
@endif

@endsection