document.addEventListener('DOMContentLoaded', function () {
    const seccion = document.querySelector('.seccion');
    const sinopsis = seccion.querySelector('.sin');

    sinopsis.style.display = 'none';

    seccion.addEventListener('mouseover', function () {
        sinopsis.style.display = 'block';
    });

    seccion.addEventListener('mouseout', function () {
        sinopsis.style.display = 'none';
    });
});
