document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('#formEmpresa');
    if (!formulario) return;

    formulario.addEventListener('submit', (evento) => {
        const requeridos = ['nombre', 'nit', 'correo', 'telefono', 'direccion'];
        for (const campo of requeridos) {
            const input = formulario.elements[campo];
            if (!input.value.trim()) {
                evento.preventDefault();
                alert(`El campo ${campo} es obligatorio.`);
                input.focus();
                return;
            }
        }

        const correo = formulario.elements.correo.value.trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
            evento.preventDefault();
            alert('Ingrese un correo electrónico válido.');
            formulario.elements.correo.focus();
        }
    });
});
