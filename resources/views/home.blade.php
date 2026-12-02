
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STYLESTORE - Toko Online</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <h2>STYLESTORE.</h2>

        <div>
            <a href="{{ route('home') }}">Home</a>
            <a href="#produk">Produk</a>
            <a href="#promo">Promo</a>
            <a href="#kontak">Kontak</a>
        </div>

        <a href="{{ route('cart.index') }}">🛒 Keranjang</a>
    </nav>

    <!-- PESAN ERROR DAN SUKSES -->
    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- HERO -->
    <section class="hero">
        <h1>Temukan Gaya Terbaikmu</h1>
        <p>Koleksi fashion terbaru dengan harga terbaik.</p>
        <a href="#produk">Belanja Sekarang</a>
    </section>

    <!-- PRODUK -->
    <section class="product-section" id="produk">

        <div class="product-heading">
            <div>
                <p class="product-eyebrow">DISCOVER OUR COLLECTION</p>
                <h2>Produk Terbaru</h2>

                <p class="product-description">
                    Temukan koleksi fashion pilihan yang cocok untuk gaya kamu.
                </p>
            </div>

            <a href="#produk" class="view-all">
                Lihat Koleksi →
            </a>
        </div>

        <div class="modern-products">

            @foreach ($products as $product)

                <div class="modern-card">

                    <!-- GAMBAR PRODUK -->
                    <div class="modern-card-image">

                        <img
                            src="{{ asset('images/' . $product['image']) }}"
                            alt="{{ $product['name'] }}">

                        @if(!empty($product['badge']))
                            <span class="product-badge">
                                {{ $product['badge'] }}
                            </span>
                        @endif

                    </div>

                    <!-- INFORMASI PRODUK -->
                    <div class="modern-card-info">

                        <p class="product-category">
                            {{ $product['category'] ?? 'Fashion' }}
                        </p>

                        <h3 class="modern-product-name">
                            {{ $product['name'] }}
                        </h3>

                        <div class="modern-card-bottom">
                            <span class="modern-price">
                                Rp{{ number_format($product['price'], 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    <!-- FORM PILIH UKURAN DAN KERANJANG -->
                    <form
                        action="{{ route('cart.add', $product['id']) }}"
                        method="POST"
                        class="product-cart-form">

                        @csrf

                        <p class="size-title">Pilih Ukuran</p>

                        <div class="size-options">

                            @foreach($product['sizes'] as $size)

                                <input
                                    type="radio"
                                    name="size"
                                    id="size-{{ $product['id'] }}-{{ $size }}"
                                    value="{{ $size }}"
                                    required>

                                <label for="size-{{ $product['id'] }}-{{ $size }}">
                                    {{ $size }}
                                </label>

                            @endforeach

                        </div>

                        <button type="submit" class="modern-add-btn">
                            + Tambah ke Keranjang
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    </section>

    <!-- PROMO -->
    <section class="promo" id="promo">
        <h2>Promo Spesial!</h2>
        <p>Dapatkan diskon hingga 30% untuk produk pilihan.</p>
    </section>

    <!-- FOOTER -->
    <footer id="kontak">
        <h2>STYLESTORE.</h2>
        <p>Belanja mudah, murah, dan terpercaya.</p>
        <p>© 2026 STYLESTORE. All Rights Reserved.</p>
    </footer>

</body>

</html>
