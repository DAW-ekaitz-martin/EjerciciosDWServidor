"use strict";
const boton = document.getElementById("buscar");
const estado = document.getElementById("estado");
const lista = document.getElementById("lista");
const input = document.getElementById("q");
let contadorTotal = 0;

async function llamar() {
    estado.textContent = 'Cargando...';
    contadorTotal++;
    const numPeticion = contadorTotal;
    try {
        const nombre = input.value;
        const  parametro = new URLSearchParams({q:nombre});
        const r = await fetch(`../api/busqueda-lenta.php?${parametro}`);

        if(!r.ok) {throw new Error("Solicitud fallida")};
        const cuerpo = await r.json();
        if(contadorTotal === numPeticion) {
            if(cuerpo.datos.length > 0) {
                lista.replaceChildren();
                for(const alumno of cuerpo.datos) {
                    const li = document.createElement("li");
                    li.textContent = alumno.nombre;
                    lista.append(li);
                }
                estado.textContent = '';
            } else {
                estado.textContent = 'No hay coincidencias';
                lista.textContent = "";
            }
        }
    } catch (error) {
        if(contadorTotal === numPeticion) {
            estado.textContent = error;
        }
    }
    
}

/*async function llamar() {
    boton.disabled = true;
    estado.textContent = 'Cargando...';
    try {
        const r = await fetch('../api/alumnos.php');
        if(!r.ok) throw new Error("No se pudo pedir el saludo");
        const cuerpo = await r.json();
        lista.replaceChildren();
        for(alumno of cuerpo.datos) {
            const li = document.createElement("li");
            li.textContent = alumno.nombre;
            lista.append(li);
        }
        
        estado.textContent = '';
    } catch (error) {
        estado.textContent = error;
    }finally {
        boton.disabled = false;
    } 
}*/
boton.addEventListener("click", llamar);
