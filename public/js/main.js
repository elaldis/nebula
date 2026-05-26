document.addEventListener('DOMContentLoaded', () => {
    // --- 1. ELEMENTOS CORE ---
    const cartCount = document.getElementById('cart-count');
    const cartBtn = document.getElementById('cart-btn');
    const nav = document.querySelector('.navbar');

    // --- 2. INICIALIZACIÓN ---
    actualizarContadorIcono();

    // Redirección al carrito
// --- REDIRECCIÓN AL CARRITO ---
cartBtn?.addEventListener('click', () => {
    // Usamos una ruta relativa sin la barra diagonal inicial '/' para que no rompa la estructura de carpetas en localhost
    window.location.href = 'carrito'; 
});

    // Navbar Scroll
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // --- 3. MENÚ LATERAL Y SUBMENÚ ---
    const menuToggle = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');
    const menuOverlay = document.getElementById('menu-overlay');
    const closeMenu = document.getElementById('close-menu');
    const submenuTrigger = document.querySelector('.submenu-trigger');
    const submenuContent = document.getElementById('submenu-collections');

    const toggleMenu = (open) => {
        sideMenu?.classList.toggle('active', open);
        menuOverlay?.classList.toggle('active', open);
        document.body.style.overflow = open ? 'hidden' : 'auto';
    };

    menuToggle?.addEventListener('click', () => toggleMenu(true));
    closeMenu?.addEventListener('click', () => toggleMenu(false));
    menuOverlay?.addEventListener('click', () => toggleMenu(false));

    submenuTrigger?.addEventListener('click', (e) => {
        e.preventDefault();
        submenuContent?.classList.toggle('open');
        submenuTrigger.classList.toggle('active');
    });

    // --- 4. CARRUSELES (NAVEGACIÓN + DRAG) ---
    const sections = document.querySelectorAll('.carousel-section');

    sections.forEach(section => {
        const wrapper = section.querySelector('.carousel-wrapper');
        const next = section.querySelector('.next');
        const prev = section.querySelector('.prev');
        const items = section.querySelectorAll('.item');

        // Flechas
        next?.addEventListener('click', () => wrapper.scrollBy({ left: 480, behavior: 'smooth' }));
        prev?.addEventListener('click', () => wrapper.scrollBy({ left: -480, behavior: 'smooth' }));

        // Arrastre (Drag)
        let isDown = false;
        let startX, scrollLeft;

        wrapper?.addEventListener('mousedown', (e) => {
            isDown = true;
            wrapper.classList.add('active-drag');
            startX = e.pageX - wrapper.offsetLeft;
            scrollLeft = wrapper.scrollLeft;
        });
        wrapper?.addEventListener('mouseleave', () => isDown = false);
        wrapper?.addEventListener('mouseup', () => {
            isDown = false;
            wrapper.classList.remove('active-drag');
        });
        wrapper?.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - startX) * 2;
            wrapper.scrollLeft = scrollLeft - walk;
        });

        // --- 5. LÓGICA DE PRODUCTOS DENTRO DEL CARRUSEL ---
        items.forEach(item => {
            const plus = item.querySelector('.plus');
            const minus = item.querySelector('.minus');
            const qtyNum = item.querySelector('.qty-number');
            const addBtn = item.querySelector('.btn-add-cart');
            
            // Extraer datos del producto (puedes usar data-attributes en el HTML para esto)
            // Aquí los sacamos del texto por ahora, pero lo ideal es pasar parámetros
            const nombre = item.querySelector('p').firstChild.textContent.trim();
            const precioText = item.querySelector('span').textContent.replace('$', '').replace(',', '');
            const precio = parseFloat(precioText);
            const imagen = item.querySelector('img').src;

            let qty = 1;

            plus?.addEventListener('click', () => { 
                qty++; 
                qtyNum.textContent = qty; 
            });

            minus?.addEventListener('click', () => { 
                if(qty > 1) { qty--; qtyNum.textContent = qty; }
            });
            
            addBtn?.addEventListener('click', () => {
                // LLAMADA A LA FUNCIÓN GLOBAL DE CARRITO
                agregarAlCarrito(nombre, precio, imagen, qty);
                
                // Feedback visual en el botón
                const originalText = addBtn.textContent;
                addBtn.textContent = "¡AÑADIDO!";
                addBtn.style.background = "#c5a059";
                
                setTimeout(() => { 
                    addBtn.textContent = originalText;
                    addBtn.style.background = "";
                    qty = 1; 
                    qtyNum.textContent = 1;
                }, 1000);
            });
        });
    });
});

// --- 6. FUNCIONES GLOBALES (FUERA DEL DOMCONTENTLOADED) ---

function agregarAlCarrito(nombre, precio, imagen, cantidad = 1) {
    let carrito = JSON.parse(localStorage.getItem('nebula_cart')) || [];
    const indice = carrito.findIndex(item => item.nombre === nombre);

    if (indice !== -1) {
        carrito[indice].cantidad += cantidad;
    } else {
        carrito.push({
            nombre: nombre,
            precio: precio,
            imagen: imagen,
            cantidad: cantidad
        });
    }

    localStorage.setItem('nebula_cart', JSON.stringify(carrito));

    // Efecto de Rebote Apple
    const cartIcon = document.getElementById('cart-btn');
    if (cartIcon) {
        cartIcon.classList.remove('cart-bounce');
        void cartIcon.offsetWidth; // Reflow
        cartIcon.classList.add('cart-bounce');
    }

    actualizarContadorIcono();
}

function actualizarContadorIcono() {
    const contador = document.getElementById('cart-count');
    if (!contador) return;

    let carrito = JSON.parse(localStorage.getItem('nebula_cart')) || [];
    const totalItems = carrito.reduce((total, item) => total + item.cantidad, 0);

    contador.textContent = totalItems;
    contador.style.display = totalItems > 0 ? 'flex' : 'none';
}