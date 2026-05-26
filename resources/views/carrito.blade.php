<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Bolsa | Nebula Atelier</title>
    <link rel="stylesheet" href="{{ asset('css/carrito.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@200;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <nav class="navbar scrolled"> <div class="nav-left">
            <a href="/index.html" class="logo">←NEBULA</a>
        </div>
    </nav>

    <main class="cart-page">
        <div class="cart-container-main">
            <h1 class="cart-title">Tu Bolsa de Compra</h1>
            
            <div class="cart-content">
                <div id="cart-items-list" class="cart-items">
                    </div>

                <div class="cart-summary">
                    <h3>Resumen</h3>
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span id="subtotal">$0</span>
                    </div>
                    <div class="summary-line">
                        <span>Envío</span>
                        <span id="shipping">Gratis</span>
                    </div>
                    <hr>
                    <div class="summary-line total">
                        <span>Total</span>
                        <span id="total-price">$0</span>
                    </div>
                    <button class="btn-checkout">Proceder al pago</button>
                    <a href="/index.html" class="continue-shopping">Continuar comprando</a>
                </div>
            </div>
        </div>
    </main>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/carrito.js') }}"></script>
</body>
</html>