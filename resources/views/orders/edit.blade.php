@extends($layout ?? 'layouts.app')
@section('title', '| Edit Order')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Edit Order</h4>
        <small class="text-muted">Update status order</small>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold border-0 pt-4">
                <i class="bi bi-info-circle text-primary"></i> Info Order
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted">Kode Order</small>
                        <div class="fw-semibold text-primary">{{ $order->order_code }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Customer</small>
                        <div class="fw-semibold">{{ $order->customer->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Total</small>
                        <div class="fw-semibold text-success">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold border-0 pt-4">
                <i class="bi bi-list-ul text-primary"></i> Detail Menu
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr class="table-light">
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $detail->menu->name }}</td>
                            <td>Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td class="fw-semibold text-success">
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold border-0 pt-4">
                <i class="bi bi-pencil-square text-primary"></i> Update Status
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Order</label>
                        <select name="status" class="form-select">
                            <option value="pending"   {{ $order->status == 'pending'   ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pembayaran</label>
                        <select name="payment_status" class="form-select">
                            <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid"   {{ $order->payment_status == 'paid'   ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="note" rows="2" class="form-control">{{ $order->note }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection