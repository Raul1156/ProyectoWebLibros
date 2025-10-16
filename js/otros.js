document.addEventListener("DOMContentLoaded", function () {
    const queryInput = document.getElementById('searchInput');

    if (queryInput) {
        queryInput.addEventListener('input', function () {
            const query = queryInput.value.toLowerCase().trim();
            filtrarLibros(query);
        });
    }

    function filtrarLibros(query) {
        limpiarResultados();

        for (let i = 0; i < libros.length; i++) {
            if (libros[i].titulo.toLowerCase().includes(query)) {
                agregarLibroAlDOM(libros[i]);
                break; // Mostrar solo el primero que coincida
            }
        }
    }

    function limpiarResultados() {
        const resultadosDiv = document.getElementById("resultados");
        while (resultadosDiv.firstChild) {
            resultadosDiv.removeChild(resultadosDiv.firstChild);
        }
    }

    function agregarLibroAlDOM(libro) {
        const resultadosDiv = document.getElementById("resultados");

        const seccionDiv = document.createElement("div");
        seccionDiv.className = "seccion";

        const img = document.createElement("img");
        img.src = libro.imagen;

        const tituloP = document.createElement("p");
        tituloP.id = "tit3";
        tituloP.textContent = libro.titulo;

        const descripcionP = document.createElement("p");
        descripcionP.textContent = libro.descripcion;

        seccionDiv.appendChild(img);
        seccionDiv.appendChild(tituloP);
        seccionDiv.appendChild(descripcionP);
        resultadosDiv.appendChild(seccionDiv);
    }

    filtrarLibros('');
});
