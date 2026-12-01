"use strict";
const formulario = document.getElementById("formulario");
const inputNombre = document.getElementById("nombre");
const inputEmail = document.getElementById("email");
const parrafo = document.getElementById("estado");
const boton = document.getElementById("enviar");
const lista = document.getElementById('info');
const errorNombre = document.getElementById('errorNombre');
const errorEmail = document.getElementById('errorEmail');



/*De esta manera lo haría si el botón del formulario no fuese de tipo submit.
async function enviar() {}
boton.addEventListener("click", enviar);*/
//Si el botón del form es type=submit, tengo que poner el addEventListener al formulario y hacer que el evento(el submit) no se ejecute:
formulario.addEventListener("submit", async(evento) => {
    evento.preventDefault();
    parrafo.textContent = "";
    errorNombre.textContent = "";
    errorEmail.textContent = "";
    lista.textContent = "";

    //Coger los valores de los inputs
    const nombre = inputNombre.value;
    const email = inputEmail.value;
    const r = await fetch('../api/eco-json.php', {
        method:'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            'nombre':nombre,
            'email':email,
        }),
    });
    const contenido =  await r.json();
    if(!r.ok){
        parrafo.textContent = contenido.error.mensaje;
        if(contenido.error.campos.nombre) {
            if(contenido.error.campos.email) {
                errorEmail.textContent = contenido.error.campos.email;
            }
            errorNombre.textContent = contenido.error.campos.nombre;
        } else {
            errorEmail.textContent = contenido.error.campos.email;
        }
    } 
    else {
            const nuevoLi = document.createElement("li");
            nuevoLi.textContent = contenido.nombre;
            const nuevoLi2 = document.createElement("li");
            nuevoLi2.textContent = contenido.email;

            lista.appendChild(nuevoLi);
            lista.appendChild(nuevoLi2);
    };
});