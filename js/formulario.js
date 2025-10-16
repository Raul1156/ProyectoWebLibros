document.addEventListener('DOMContentLoaded', function () {
    const tituloInput = document.querySelector('input[name="titulo"]');
    const editorialInput = document.querySelector('input[name="editorial"]');
    const autorInput = document.querySelector('input[name="autor"]');
    const sinopsisInput = document.querySelector('textarea[name="sinopsis"]');
    const formulario = document.querySelector('#formulario');

    function validar(input, condicion, mensajeError) {
        input.setCustomValidity('');
        if (condicion) {
            input.setCustomValidity(mensajeError);
            input.classList.add('error');
        } else {
            input.classList.remove('error');
        }
    }

    function validarFormulario() {
        const tituloVacio = tituloInput.value.trim() === '';
        const editorialVacia = editorialInput.value.trim() === '';
        const autorVacio = autorInput.value.trim() === '';
        const sinopsisLength = sinopsisInput.value.trim().length;
        const sinopsisInvalida = sinopsisLength < 100 || sinopsisLength > 500;

        validar(tituloInput, tituloVacio, 'El título no puede estar vacío');
        validar(editorialInput, editorialVacia, 'La editorial no puede estar vacía');
        validar(autorInput, autorVacio, 'El autor no puede estar vacío');
        validar(sinopsisInput, sinopsisInvalida, 'La sinopsis debe tener entre 100 y 500 caracteres');

        return !(tituloVacio || editorialVacia || autorVacio || sinopsisInvalida);
    }

    
    tituloInput.addEventListener('input', () => {
        validar(tituloInput, tituloInput.value.trim() === '', 'El título no puede estar vacío');
    });

    editorialInput.addEventListener('input', () => {
        validar(editorialInput, editorialInput.value.trim() === '', 'La editorial no puede estar vacía');
    });

    autorInput.addEventListener('input', () => {
        validar(autorInput, autorInput.value.trim() === '', 'El autor no puede estar vacío');
    });

    sinopsisInput.addEventListener('input', () => {
        const len = sinopsisInput.value.trim().length;
        validar(sinopsisInput, len < 100 || len > 500, 'La sinopsis debe tener entre 100 y 500 caracteres');
    });

   
    formulario.addEventListener('submit', function (event) {
        if (!validarFormulario()) {
            event.preventDefault(); 
        }
    });
});
