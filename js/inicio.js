 function buscarLibro() {
        var query = document.getElementById("busqueda").value.toLowerCase().trim().replace(/\s+/g, '-');
        window.location.href = 'Proyecto3.php?query=' + query;
    }


function aparecerFiltro() {
    var filtro = document.getElementById("filterForm");

    if (filtro.style.display === "none" || filtro.style.display === "") {
        filtro.style.display = "block";
    } else {
        filtro.style.display = "none";
    }
}

function aplicarFiltro() {
    var generoSel = document.getElementById("genre").value;
    window.location.href = 'Proyecto.php?genero=' + generoSel;
}

function borrarFiltro() {
    window.location.href = 'Proyecto.php';
}
