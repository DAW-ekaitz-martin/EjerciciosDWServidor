'use strict';

const boton = document.getElementById('enviar');
const form = document.getElementById('form');
const inputNombre = document.getElementById('nombre');
const inputFundacion = document.getElementById('fundacion');
const inputSocios = document.getElementById('socios');
const inputCiudad = document.getElementById('ciudad');
const pCreacion = document.getElementById('idCreacion');
const pInfo = document.getElementById('info');


boton.addEventListener('click', async (evento) => {
    evento.preventDefault();

    try {
        const nombre = inputNombre.value;
        const fundacion = inputFundacion.value;
        const socios = inputSocios.value;
        const ciudad = inputCiudad.value;

        const r = await fetch('../api/insertar_equipo.php', {
            method: 'POST',
            headers : {'Content-Type': 'application/json; utf-8'},
            
            body: JSON.stringify({
                'nombre': nombre,
                'fundacion': fundacion,
                'socios': socios,
                'ciudad': ciudad
            }),
        })

        if(!r.ok) {
            throw new Error('Solicitud fallida');
        }
        const cuerpo = await r.json();
        pCreacion.textContent= `El id del nuevo equipo añadido es : ${cuerpo.id}`;
    } catch (error) {
        pInfo.textContent = error;
    }
    

})
