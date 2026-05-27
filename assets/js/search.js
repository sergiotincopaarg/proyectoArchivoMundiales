function obtenerXHR() {
    if (window.XMLHttpRequest) {
        return new XMLHttpRequest();
    }

    return new ActiveXObject('Microsoft.XMLHTTP');
}

function renderMundiales(resultados) {
    var contenedor = document.getElementById('search-results');

    if (!contenedor) {
        return;
    }

    if (resultados.length === 0) {
        contenedor.innerHTML = '<p>No se encontraron mundiales para esa búsqueda.</p>';
        return;
    }

    var html = '';

    resultados.forEach(function (mundial) {
        html += '<div class="search-item">';
        html += '<strong>' + escaparHTML(mundial.anio) + ' - ' + escaparHTML(mundial.sede) + '</strong>';
        html += '<span>Campeón: ' + escaparHTML(mundial.campeon) + '</span>';
        html += '<span>Resultado: ' + escaparHTML(mundial.resultado_final) + '</span>';
        html += '</div>';
    });

    contenedor.innerHTML = html;
}

function escaparHTML(valor) {
    return String(valor)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function buscarMundiales(termino) {
    var contenedor = document.getElementById('search-results');
    var peticion = obtenerXHR();
    var url = 'index.php?seccion=buscar-mundiales&q=' + encodeURIComponent(termino);

    peticion.open('GET', url, true);
    peticion.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    peticion.onreadystatechange = function () {
        if (peticion.readyState === 4) {
            if (peticion.status === 200) {
                var respuesta = JSON.parse(peticion.responseText);
                renderMundiales(respuesta.resultados);
            } else if (contenedor) {
                contenedor.innerHTML = '<p>No se pudo realizar la búsqueda.</p>';
            }
        }
    };

    peticion.send();
}

document.addEventListener('DOMContentLoaded', function () {
    var buscador = document.getElementById('search-input');

    if (!buscador) {
        return;
    }

    buscador.addEventListener('keyup', function () {
        var termino = buscador.value.trim();

        if (termino.length < 2) {
            document.getElementById('search-results').innerHTML = '<p>Escriba al menos dos caracteres.</p>';
            return;
        }

        buscarMundiales(termino);
    });
});
