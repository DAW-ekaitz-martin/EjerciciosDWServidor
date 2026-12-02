"use strict";
const boton = document.getElementById('nueva');
const pEstado = document.getElementById('estado');
const lista = document.getElementById('info');
const form = document.getElementById('form');
const pError = document.getElementById('error-titulo');
const inputTitulo = document.getElementById('titulo');

boton.addEventListener('click', async (evento) => {
    evento.preventDefault();
    pEstado.textContent = "";
    lista.textContent = "";
    const titulo = inputTitulo.value;
    const aniadir = await fetch('../api/tareas.php', {
        method : "POST",
        headers: {'Content-Type': 'application/json'},
        body : JSON.stringify({
            'titulo' : titulo,
        })
    });
    const contenidoAniadir = await aniadir.json();
    if(!aniadir.ok) {
        pError.textContent = contenidoAniadir.error.mensaje;
    } else {
        const r = await fetch('../api/tareas.php',{
            method : "GET",
            headers: {'Content-Type': 'application/json'},
        });
        if(!r.ok) {
            pEstado.textContent = "Solicitud fallida"
        }
        const contenido = await r.json();
        if(contenido.tareas.length > 0) {
            for(const tarea of contenido.tareas) {
                const nuevaLinea = document.createElement('li');
                nuevaLinea.textContent = tarea;
                lista.appendChild(nuevaLinea);
            }
        } else {
            pEstado.textContent = "La lista está vacía";
        }
    }
})