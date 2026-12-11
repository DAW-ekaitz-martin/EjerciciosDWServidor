'use strict';

const boton = document.getElementById('enviar');
const form = document.getElementById('form');
const inputNombre = document.getElementById('nombre');
const inputFundacion = document.getElementById('fundacion');
const inputSocios = document.getElementById('socios');
const inputCiudad = document.getElementById('ciudad');
const pCreacion = document.getElementById('idCreacion');



boton.addEventListener('click', async (evento) => {
    evento.preventDefault();

    const nombre = inputNombre.value;
    const fundacion = inputFundacion.value;
    const socios = inputSocios.value;
    const ciudad = inputCiudad.value;

    const r = await fetch('./insertar_equipo.php', {
        method: 'POST',
        headers : {'Content-Type': 'application/json; utf-8'},
        body: {
            'nombre':nombre,
            'fundacion': fundacion,
            'socios': socios,
            'ciudad' : ciudad
        },
    })

    if(!r.ok) {
        throw new Error('Solicitud fallida');
    }
    const cuerpo = await r.json();
    pCreacion.textContent(cuerpo.id);

})
