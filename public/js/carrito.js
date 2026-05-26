
document.addEventListener('DOMContentLoaded', () => {
    const contenedor = document.getElementById('cart-items-list'); // El ID que creamos antes
    let carrito = JSON.parse(localStorage.getItem('nebula_cart')) || [];
    let subtotal = 0;

    if (carrito.length === 0) {
        contenedor.innerHTML = "<p style='text-align:center; padding:2rem;'>Tu bolsa está vacía.</p>";
    } else {
        contenedor.innerHTML = ''; // Limpiamos
        carrito.forEach((producto, index) => {
            subtotal += producto.precio * producto.cantidad;
            
            contenedor.innerHTML += `
                <div class="cart-item">
                    <img src="${producto.imagen}" alt="${producto.nombre}">
                    <div class="item-info">
                        <h4>${producto.nombre}</h4>
                        <p>$${producto.precio}</p>
                        <button onclick="eliminarProducto(${index})" class="btn-remove">Eliminar</button>
                    </div>
                    <div class="item-controls">
                        <span>Cant: ${producto.cantidad}</span>
                        <strong>$${producto.precio * producto.cantidad}</strong>
                    </div>
                </div>
            `;
        });
    }

    // Actualizar precios en el resumen
    document.getElementById('subtotal').textContent = `$${subtotal}`;
    document.getElementById('total-price').textContent = `$${subtotal}`;
});

// Función para eliminar
function eliminarProducto(index) {
    let carrito = JSON.parse(localStorage.getItem('nebula_cart'));
    carrito.splice(index, 1); // Borra el elemento del arreglo
    localStorage.setItem('nebula_cart', JSON.stringify(carrito));
    location.reload(); // Recarga la página para ver los cambios
}