// ===============================================
// VALIDACIONES PARA EL FORMULARIO DE FNAF PIZZERIA
// ===============================================

// --- Función principal ---
function validarFormulario() {

    // Obtener valores
    const nombre = document.querySelector('input[name="nombre"]');
    const direccion = document.querySelector('input[name="direccion"]');

    // ===== VALIDAR CAMPOS OBLIGATORIOS =====
    if (nombre.value.trim() === "") {
        alert("El nombre es obligatorio.");
        nombre.focus();
        return false;
    }

    if (direccion.value.trim() === "") {
        alert("La dirección es obligatoria.");
        direccion.focus();
        return false;
    }

    // ===== VALIDAR QUE LOS NOMBRES SOLO TENGAN LETRAS =====
    const soloLetras = /^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/;

    if (!soloLetras.test(nombre.value.trim())) {
        alert("El nombre solo puede contener letras.");
        nombre.focus();
        return false;
    }

    // ===== VALIDAR CHECKBOX + CANTIDAD =====
    const productos = [
        { check: 'jamonqueso',  cant: 'cantjamonqueso' },
        { check: 'napolitana',  cant: 'cantnapolitana' },
        { check: 'muzzarella',  cant: 'cantmuzzarella' },
        { check: 'hawaiana',    cant: 'canthawaiana' }
    ];

    let algunProducto = false;

    for (let p of productos) {
        const check = document.querySelector(`input[name="${p.check}"]`);
        const cant = document.querySelector(`input[name="${p.cant}"]`);

        if (check.checked) {
            algunProducto = true;

            if (cant.value.trim() === "") {
                alert("Debes poner cantidad del producto seleccionado.");
                cant.focus();
                return false;
            }

            if (!/^[0-9]+$/.test(cant.value.trim())) {
                alert("La cantidad debe ser un número entero.");
                cant.focus();
                return false;
            }

            if (parseInt(cant.value) <= 0) {
                alert("La cantidad debe ser mayor que 0.");
                cant.focus();
                return false;
            }
        }
    }

    // Si no marcó ningún producto
    if (!algunProducto) {
        alert("Debes seleccionar al menos un producto.");
        return false;
    }

    return true; // Todo correcto
}


// ===============================================
// ENLAZAR VALIDACIÓN AL FORMULARIO
// ===============================================
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".pedido-form");
    form.onsubmit = validarFormulario;
});