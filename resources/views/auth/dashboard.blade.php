@extends($layout ?? 'layouts.app')

@section('title', '| Dashboard')

@section('content')

<!-- Header Banner seperti di Menu -->
<div class="mb-5 rounded-4 overflow-hidden"
     style="background: linear-gradient(135deg, #1a5c38 0%, #2ecc71 100%); min-height: 160px;">
    <div class="p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-white text-success fw-semibold mb-2 px-3 py-2">
                    📊 BilaBite App
                </span>
                <h2 class="text-white fw-bold mb-1">Dashboard</h2>
                <p class="text-white opacity-75 mb-0">
                    Selamat datang, {{ auth()->user()->name }}!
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

{{-- DASHBOARD ADMIN --}}
@if(auth()->user()->role === 'admin')

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-journal-text text-success fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Menu</div>
                        <div class="fw-bold fs-4">{{ $totalMenu }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-people text-primary fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total User</div>
                        <div class="fw-bold fs-4">{{ $totalUser }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-bag text-warning fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Order</div>
                        <div class="fw-bold fs-4">{{ $totalOrder }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-cash text-danger fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Pendapatan</div>
                        <div class="fw-bold fs-4">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white fw-semibold border-0 pt-4">
            📈 Order 7 Hari Terakhir
        </div>
        <div class="card-body">
            @if($dailyOrders->count())
                <ul class="list-group">
                    @foreach($dailyOrders as $daily)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ \Carbon\Carbon::parse($daily->date)->format('d M Y') }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $daily->total }} order</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Belum ada data order.</p>
            @endif
        </div>
    </div>

{{-- DASHBOARD PEMBELI --}}
@else

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-receipt text-primary fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Pesanan</div>
                        <div class="fw-bold fs-4">{{ $totalOrders }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-hourglass-split text-warning fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Menunggu Proses</div>
                        <div class="fw-bold fs-4">{{ $pendingOrders }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-cash-stack text-success fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Belanja</div>
                        <div class="fw-bold fs-4">Rp{{ number_format($totalSpent, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white fw-semibold border-0 pt-4">
            🧾 Pesanan Terbaru Kamu
        </div>
        <div class="card-body">
            @forelse($orders->take(5) as $order)
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div>
                        <span class="fw-semibold text-primary">{{ $order->order_code }}</span>
                        <span class="badge 
                            {{ $order->status == 'pending' ? 'bg-warning text-dark' : '' }}
                            {{ $order->status == 'process' ? 'bg-info text-dark' : '' }}
                            {{ $order->status == 'done' ? 'bg-success' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-danger' : '' }}
                            ms-2">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                        <small class="text-muted">{{ $order->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-3">Belum ada pesanan. <a href="{{ route('orders.create') }}">Pesan sekarang!</a></p>
            @endforelse
        </div>
    </div>

@endif

@endsection