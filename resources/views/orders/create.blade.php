@extends($layout ?? 'layouts.app')
@section('title', '| Tambah Order')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Tambah Order</h4>
        <small class="text-muted">Buat order baru</small>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <!-- User -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama User <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="user_name"
                            class="form-control @error('user_name') is-invalid @enderror"
                            value="{{ old('user_name') }}"
                            placeholder="Ketik nama user...">
                        @error('user_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Metode Pembayaran <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input type="radio" name="payment_method"
                                    value="cash" id="cash"
                                    class="form-check-input"
                                    {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }}>
                                <label class="form-check-label" for="cash">
                                    <i class="bi bi-cash me-1 text-success"></i> Cash / Tunai
                                </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="payment_method"
                                    value="transfer" id="transfer"
                                    class="form-check-input"
                                    {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                                <label class="form-check-label" for="transfer">
                                    <i class="bi bi-bank me-1 text-primary"></i> Transfer Bank
                                </label>
                            </div>
                        </div>
                        @error('payment_method')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="note" rows="2"
                                  class="form-control"
                                  placeholder="Catatan tambahan...">{{ old('note') }}</textarea>
                    </div>

                    <!-- Pilih Menu -->
                    <h6 class="fw-bold mb-3">
                        Pilih Menu <span class="text-danger">*</span>
                    </h6>

                    <div class="card border mb-4">
                        <div class="card-body p-0">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="table-light">
                                        <th>Pilih</th>
                                        <th>Nama Menu</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th style="width:90px">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($menus as $menu)
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                   name="menu_id[]"
                                                   value="{{ $menu->id }}"
                                                   class="form-check-input"
                                                   style="width:18px;height:18px">
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $menu->name }}</div>
                                            <small class="text-muted">
                                                {{ Str::limit($menu->description, 40) }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3"
                                                  style="background:#e8f5e9;color:#1a5c38;font-size:11px">
                                                {{ optional($menu->category)->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold" style="color:#1a5c38">
                                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <input type="number"
                                                   name="qty[]"
                                                   value="1" min="1"
                                                   class="form-control form-control-sm">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Order
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <p class="fw-semibold mb-3">
                    <i class="bi bi-info-circle text-success"></i> Cara Order
                </p>
                <ol class="text-muted small ps-3">
                    <li class="mb-2">Pilih user dari dropdown</li>
                    <li class="mb-2">Isi catatan jika perlu</li>
                    <li class="mb-2">Centang menu yang ingin dipesan</li>
                    <li class="mb-2">Isi qty untuk setiap menu</li>
                    <li>Klik <strong>Simpan Order</strong></li>
                </ol>
            </div>
        </div>

        <!-- Info Menu -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body p-4">
                <p class="fw-semibold mb-3">
                    <i class="bi bi-journal-text text-success"></i> Info Menu
                </p>
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span>Total Menu Tersedia</span>
                    <span class="fw-bold text-dark">{{ $menus->count() }}</span>
                </div>
            </div>
        </div>

        <!-- informasi pembayaran-->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header bg-white fw-bold border-0 pt-4">
                <i class="bi bi-credit-card text-warning"></i> Informasi pembayaran
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-item-start gap-3">
                    <div class="bg-warning bg-opacity-10 p-2 rounded">
                        <i class="bi bi-info-circle text-warning"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0">
                            <i class="bi bi-cash me-1"></i><strong>Cash / Tunai</strong><br>
                            Bayar langsung saat pesanan tiba.
                        </p>
                        <hr>
                        <p class="small text-muted mb-0">
                            <i class="bi bi-bank me-1"></i><strong>Transfer bank</strong><br>
                            Nomor rekening & whatsapp admin akan tertera setelah pesanan dibuat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection