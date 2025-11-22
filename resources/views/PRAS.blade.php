<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ url('assets/pras/assets/logo2.jpg') }}" type="image/x-icon" />
    <title>UD. AL-Karomah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ url('assets/pras/style.css') }}" />
    <!-- Icon Use Font awesome -->
    <script src="https://kit.fontawesome.com/6a1b256075.js" crossorigin="anonymous"></script>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ url('assets/pras/assets/logo3.png') }}" alt="Rengginang Madura Aa Logo" />
            </div>

            <!-- Menu -->
            <ul class="nav-menu">
                <li class="nav-item"><a href="#hero" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
                <li class="nav-item">
                    <a href="#products" class="nav-link">Products</a>
                </li>
                <li class="nav-item">
                    <a href="#legality" class="nav-link">Legality</a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">Contact</a>
                </li>
                <li class="nav-item"></li>
                <a href="https://wa.me/6287889228567" target="_blank" class="whatsapp-btn">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Order via WhatsApp</span>
                </a>
            </ul>

            <!-- Hamburger Button -->
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Cita Rasa Tradisi Madura, Dibuat dengan Bahan Alami</h1>
                <p>
                    Nikmati rengginang khas dari Bangkalan renyah, gurih, dan dibuat tanpa bahan kimia. Setiap gigitan
                    membawa keaslian rasa rumahan yang tak tergantikan
                </p>
                <div class="hero-buttons">
                    <a href="#products" class="btn-primary">Lihat Produk</a>
                    <a href="https://wa.me/6287889228567" target="_blank" class="btn-outline">
                        <i class="fa-brands fa-whatsapp"></i>
                        Pesan Sekarang</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ url('assets/pras/assets/hero-image.png') }}" alt="Rengginang Madura Aa Product" />
            </div>
        </div>
        <!-- Scroll Down Arrow -->
        <a href="#about" class="scroll-down">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="#6B8E23"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </a>
    </section>
    <!-- end Hero Section -->

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-image">
                <img src="{{ url('assets/pras/assets/hero-image.png') }}" alt="Rengginang Madura Aa Process" />
            </div>
            <div class="about-text">
                <h2>Tentang Kami</h2>
                <p>
                    <strong>UD. Al-Karomah</strong> merupakan usaha pembuatan kerupuk
                    rengginang yang berada di Kabupaten Bangkalan, Madura. Kami
                    mengedepankan kualitas dan cita rasa yang khas dari produk kami.
                    Produk kami juga dibuat dari bahan organic tanpa campuran bahan
                    kimia.
                </p>
                <a href="#products" class="btn-primary">Lihat Produk Kami</a>
            </div>
        </div>
    </section>

    <!-- ==============================
     Products Section
     ============================== -->

    <section id="products" class="products">
        <div class="products-container">
            <h2>Produk Kami</h2>

            <form class="product-search" action="#products" method="GET">
                <input type="text" name="search" placeholder="Cari Rengginang (misalnya: Bawang, Udang...)"
                    aria-label="Cari Produk" />
                <button type="submit" class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari
                </button>
            </form>
            <div class="product-grid">
                @forelse ($products as $product)
                    <div class="product-card w-full">
                        @if (str_starts_with($product->image, 'http'))
                            <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @endif
                        <h3>{{ $product->name }}</h3>
                        <p>
                            {{ $product->description }}
                        </p>
                        <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <div class="links-group">
                            <a href="https://wa.me/6287889228567?text=Halo%20saya%20ingin%20memesan%20Rengginang%20Bawang"
                                target="_blank" class="btn-whatsapp" onclick="trackProductClick({{ $product->id }})">
                                <i class="fa-brands fa-whatsapp"></i>
                                Pesan Sekarang
                            </a>

                            @if ($product->tokopedia_link)
                                <a href="{{ $product->tokopedia_link }}" target="_blank"
                                    onclick="trackProductClick({{ $product->id }})" class="btn-tokopedia">
                                    <img src="{{ url('assets/pras/icons8-tokopedia-64.png') }}"
                                        class="logo-ecommerce" alt="Tokopedia Logo">
                                </a>
                            @endif

                            @if ($product->shopee_link)
                                <a href="{{ $product->shopee_link }}" target="_blank"
                                    onclick="trackProductClick({{ $product->id }})" class="btn-shopee">
                                    <img src="{{ url('assets/pras/icons8-shopee-48.png') }}" class="logo-ecommerce"
                                        alt="Shopee Logo">
                                </a>
                            @endif

                            @if ($product->lazada_link)
                                <a href="{{ $product->lazada_link }}" target="_blank"
                                    onclick="trackProductClick({{ $product->id }})" class="btn-lazada">
                                    <img src="{{ url('assets/pras/icons8-lazada-100.png') }}" class="logo-ecommerce"
                                        alt="Lazada Logo">
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
    </section>

    <!-- ==============================
         Legality Section
         ============================== -->
    <section id="legality" class="legality">
        <div class="legality-card">
            <div class="legality-content">
                <div class="legality-text">
                    <h2>Legalitas Usaha</h2>
                    <ul>
                        <li><strong>Nama Usaha:</strong> UD. AL-Karomah</li>
                        <li>
                            <strong>Nomor Induk Berusaha (NIB):</strong> 0804250046186
                        </li>
                        <li>
                            <strong>Alamat:</strong> Dusun Tlembek, Desa Paka’an Dajah,
                            Kecamatan Galis, Bangkalan, Jawa Timur
                        </li>
                        <li><strong>Bentuk Usaha:</strong> Perorangan</li>
                        <li>
                            <strong>Bidang Usaha:</strong> Produksi dan Penjualan Rengginang
                        </li>
                    </ul>
                </div>
                <div class="legality-image">
                    <img src="{{ url('assets/pras/assets/legalitas.png') }}" alt="Legalitas NIB UD. AL-Karomah" />
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================
         Contact Section
         ============================== -->
    <section id="contact" class="contact">
        <div class="contact-container">
            <div class="section-header">
                <span class="section-subtitle">Hubungi Kami</span>
                <h2>Kontak <span>& Lokasi</span></h2>
                <p>
                    Silakan hubungi kami untuk pemesanan, pertanyaan, atau kerja sama
                    bisnis.
                </p>
            </div>

            <div class="contact-content">
                <!-- Left: Contact Info -->
                <div class="contact-info">
                    <div class="info-card">
                        <div class="icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="text">
                            <h3>Alamat</h3>
                            <p>
                                Dusun Tlembek, Desa Paka’an Dajah,<br />Kecamatan Galis,
                                Bangkalan, Jawa Timur
                            </p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="text">
                            <h3>Telepon</h3>
                            <p>
                                <a href="https://wa.me/6287889228567" target="_blank">0878-8922-8567 (Rahma)</a>
                            </p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="text">
                            <h3>Jam Operasional</h3>
                            <p>Senin – Sabtu: 08.00 – 17.00 WIB</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Map -->
                <div class="contact-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m13!1m8!1m3!1d6938.88366460723!2d112.9315450738174!3d-7.1045773169059885!3m2!1i1024!2i768!4f13.1!3m2!1m1!2s!5e1!3m2!1sid!2sid!4v1762639919924!5m2!1sid!2sid"
                        width="100%" height="350" style="border: 0" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <!-- About Section -->
            <div class="footer-column">
                <h3>Tentang Kami</h3>
                <p>
                    UD Al-Karomah adalah produsen rengginang khas Madura dengan cita
                    rasa autentik. Kami berkomitmen menghadirkan camilan berkualitas
                    untuk seluruh pelanggan kami.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="footer-column">
                <h3>Tautan Cepat</h3>
                <ul>
                    <li><a href="#hero">Beranda</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#legality">Legalitas</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-column">
                <h3>Hubungi Kami</h3>
                <p><i class="fa-solid fa-phone"></i> 0878-8922-8567 (Rahma)</p>
                <p>
                    <i class="fa-solid fa-location-dot"></i> Dusun Tlembek, Desa Paka’an
                    Dajah, Galis, Bangkalan, Jawa Timur
                </p>
                <a href="https://maps.app.goo.gl/uiLiWnNWRBXHJJZJA" target="_blank" class="footer-btn">Lihat di
                    Google Maps</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Created By Centro Techs © 2025</p>
        </div>
    </footer>

    <script src="{{ url('assets/pras/script.js') }}"></script>
</body>

@push('scripts')
    <script>
        function trackProductClick(productId) {
            fetch(`/products/${productId}/track-click`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    // Pastikan Anda memiliki tag <meta name="csrf-token" content="{{ csrf_token() }}"> di layout utama (layouts.app)
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
        }
    </script>

    </html>
