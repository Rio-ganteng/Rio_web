<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | STYLESTORE</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="cart-navbar">
    <h2>STYLESTORE<span>.</span></h2>
    <a href="{{ route('home') }}" class="back-shopping">
        ← Lanjut Belanja
    </a>
</nav>

<main class="cart-page">

    <div class="cart-heading">
        <div>
            <p class="cart-label">YOUR SHOPPING BAG</p>
            <h1>Keranjang Belanja</h1>
            <p class="cart-subtitle">Periksa kembali produk pilihanmu sebelum checkout.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="cart-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)

    <div class="cart-layout">

        {{-- DAFTAR PRODUK --}}
        <div class="cart-list">

            <div class="cart-list-header">
                <span>Produk</span>
                <span>Jumlah & Harga</span>
            </div>

          @foreach($cart as $cartKey => $item)

            <div class="modern-cart-item">

                <div class="cart-product-image">
                    <img
                        src="{{ asset('images/' . $item['image']) }}"
                        alt="{{ $item['name'] }}"
                    >
                </div>

                <div class="cart-product-detail">

                    <div class="product-top">
                        <div>
                            <p class="product-category">STYLESTORE COLLECTION</p>
                            <h3>{{ $item['name'] }}</h3>
                        </div>
                    </div>
<p class="cart-selected-size">
    Ukuran: <strong>{{ $item['size'] ?? '-' }}</strong>
</p>
                    <p class="cart-product-price">
                        Rp{{ number_format($item['price'], 0, ',', '.') }}
                    </p>

                    <div class="cart-actions">

                        <form
                            action="{{ route('cart.update', $item['id']) }}"
                            method="POST"
                            class="quantity-form"
                        >
                             @csrf

        <button
            type="submit"
            class="qty-step"
            name="quantity"
            value="{{ max(1, $item['quantity'] - 1) }}"
            {{ $item['quantity'] <= 1 ? 'disabled' : '' }}
        >−</button>

        <span class="qty-number">
            {{ $item['quantity'] }}
        </span>

        <button
            type="submit"
            class="qty-step"
            name="quantity"
            value="{{ $item['quantity'] + 1 }}"
        >+</button>
                            >

                            <button type="submit" class="update-btn">
                                Update
                            </button>
                        </form>

                       <form
    action="{{ route('cart.remove', $cartKey) }}"
    method="POST"
>
    @csrf

    <button type="submit" class="remove-btn">
        Hapus
    </button>
</form>

                    </div>

                </div>

                <div class="cart-subtotal">
                    <p>Subtotal</p>
                    <h4>
                        Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                    </h4>
                </div>

            </div>

            @endforeach

            <a href="{{ route('home') }}" class="continue-shopping">
                ← Tambah produk lainnya
            </a>

        </div>

        {{-- RINGKASAN BELANJA --}}
        <aside class="cart-summary">

            <h2>Ringkasan Belanja</h2>

          <div class="summary-row">
    <span>Total produk</span>
    <span>{{ array_sum(array_column($cart, 'quantity')) }} item</span>
</div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>
                    Rp{{ number_format($total, 0, ',', '.') }}
                </span>
            </div>

            <div class="summary-row">
                <span>Pengiriman</span>
                <span class="free-shipping">Dihitung saat checkout</span>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-total">
                <span>Total belanja</span>
                <h3>
                    Rp{{ number_format($total, 0, ',', '.') }}
                </h3>
            </div>

            <button type="button" class="checkout-btn" disabled>
                Checkout Segera
            </button>

            <p class="checkout-note">
                Checkout belum tersedia. Fitur pembayaran akan segera hadir.
            </p>

            <div class="shopping-benefit">
                <span>✓</span>
                <p>Belanja mudah dan aman di STYLESTORE.</p>
            </div>

        </aside>

    </div>

    @else

    {{-- KERANJANG KOSONG --}}
    <div class="empty-cart">
        <div class="empty-cart-icon">♡</div>
        <h2>Keranjangmu masih kosong</h2>
        <p>Sepertinya kamu belum memilih produk. Yuk, temukan style favoritmu!</p>
        <a href="{{ route('home') }}" class="empty-cart-btn">
            Mulai Belanja
        </a>
    </div>

    @endif

</main>

<footer class="cart-footer">
    <p>© 2026 STYLESTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
