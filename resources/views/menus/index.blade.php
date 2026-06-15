@extends($layout ?? 'layouts.app')
@section('title', '| Menu')
@section('content')

<!-- Header Banner -->
<div class="mb-5 rounded-4 overflow-hidden"
     style="background: linear-gradient(135deg, #1a5c38 0%, #2ecc71 100%); min-height: 160px;">
    <div class="p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-white text-success fw-semibold mb-2 px-3 py-2">
                    🍽️ BilaBite App
                </span>
                <h2 class="text-white fw-bold mb-1">Daftar Menu</h2>
                <p class="text-white opacity-75 mb-0">
                    {{ $menus->count() }} menu tersedia hari ini
                </p>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('menus.create') }}"
                class="btn fw-semibold px-4 py-2 rounded-pill shadow"
                style="background:white; color:#1a5c38">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Menu
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Stats Bar -->
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#e8f5e9">
                <i class="bi bi-journal-text fs-4" style="color:#1a5c38"></i>
            </div>
            <div>
                <div class="text-muted small">Total Menu</div>
                <div class="fw-bold fs-5">{{ $menus->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#e8f5e9">
                <i class="bi bi-check-circle fs-4" style="color:#2ecc71"></i>
            </div>
            <div>
                <div class="text-muted small">Tersedia</div>
                <div class="fw-bold fs-5">{{ $menus->where('status', 'available')->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 bg-white rounded-3 p-3 shadow-sm">
            <div class="rounded-3 p-2" style="background:#fce4e4">
                <i class="bi bi-x-circle fs-4" style="color:#e74c3c"></i>
            </div>
            <div>
                <div class="text-muted small">Tidak Tersedia</div>
                <div class="fw-bold fs-5">{{ $menus->where('status', 'unavailable')->count() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Magazine Grid -->
@if($menus->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
        <h5 class="text-muted">Belum ada menu</h5>
        @if(auth()->user()->role === 'admin')
            <p class="text-muted small">Tambah menu pertamamu sekarang!</p>
            <a href="{{ route('menus.create') }}" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-plus-circle me-2"></i> Tambah Menu
            </a>
        @endif
    </div>
@else
    <div class="row g-4">
        @foreach($menus as $index => $menu)

        @if($index === 0)
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100"
                 style="transition: transform 0.2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="row g-0 h-100">
                    <div class="col-md-6">
                        @if($menu->image)
                            <img src="{{ asset('storage/'.$menu->image) }}"
                                 class="img-fluid h-100 w-100"
                                 style="object-fit:cover;min-height:280px">
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center"
                                 style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                                        min-height:280px">
                                <i class="bi bi-egg-fried"
                                   style="font-size:80px;color:#a5d6a7"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 d-flex flex-column justify-content-between p-4">
                        <div>
                            <span class="badge rounded-pill mb-2 px-3"
                                  style="background:#e8f5e9;color:#1a5c38;font-size:12px">
                                ⭐ Featured
                            </span>
                            <span class="badge rounded-pill mb-2 px-3 ms-1"
                                  style="background:#f0f0f0;color:#555;font-size:12px">
                                {{ optional($menu->category)->name ?? 'Tanpa Kategori' }}
                            </span>
                            <h4 class="fw-bold mt-2 mb-2">{{ $menu->name }}</h4>
                            <p class="text-muted small">
                                {{ $menu->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 mb-3" style="color:#1a5c38">
                                Rp{{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                @if($menu->status == 'available')
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background:#e8f5e9;color:#1a5c38">
                                        <i class="bi bi-check-circle me-1"></i> Tersedia
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background:#fce4e4;color:#e74c3c">
                                        <i class="bi bi-x-circle me-1"></i> Habis
                                    </span>
                                @endif
                                <div class="d-flex gap-2">
                                    <a href="{{ route('orders.create') }}"
                                       class="btn btn-sm rounded-circle"
                                       style="background:#e8f5e9;color:#1a5c38;
                                              width:36px;height:36px;line-height:22px;
                                              text-align:center">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                    @if(auth()->user()->role == 'admin')
                                    <a href="{{ route('menus.edit', $menu->id) }}"
                                       class="btn btn-sm rounded-circle"
                                       style="background:#fff8e1;color:#f39c12;
                                              width:36px;height:36px;line-height:22px;
                                              text-align:center">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('menus.destroy', $menu->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm rounded-circle"
                                                style="background:#fce4e4;color:#e74c3c;
                                                       width:36px;height:36px;line-height:22px;
                                                       text-align:center">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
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
                @if($menu->image)
                    <img src="{{ asset('storage/'.$menu->image) }}"
                         class="card-img-top"
                         style="height:200px;object-fit:cover">
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:200px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                        <i class="bi bi-cup-hot"
                           style="font-size:50px;color:#a5d6a7"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge rounded-pill px-3 mb-2"
                              style="background:#f0f0f0;color:#555;font-size:11px">
                            {{ optional($menu->category)->name ?? 'Tanpa Kategori' }}
                        </span>
                        <h6 class="fw-bold">{{ $menu->name }}</h6>
                        <p class="text-muted small">
                            {{ Str::limit($menu->description, 60) ?? '-' }}
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <span class="fw-bold" style="color:#1a5c38">
                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </span>
                        <div class="d-flex gap-1">
                            <a href="{{ route('orders.create') }}"
                               class="btn btn-sm rounded-circle"
                               style="background:#e8f5e9;color:#1a5c38;
                                      width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-cart-plus" style="font-size:12px"></i>
                            </a>
                            @if(auth()->user()->role == 'admin')
                            <a href="{{ route('menus.edit', $menu->id) }}"
                               class="btn btn-sm rounded-circle"
                               style="background:#fff8e1;color:#f39c12;
                                      width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-pencil" style="font-size:12px"></i>
                            </a>
                            <form action="{{ route('menus.destroy', $menu->id) }}"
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
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @else
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100"
                 style="transition: transform 0.2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                @if($menu->image)
                    <img src="{{ asset('storage/'.$menu->image) }}"
                         class="card-img-top"
                         style="height:200px;object-fit:cover">
                @else
                    @if($index % 2 == 0)
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:200px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                            <i class="bi bi-egg-fried"
                               style="font-size:50px;color:#a5d6a7"></i>
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:200px;background:linear-gradient(135deg,#e3f2fd,#bbdefb)">
                            <i class="bi bi-cup-hot"
                               style="font-size:50px;color:#90caf9"></i>
                        </div>
                    @endif
                @endif
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge rounded-pill px-3"
                                  style="background:#f0f0f0;color:#555;font-size:11px">
                                {{ optional($menu->category)->name ?? 'Tanpa Kategori' }}
                            </span>
                            @if($menu->status == 'available')
                                <span class="badge rounded-pill px-2"
                                      style="background:#e8f5e9;color:#1a5c38;font-size:11px">
                                    ✓ Ada
                                </span>
                            @else
                                <span class="badge rounded-pill px-2"
                                      style="background:#fce4e4;color:#e74c3c;font-size:11px">
                                    ✗ Habis
                                </span>
                            @endif
                        </div>
                        <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                        <p class="text-muted small mb-2">
                            {{ Str::limit($menu->description, 50) ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <div class="fw-bold mb-3" style="color:#1a5c38">
                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('orders.create') }}"
                               class="btn btn-sm rounded-circle"
                               style="background:#e8f5e9;color:#1a5c38;
                                      width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-cart-plus" style="font-size:12px"></i>
                            </a>
                            @if(auth()->user()->role == 'admin')
                            <a href="{{ route('menus.edit', $menu->id) }}"
                               class="btn btn-sm rounded-circle"
                               style="background:#fff8e1;color:#f39c12;
                                      width:32px;height:32px;line-height:20px;text-align:center">
                                <i class="bi bi-pencil" style="font-size:12px"></i>
                            </a>
                            <form action="{{ route('menus.destroy', $menu->id) }}"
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
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @endforeach
    </div>
@endif

@endsection