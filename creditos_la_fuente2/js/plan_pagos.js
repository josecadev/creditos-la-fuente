const productoSelect = document.getElementById('producto');
const planSelect = document.getElementById('plan');
const preview = document.getElementById('preview');

function mostrarResumen() {
    const productoOption = productoSelect.options[productoSelect.selectedIndex];
    const precioProducto = parseFloat(productoOption.dataset.precio || 0);

    const planOption = planSelect.value.split('-'); // "meses-interes"
    const meses = parseInt(planOption[0]);
    const interes = parseInt(planOption[1]);

    if (!precioProducto || !meses || !interes) {
        preview.innerHTML = '';
        return;
    }

    const totalConInteres = precioProducto + (precioProducto * (interes / 100));
    const montoCuota = (totalConInteres / meses).toFixed(2);

    preview.innerHTML = `
        <h4>Resumen del Plan:</h4>
        <p>Precio Producto: $${precioProducto}</p>
        <p>Interés aplicado: ${interes}%</p>
        <p>Total a financiar: $${totalConInteres.toFixed(2)}</p>
        <p>Cuotas: ${meses} x $${montoCuota} cada mes</p>
    `;
}

productoSelect.addEventListener('change', mostrarResumen);
planSelect.addEventListener('change', mostrarResumen);

