document.addEventListener('DOMContentLoaded', () => {
    const productosContainer = document.getElementById('productos-container');
    const agregarBtn = document.getElementById('agregar-producto');
    const totalVenta = document.getElementById('total-venta');

    let contadorProductos = 1; // Ya hay uno por defecto (el 0)

    agregarBtn.addEventListener('click', () => {
        const nuevoItem = document.createElement('div');
        nuevoItem.classList.add('producto-item');

        nuevoItem.innerHTML = `
            <select name="productos[${contadorProductos}][id_producto]" required onchange="calcularTotal()">
                <option value="">Seleccione un producto</option>
                ${document.querySelector('select').innerHTML}
            </select>
            <input type="number" name="productos[${contadorProductos}][cantidad]" placeholder="Cantidad" required min="1" onchange="calcularTotal()">
        `;

        productosContainer.appendChild(nuevoItem);
        contadorProductos++;
    });
});

function calcularTotal() {
    const productoItems = document.querySelectorAll('.producto-item');
    let total = 0;

    productoItems.forEach(item => {
        const select = item.querySelector('select');
        const cantidadInput = item.querySelector('input[type="number"]');

        const precio = parseFloat(select.selectedOptions[0]?.getAttribute('data-precio')) || 0;
        const cantidad = parseInt(cantidadInput.value) || 0;

        total += precio * cantidad;
    });

    document.getElementById('total-venta').textContent = `Total: $${total.toFixed(2)}`;
}

