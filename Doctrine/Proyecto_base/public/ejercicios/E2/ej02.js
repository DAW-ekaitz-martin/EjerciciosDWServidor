'use strict'

const boton = document.getElementById('buscar');
const inputId = document.getElementById('id');
const pInfo = document.getElementById('info');
const ulInfoEquipo = document.getElementById('infoEquipo');

boton.addEventListener('click', async (evento) => {
    evento.preventDefault();
    ulInfoEquipo.textContent = '';

    try {
        const idAbuscar = inputId.value;
        const parametro = new URLSearchParams({id:idAbuscar});
        const r = await fetch('../api/buscarPorId.php?' + parametro);
        if(!r.ok) {
            throw new Error('Error al recibir la solicitud');
        }

        const cuerpo = await r.json();
            const li = document.createElement('li');
            li.textContent = `Nombre: ${cuerpo.datos['nombre']}, Ciudad: ${cuerpo.datos['ciudad']}, Fundación: ${cuerpo.datos['fundacion']}, Número de socios: ${cuerpo.datos['socios']}`;
            ulInfoEquipo.appendChild(li);
        
    } catch (error) {
        pInfo.textContent = error;
    }
    
});