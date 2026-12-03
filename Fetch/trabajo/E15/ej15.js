"use strict";
const boton = document.getElementById('nueva');
const pEstado = document.getElementById('estado');
const lista = document.getElementById('info');
const form = document.getElementById('form');
const pError = document.getElementById('error-titulo');
const inputTitulo = document.getElementById('titulo');

boton.addEventListener('click', async (evento) => {
    try {
        evento.preventDefault();
        let creacionPendiente = false;
        boton.disabled = true;
        pEstado.textContent = "Cargando...";
        lista.textContent = "";
        const titulo = inputTitulo.value;
        if(!creacionPendiente) {
            creacionPendiente = true;
            const aniadir = await fetch('../api/tareas.php', {
                method : "POST",
                headers: {'Content-Type': 'application/json'},
                body : JSON.stringify({
                    'titulo' : titulo,
                })
            });
            if(!aniadir.ok) {
                pError.textContent = contenido.error.mensaje;
            } else {
                const r = await fetch('../api/tareas.php',{
                    method : "GET",
                    headers: {'Content-Type': 'application/json'},
                });
                if(!r.ok) {
                    pError.textContent = "Solicitud GET fallida"
                }
                const contenido = await r.json();
                if(contenido.tareas.length > 0) {
                    for(const tarea of contenido.tareas) {
                        const nuevaLinea = document.createElement('li');
                        nuevaLinea.textContent = `Id: ${tarea.id}, titulo: ${tarea.titulo}`;
                        lista.appendChild(nuevaLinea);
                    }
                    pError.textContent = "";
                } else {
                    pError.textContent = "La lista está vacía";
                }
            }
        } else {
            pError.textContent = 'Operación en curso';
        }
        
    } catch (error) {
        pError.textContent = 'Ha ocurrido un error, ha saltado el catch';
    } finally {
        pEstado.textContent = "";
        boton.disabled = false;
        creacionPendiente = false;
    }
    
})