@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2 text-primary"></i>Keranjang Belanja</h2>
        </div>
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th>Harga</th>
                                        <th style="width: 150px;">Jumlah</th>
                                        <th>Subtotal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0 @endphp
                                    @foreach(session('cart') as $id => $details)
                                        @php $total += $details['price'] * $details['quantity'] @endphp
                                        <tr data-id="{{ $id }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    @if(isset($details['image']))
                                                        <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                    @endif
                                                    <span class="fw-semibold">{{ $details['name'] }}</span>
                                                </div>
                                            </td>
                                            <td>IDR {{ number_format($details['price'], 0, ',', '.') }}</td>
                                            <td>
                                                <input type="number" value="{{ $details['quantity'] }}" class="form-control form-control-sm update-cart" min="1">
                                            </td>
                                            <td class="fw-bold text-primary">
                                                IDR {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-outline-danger btn-sm remove-from-cart" title="Hapus Item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i>Kembali Belanja
                </a>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">Ringkasan Pesanan</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span class="fw-semibold">IDR {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span>Pajak (0%)</span>
                            <span class="fw-semibold text-muted">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">Total</span>
                            <span class="h5 fw-bold text-success">IDR {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn text-white w-100 py-3 fw-bold shadow-sm"
                                    style="background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); border: none; border-radius: 12px; font-size: 1.1rem;">
                                Proses Checkout <i class="fas fa-chevron-right ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-white rounded shadow-sm border text-muted small">
                    <i class="fas fa-info-circle me-1"></i> Pesanan Anda akan segera diproses setelah checkout.
                </div>
            </div>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-md-6 text-center py-5 bg-white rounded shadow-sm">
                <div class="mb-4">
                    <i class="fas fa-shopping-basket fa-5x text-muted opacity-25"></i>
                </div>
                <h4 class="fw-bold">Keranjang Anda Kosong</h4>
                <p class="text-muted mb-4">Sepertinya Anda belum menambahkan menu lezat apapun ke dalam daftar belanja.</p>
                <a href="{{ url('/') }}" class="btn btn-primary px-5 btn-lg shadow-sm">Mulai Belanja Sekarang</a>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Update Jumlah (Quantity) Otomatis
    $(".update-cart").change(function (e) {
        e.preventDefault();
        var ele = $(this);
        $.ajax({
            url: '{{ route("update_cart") }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele.parents("tr").attr("data-id"), 
                quantity: ele.val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });

    // Hapus Produk dari Keranjang
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();
        var ele = $(this);
        
        Swal.fire({
            title: 'Hapus Item?',
            text: "Menu ini akan dihapus dari keranjang belanja Anda.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("remove_from_cart") }}',
                    method: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}', 
                        id: ele.parents("tr").attr("data-id")
                    },
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });
    });
</script>
@endsection
