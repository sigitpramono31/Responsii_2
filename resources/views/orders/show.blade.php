@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-receipt me-2"></i>Detail Pesanan</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h6 class="text-uppercase text-muted ls-1">Nomor Order</h6>
                        <h3 class="fw-bold text-primary">{{ $order->number }}</h3>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">IDR {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end">IDR {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Pembayaran</td>
                                    <td class="text-end fw-bold text-primary fs-5">IDR {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-grid gap-2">
                        <button id="pay-button" class="btn btn-primary btn-lg fw-bold shadow">
                             <i class="fas fa-credit-card me-2"></i> Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Midtrans Snap.js -->
<script src="https://app.{{ config('services.midtrans.is_production') ? '' : 'sandbox.' }}midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        // SnapToken acquired from previous step
        snap.pay('{{ $order->snap_token }}', {
            // Optional
            onSuccess: function(result){
                /* You may add your own implementation here */
                // alert("payment success!"); 
                window.location.href = "{{ url('/') }}";
            },
            onPending: function(result){
                /* You may add your own implementation here */
                alert("wating your payment!"); 
            },
            onError: function(result){
                /* You may add your own implementation here */
                alert("payment failed!"); 
            },
            onClose: function(){
                /* You may add your own implementation here */
                alert('you closed the popup without finishing the payment');
            }
        });
    };
</script>
@endsection
