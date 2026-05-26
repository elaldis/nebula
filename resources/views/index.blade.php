<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nebula | Maison de Couture</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@200;400;600&display=swap" rel="stylesheet">
</head>
<body>

   <nav class="navbar">
        <div class="nav-left">
            <button id="menu-toggle" class="hamburger-btn">
                <span></span>
                <span></span>
            </button>
            <div class="logo">NEBULA</div>
        </div>
        <div class="nav-right">
            <span class="nav-link">COLECCIONES</span>
            <div class="cart-container" id="cart-btn">
                <svg class="cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4H6zM3 6h18M16 10a4 4 0 01-8 0" />
                </svg>
                <span id="cart-count">0</span>
            </div>
        </div>
    </nav>

    <div class="menu-overlay" id="menu-overlay"></div>
    <aside class="side-menu" id="side-menu">
        <button class="close-menu" id="close-menu">×</button>
        <nav class="menu-links">
            <a href="#" class="menu-item">Inicio</a>
            <div class="submenu-container">
                <a href="#" class="menu-item submenu-trigger">Colecciones <span>+</span></a>
                    <div class="submenu-content" id="submenu-collections">
                         <a href="html/primavera.html" class="submenu-item">Primavera '26</a>
                         <a href="#luna-roja" class="submenu-item">Luna Roja</a>
                         <a href="#ninos" class="submenu-item">Los más Pequeños</a>
                         <a href="#curvas" class="submenu-item">Curvas Infinitas</a>
                        <a href="#accesorios" class="submenu-item">Accesorios</a>
                    </div>
            </div>
            <a href="#" class="menu-item">Sobre Nosotros</a>
            <a href="#" class="menu-item">Contacto</a>
        </nav>
        <div class="menu-footer">
            <p>Nebula Maison de Couture</p>
            <span>Medellín, Colombia</span>
        </div>
    </aside>

    <header class="main-hero">
        <div class="hero-overlay">
            <span class="ethereal-text">Edición Limitada 2026</span>
            <h1>Colección de Primavera</h1>
            <p class="textp-header">La ligereza del ser plasmada en seda y lino italiano.</p>
            <a href="#primavera" class="btn-main">Explorar Galería</a>
        </div>
    </header>

    <main>
        <section class="carousel-section" id="primavera">
            <div class="carousel-header">
                <h2>Colección de Primavera</h2>
                <div class="header-actions">
                    <a href="#" class="btn-view-more">Ver Todo</a>
                    <div class="nav-arrows">
                        <button class="prev">←</button>
                        <button class="next">→</button>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=600" alt="P1">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart" onclick="agregarAlCarrito('Vestido Flora', 1100, 'url_de_la_imagen.jpg')">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Vestido Flora <span>$1,100</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=600" alt="P2">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart" >Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Conjunto Lino <span>$850</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1594932224010-75f2a77d5610?q=80&w=600" alt="P3">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Blazer Soft <span>$1,200</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1581067720543-8482fe91b017?q=80&w=600" alt="P4">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Túnica Etérea <span>$950</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=600" alt="P5">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Sandalias Gilded <span>$600</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1441998855823-1d02f7886439?q=80&w=600" alt="P6">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Sombrero Palma <span>$350</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?q=80&w=600" alt="P7">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Pañuelo Seda <span>$280</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?q=80&w=600" alt="P8">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Bolso Rafia <span>$750</span></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="carousel-section bg-black">
            <div class="carousel-header">
                <h2 class="gold-text">Colección Luna Roja</h2>
                <div class="header-actions">
                    <a href="#" class="btn-view-more gold">Alta Costura</a>
                    <div class="nav-arrows">
                        <button class="prev">←</button>
                        <button class="next">→</button>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1518732714860-b62714ce0c59?q=80&w=600" alt="L1">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Gala Carmesí <span>$3,400</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?q=80&w=600" alt="L2">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Noche Eclipse <span>$2,900</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?q=80&w=600" alt="L3">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Seda Imperial <span>$4,100</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?q=80&w=600" alt="L4">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Bustier Granate <span>$1,500</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-153909136881-3be0616acf4b?q=80&w=600" alt="L5">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Capa Terciopelo <span>$2,100</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?q=80&w=600" alt="L6">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Falda Satén <span>$980</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1511130523045-24180c0c590e?q=80&w=600" alt="L7">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Abrigo Fieltro <span>$2,800</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=600" alt="L8">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Blazer Esmoquin <span>$1,950</span></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="carousel-section">
            <div class="carousel-header">
                <h2>Los más Pequeños</h2>
                <div class="header-actions">
                    <a href="#" class="btn-view-more">Junior Line</a>
                    <div class="nav-arrows">
                        <button class="prev">←</button>
                        <button class="next">→</button>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?q=80&w=600" alt="N1">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Traje Bespoke Jr <span>$450</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1621452773781-0f992fd1f5cb?q=80&w=600" alt="N2">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Vestido Organza <span>$380</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1519706339613-5f5b470729dc?q=80&w=600" alt="N3">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Abrigo Wool Jr <span>$520</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1503919919749-6466a55d6928?q=80&w=600" alt="N4">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Pantalón Lino Jr <span>$290</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1511211756-7889e4776104?q=80&w=600" alt="N5">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Camisa Algodón Jr <span>$180</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1513373033641-f9b4c09268f8?q=80&w=600" alt="N6">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Zapatito Piel Jr <span>$250</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?q=80&w=600" alt="N7">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Jersey Cashmere Jr <span>$410</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1520330006764-28a50674f762?q=80&w=600" alt="N8">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Gorra Algodón Jr <span>$110</span></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="carousel-section bg-grey">
            <div class="carousel-header">
                <h2>Curvas Infinitas</h2>
                <div class="header-actions">
                    <a href="#" class="btn-view-more">Explorar Siluetas</a>
                    <div class="nav-arrows">
                        <button class="prev">←</button>
                        <button class="next">→</button>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?q=80&w=600" alt="P1">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Blazer Estructurado <span>$1,400</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?q=80&w=600" alt="P2">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Palazzo Seda <span>$890</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1609505848912-b7c3b8b4beda?q=80&w=600" alt="P3">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Vestido Ámbar <span>$1,100</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1554568218-0f1715e72254?q=80&w=600" alt="P4">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Abrigo Lana Soft <span>$1,600</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?q=80&w=600" alt="P5">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Jersey de Punto <span>$780</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1560243563-062bff001d68?q=80&w=600" alt="P6">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Cinturón Piel <span>$290</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?q=80&w=600" alt="P7">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Camisa Algodón <span>$650</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1611085583191-a3b1a308c011?q=80&w=600" alt="P8">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Botines Velour <span>$1,050</span></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="carousel-section">
            <div class="carousel-header">
                <h2>Accesorios</h2>
                <div class="header-actions">
                    <a href="#" class="btn-view-more">Complementos</a>
                    <div class="nav-arrows">
                        <button class="prev">←</button>
                        <button class="next">→</button>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=600" alt="A1">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Bolso Nebula <span>$2,500</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?q=80&w=600" alt="A2">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Reloj Astral <span>$5,200</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1611085583191-a3b1a308c011?q=80&w=600" alt="A3">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Cinturón Oro <span>$400</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=600" alt="A4">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Gafas de Sol Stellar <span>$380</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1631230386598-733FB1133186?q=80&w=600" alt="A5">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Bufanda Cashmere <span>$610</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1601121141461-9d6647bca1ed?q=80&w=600" alt="A6">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Guantes Piel <span>$350</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1509319117193-57bab727e09d?q=80&w=600" alt="A7">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Anillo Constelación <span>$780</span></p>
                    </div>
                    <div class="item">
                        <div class="image-container">
                            <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?q=80&w=600" alt="A8">
                            <div class="buy-overlay">
                                <div class="qty-selector"><button class="qty-btn minus">−</button><span class="qty-number">1</span><button class="qty-btn plus">+</button></div>
                                <button class="btn-add-cart">Añadir a la Bolsa</button>
                            </div>
                        </div>
                        <p>Collar Perlas Nebula <span>$1,300</span></p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="luxury-footer">
        <div class="footer-grid">
            <div class="f-col"><span class="logo">NEBULA</span><p>Artesanía sin fronteras.</p></div>
            <div class="f-col"><h4>Servicios</h4><p>Sastrería Personal</p><p>Envíos VIP</p></div>
            <div class="f-col"><h4>Legal</h4><p>Privacidad</p><p>Términos</p></div>
        </div>
        <div class="footer-bottom">© 2026 Nebula Maison - Haute Couture.</div>
    </footer>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>