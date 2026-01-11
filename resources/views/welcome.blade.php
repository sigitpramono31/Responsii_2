@extends('layouts.app')

<style>
    :root {
        --primary-color: #ff9f43; /* Warm Orange for Food */
        --secondary-color: #ff6b6b; /* Soft Red */
        --dark-text: #2d3436;
        --light-bg: #fdfaf7;
        --card-bg: #ffffff;
    }

    body {
        background-color: var(--light-bg);
    }

    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=2600'); /* Better Hero Image */
        background-size: cover;
        background-position: center;
        padding: 120px 0;
        color: white;
        text-align: center;
        border-radius: 0 0 50px 50px;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--dark-text);
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
        margin-bottom: 2rem;
    }
    
    .section-title::after {
        content: '';
        width: 60px;
        height: 4px;
        background-color: var(--primary-color);
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .product-card {
        border: none;
        border-radius: 16px;
        background: var(--card-bg);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .img-wrapper {
        position: relative;
        height: 200px; /* Fixed height for consistency */
        overflow: hidden;
        background-color: #f1f1f1;
    }

    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.05);
    }

    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px; /* Moved to right for better balance */
        background: rgba(255, 255, 255, 0.9);
        color: var(--dark-text);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        backdrop-filter: blur(5px);
    }

    .card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .card-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--dark-text);
        margin-bottom: 0.5rem;
    }

    .card-text {
        color: #636e72;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    .price-tag {
        font-family: 'Playfair Display', serif;
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.25rem;
    }

    .btn-buy {
        background: var(--primary-color);
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-top: auto; /* Pushes button to bottom */
    }

    .btn-buy:hover {
        filter: brightness(1.1);
        color: white;
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }
</style>

@section('content')
    <header class="hero-section shadow">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Tuku Mangan</h1>
            <p class="lead fs-4 mb-4">Rasakan Kelezatan Otentik di Setiap Gigitan!</p>
            <a href="#katalog" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Pesan Sekarang</a>
        </div>
    </header>

    <section id="katalog" class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold border-start border-5 border-warning ps-3">Menu Favorit</h2>
            <span class="badge bg-secondary fs-6 rounded-pill px-3">{{ count($products) }} Menu Tersedia</span>
        </div>
        
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card h-100 shadow-sm">
                        <div class="img-wrapper">
                            <span class="category-badge">{{ $product->category->name ?? 'Menu' }}</span>
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x220?text=No+Image' }}" 
                                 class="product-img" alt="{{ $product->name }}" 
                                 onerror="this.src='https://via.placeholder.com/300x220?text=Error+Image'">
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title fw-bold text-dark text-truncate">{{ $product->name }}</h5>
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($product->description, 60, '...') }}
                            </p>
                            <div class="d-flex justify-content-between align-items-end mt-3">
                                <div class="price-tag">IDR {{ number_format($product->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('add_to_cart', $product->id) }}" 
                                   class="btn-buy shadow-sm btn-add-cart"
                                   data-id="{{ $product->id }}">
                                    <i class="fas fa-cart-plus me-2"></i> Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="100" class="mb-3 opacity-50" alt="Empty">
                    <h5 class="text-muted fw-bold">Belum ada menu yang tersedia saat ini.</h5>
                    <p class="text-secondary">Silakan kembali lagi nanti untuk melihat menu spesial kami.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        @if(session('status'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('status') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        $('.btn-add-cart').on('click', function(e) {
            // Optional: Jika ingin logic JS khusus sebelum add (misal animasi), bisa disini.
            // Saat ini link GET langsung jalan.
        });
    });
</script>
@endsection