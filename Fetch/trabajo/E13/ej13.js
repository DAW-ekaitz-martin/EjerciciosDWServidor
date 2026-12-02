"use strict";
const boton = document.getElementById('consultar');
const pEstado = document.getElementById('estado');
const lista = document.getElementById('info');

boton.addEventListener('click', async () => {
    pEstado.textContent = "";
    lista.textContent = "";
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
    
})