@extends($layout ?? 'layouts.user')

@section('title', '| Pesanan Saya')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">🧾 Pesanan Saya</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary rounded-pill">
        <i class="bi bi-plus-circle"></i> Pesan Sekarang
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        @forelse($orders as $order)
            <div class="border rounded-3 p-3 mb-3 shadow-sm">
                <div class="d-flex justify-content-between flex-wrap align-items-center">
                    <div>
                        <strong class="text-primary">{{ $order->order_code }}</strong>
                        <span class="badge 
                            {{ $order->status == 'pending' ? 'bg-warning text-dark' : '' }}
                            {{ $order->status == 'process' ? 'bg-info text-dark' : '' }}
                            {{ $order->status == 'done' ? 'bg-success' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-danger' : '' }}
                            ms-2">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <div class="text-muted small">Metode Pembayaran</div>
                        <div>
                            @if($order->payment_method == 'cash')
                                💵 Cash
                            @elseif($order->payment_method == 'transfer')
                                🏦 Transfer
                            @else
                                📱 QRIS
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Status Pembayaran</div>
                        <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ $order->payment_status == 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                        </span>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="text-muted small">Total Pesanan</div>
                        <div class="fw-bold fs-5 text-success">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mt-2">
                    <div class="text-muted small mb-2">Detail Menu</div>
                    @foreach($order->orderDetails as $detail)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span>
                                {{ $detail->menu->name }} 
                                <span class="text-muted">x{{ $detail->quantity }}</span>
                            </span>
                            <span class="fw-semibold">
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                @if($order->note)
                    <hr>
                    <div class="text-muted small">
                        <i class="bi bi-chat"></i> Catatan: {{ $order->note }}
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <p>Kamu belum punya pesanan</p>
                <a href="{{ route('orders.create') }}" class="btn btn-success rounded-pill mt-2">
                    🍽️ Mulai Pesan Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection