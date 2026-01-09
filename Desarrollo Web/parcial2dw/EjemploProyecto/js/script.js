document.getElementById('formEditar').addEventListener('submit', function (e) {
    const telefono = this.telefono.value.trim();
    const costo = this.costo.value;

    if (!/^[0-9+\-\s\(\)]{8,20}$/.test(telefono)) {
        alert('Por favor ingresa un número de teléfono válido (mínimo 8 caracteres).');
        e.preventDefault();
        return false;
    }

    if (costo !== '' && parseFloat(costo) < 0) {
        alert('El costo no puede ser negativo.');
        e.preventDefault();
        return false;
    }
});

document.getElementById('formReparacion').addEventListener('submit', function (e) {
    const telefono = this.telefono.value.trim();
    const costo = this.costo.value;

    if (!/^[0-9+\-\s\(\)]{8,20}$/.test(telefono)) {
        alert('Ingresa un teléfono válido');
        e.preventDefault();
        return;
    }
    if (costo && costo < 0) {
        alert('El costo no puede ser negativo');
        e.preventDefault();
    }
});