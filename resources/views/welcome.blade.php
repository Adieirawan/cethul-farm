<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cethul Farm - Toko Ikan Hias Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1522069169874-c58ec4b76be5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        .product-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        .category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 123, 255, 0.9);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }
        .navbar-brand {
            font-size: 1.5rem;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                🐠 Cethul Farm Ikan Hias
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/tentang">Tentang Kami</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di Cethul Farm</h1>
            <p class="lead mb-4">Toko Ikan Hias Terlengkap dengan Kualitas Terbaik</p>
            <a href="#produk" class="btn btn-primary btn-lg">Lihat Koleksi Ikan</a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5 bg-light" id="produk">
        <div class="container">
            <h2 class="text-center mb-5">Koleksi Ikan Hias Kami</h2>
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card product-card h-100 position-relative">
                        <span class="category-badge">{{ $product['category'] }}</span>
                        <img src="{{ $product['image'] }}" class="card-img-top" alt="{{ $product['name'] }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="card-text text-primary fw-bold fs-4 mt-auto">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                            <button class="btn btn-primary mt-2">Tambah ke Keranjang</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-3">🚚</div>
                    <h4>Pengiriman Aman</h4>
                    <p>Garansi ikan sampai hidup dengan packaging khusus</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-3">🐟</div>
                    <h4>Ikan Sehat</h4>
                    <p>Ikan berkualitas dengan perawatan terbaik</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-3">💚</div>
                    <h4>Kualitas Terjamin</h4>
                    <p>Breeder berpengalaman dengan strain unggulan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>🐠 Cethul Farm Ikan Hias</h5>
                    <p>Specialist Ikan Hias: Guppy, Cupang, Molly, Plati, dan lainnya</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2024 Cethul Farm. All rights reserved.</p>
                    <p>Email: info@cethulfishfarm.com</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>