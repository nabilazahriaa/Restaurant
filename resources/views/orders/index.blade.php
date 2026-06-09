@extends($layout ?? 'layouts.app')
@section('title', '| Orders')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Daftar Order</h4>
        <small class="text-muted">Kelola semua transaksi order</small>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Order
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="bi bi-bag text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Order</div>
                    <div class="fw-bold fs-5">{{ $orders->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="bi bi-clock text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fw-bold fs-5">{{ $orders->where('status', 'pending')->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Completed</div>
                    <div class="fw-bold fs-5">{{ $orders->where('status', 'completed')->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="bi bi-cash text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="fw-bold fs-6">
                        Rp{{ number_format($orders->where('payment_status', 'paid')->sum('total_price'), 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th>No</th>
                    <th>Kode Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Payment Status</th>
                    <th>Payment Method</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="fw-semibold text-primary">{{ $order->order_code }}</span></td>
                    <td>{{ $order->customer->name }}</td>
                    <td class="fw-semibold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge
                            {{ $order->status == 'pending'   ? 'bg-warning text-dark' : '' }}
                            {{ $order->status == 'completed'      ? 'bg-success'           : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-danger'            : '' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ ucfirst($order->payment_method) }}
                    </td>
                    <td>
                        <a href="{{ route('orders.edit', $order->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('orders.destroy', $order->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus order ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada order!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection