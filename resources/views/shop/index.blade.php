
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saints Lastsons | Thrift Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #faf9f6;
            color: #171717;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */

        .navbar {
            background: #171717;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 2px;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
            font-size: 13px;
        }

        .nav-links a {
            transition: .3s;
        }

        .nav-links a:hover {
            color: #c5b79e;
        }

        .customer-name {
            color: #d6cbb9;
            white-space: nowrap;
        }

        /* CART */

        .cart-link {
            display: inline-flex !important;
            align-items: center;
            gap: 7px;
            color: white !important;
            font-weight: bold;
            white-space: nowrap;
        }

        .cart-link:hover {
            color: #c5b79e !important;
        }

        .cart-count {
            background: #747b58;
            color: white;
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 50px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: bold;
        }

        .logout button {
            background: transparent;
            border: 1px solid white;
            color: white;
            padding: 9px 16px;
            cursor: pointer;
            border-radius: 4px;
            transition: .3s;
        }

        .logout button:hover {
            background: white;
            color: black;
        }

        /* HERO */

        .hero {
            margin: 35px auto;
            width: 86%;
            min-height: 370px;
            background: #e9e0d2;
            display: flex;
            align-items: center;
            padding: 55px;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 550px;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: #747b58;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .hero p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .hero-btn {
            display: inline-block;
            background: #171717;
            color: white;
            padding: 14px 25px;
            border-radius: 4px;
            font-size: 13px;
            transition: .3s;
        }

        .hero-btn:hover {
            background: #747b58;
        }

        .hero-decoration {
            position: absolute;
            right: 8%;
            font-size: 150px;
            color: rgba(23, 23, 23, .10);
            font-weight: bold;
        }

        /* SECTION */

        .section {
            width: 86%;
            margin: 65px auto;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-heading h2 {
            font-size: 25px;
        }

        .section-heading p {
            color: #888;
            font-size: 13px;
            margin-top: 7px;
        }

        /* CATEGORIES */

        .categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .category-card {
            background: #e9e0d2;
            padding: 35px 25px;
            border-radius: 6px;
            transition: .3s;
            text-align: center;
        }

        .category-card:nth-child(2) {
            background: #e5e5e2;
        }

        .category-card:nth-child(3) {
            background: #dfe2d5;
        }

        .category-card:nth-child(4) {
            background: #e9e0d2;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .07);
        }

        .category-card h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .category-card p {
            color: #666;
            font-size: 12px;
        }

        /* PRODUCTS */

        .products {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            display: block;
            background: white;
            border: 1px solid #eee;
            border-radius: 6px;
            overflow: hidden;
            transition: .3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .07);
        }

        .product-image {
            height: 250px;
            background: #e9e0d2;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-placeholder {
            color: #8a806f;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .product-info {
            padding: 17px;
        }

        .product-info small {
            color: #747b58;
            font-size: 11px;
            text-transform: uppercase;
        }

        .product-info h3 {
            font-size: 15px;
            margin: 10px 0;
        }

        .price {
            font-weight: bold;
            font-size: 15px;
        }

        .product-description {
            color: #777;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 10px;
            margin-bottom: 10px;
            min-height: 38px;
            overflow-wrap: anywhere;
        }

        .product-detail {
            color: #888;
            font-size: 12px;
            margin-top: 8px;
        }

        .empty-products {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px;
            background: white;
            color: #777;
            border-radius: 6px;
        }

        /* FOOTER */

        footer {
            background: #171717;
            color: white;
            padding: 35px 7%;
            text-align: center;
            margin-top: 80px;
        }

        footer p {
            color: #aaa;
            font-size: 12px;
            margin-top: 10px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .products {
                grid-template-columns: repeat(2, 1fr);
            }

            .categories {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 38px;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 18px 5%;
                flex-wrap: wrap;
                gap: 18px;
            }

            .logo {
                font-size: 20px;
            }

            .nav-links {
                width: 100%;
                justify-content: flex-start;
                gap: 15px;
                flex-wrap: wrap;
            }

            .hero {
                width: 92%;
                padding: 35px 22px;
                min-height: 330px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero-decoration {
                display: none;
            }

            .section {
                width: 92%;
            }

            .categories {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .category-card {
                padding: 25px 12px;
            }

            .category-card h3 {
                font-size: 17px;
            }

            .products {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .product-image {
                height: 170px;
            }

            .product-info {
                padding: 12px;
            }

            .section-heading h2 {
                font-size: 21px;
            }
        }

        @media (max-width: 360px) {
            .categories {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar">

        <a href="{{ route('shop.index') }}" class="logo">
            SAINTS LASTSONS.
        </a>

        <div class="nav-links">

            <a href="{{ route('shop.index') }}">Home</a>

            <a href="#categories">Categories</a>

            <a href="#products">Products</a>

            <!-- KERANJANG -->

            <a href="{{ route('shop.cart') }}" class="cart-link">
                🛒 KERANJANG

                <span class="cart-count">
                    {{ $cartCount ?? 0 }}
                </span>
            </a>

            <span class="customer-name">
                {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="logout">

                @csrf

                <button type="submit">
                    Logout
                </button>

            </form>

        </div>

    </nav>


    <!-- HERO -->

    <section class="hero">

        <div class="hero-content">

            <div class="hero-label">
                SECOND HAND, FIRST CHOICE
            </div>

            <h1>
                Find Your Style.<br>
                Give It Another Life.
            </h1>

            <p>
                Discover unique thrift fashion pieces.
                Carefully selected, affordable, and ready
                to become part of your next story.
            </p>

            <a href="#products" class="hero-btn">
                EXPLORE COLLECTION
            </a>

        </div>

        <div class="hero-decoration">
            SL.
        </div>

    </section>


    <!-- CATEGORIES -->

    <section class="section" id="categories">

        <div class="section-heading">
            <div>
                <h2>Explore Categories</h2>
                <p>Find your favorite style.</p>
            </div>
        </div>

        <div class="categories">

            <a href="#products" class="category-card">
                <h3>Baju</h3>
                <p>Find your everyday outfit.</p>
            </a>

            <a href="#products" class="category-card">
                <h3>Kemeja</h3>
                <p>Classic and timeless style.</p>
            </a>

            <a href="#products" class="category-card">
                <h3>Celana</h3>
                <p>Complete your daily look.</p>
            </a>

            <a href="#products" class="category-card">
                <h3>Jaket</h3>
                <p>Layer up with timeless style.</p>
            </a>

        </div>

    </section>


    <!-- PRODUCTS -->

    <section class="section" id="products">

        <div class="section-heading">
            <div>
                <h2>Latest Collection</h2>
                <p>Discover our latest thrift collection.</p>
            </div>
        </div>

        <div class="products">

            @forelse($products as $product)

                <a href="{{ route('shop.detail', $product->slug) }}"
                   class="product-card">

                    <div class="product-image">

                        @if($product->primaryImage && $product->primaryImage->image_path)

                            <img
                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                alt="{{ $product->primaryImage->alt_text ?? $product->name }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="image-placeholder" style="display:none;">
                                SAINTS LASTSONS
                            </div>

                        @else

                            <div class="image-placeholder">
                                SAINTS LASTSONS
                            </div>

                        @endif

                    </div>

                    <div class="product-info">

                        <small>
                            {{ $product->category->name ?? 'Collection' }}
                        </small>

                        <h3>
                            {{ $product->name }}
                        </h3>

                        <div class="price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <div class="product-description">
                            {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                        </div>

                        <div class="product-detail">
                            Size: {{ $product->size ?? '-' }}
                            |
                            Stock: {{ $product->stock }}
                        </div>

                    </div>

                </a>

            @empty

                <div class="empty-products">

                    <h3>Belum Ada Produk</h3>

                    <p>
                        Produk terbaru akan segera hadir.
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <h3>SAINTS LASTSONS.</h3>

        <p>
            Second Hand, First Choice.
        </p>

        <p>
            © {{ date('Y') }} Saints Lastsons.
            All Rights Reserved.
        </p>

    </footer>

</body>
</html>
