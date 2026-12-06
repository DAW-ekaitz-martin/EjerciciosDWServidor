"use strict";
const botonConsultar = document.getElementById('consultar');
const formNueva = document.getElementById('form');

const pEstado = document.getElementById("estado");
const listaTareas = document.getElementById("lista");
const pTituloTarea = document.getElementById("tituloTarea");

botonConsultar.addEventListener('click', async ()=> {
    listaTareas.textContent = '';
    pEstado.textContent = "Cargando...";
    try {
        const r = await fetch('../api/proyectoFinal.php', {
            method: 'GET',
        });
        if(!r.ok) {throw new Error("Peticion errónea")};
        const cuerpo = await r.json();
        if(cuerpo.tareas.length > 0) {
            for(const tarea of cuerpo.tareas) {
                const nuevoLi = document.createElement('li');
                nuevoLi.textContent = `Id ${tarea['id']} => ${tarea['titulo']}`;
                listaTareas.appendChild(nuevoLi);
            }
            pEstado.textContent = '';
        } else {
            pEstado.textContent = 'La lista está vacía';
        }

    } catch (error) {
        pEstado.textContent = error;
    }
});

formNueva.addEventListener('submit', async (evento)=> {
    evento.preventDefault();
    pEstado.textContent = "Cargando...";
    const tituloTarea = pTituloTarea.value;
    try {
        const r = await fetch('../api/proyectoFinal.php', {
            method : 'POST',
            headers : {'Content-Type' : 'application/json'},
            body : JSON.stringify({
                'titulo' : tituloTarea, 
            }),
        })
        const cuerpoR = await r.json();
        if(!r.ok) {
            throw new Error(cuerpoR.error.mensaje);
        };
        const r2 = await fetch('../api/proyectoFinal.php', {
            method: 'GET',
        });
        if(!r2.ok) {throw new Error(cuerpoR.error.mensaje)};
        const cuerpo = await r2.json();
        if(cuerpo.tareas.length > 0) {
            listaTareas.textContent = '';
            for(const tarea of cuerpo.tareas) {
                const nuevoLi = document.createElement('li');
                nuevoLi.textContent = `Id ${tarea['id']} => ${tarea['titulo']}`;
                listaTareas.appendChild(nuevoLi);
            }
            pEstado.textContent = "";
        }
    } catch (error) {
        pEstado.textContent = error;
    }
});

    