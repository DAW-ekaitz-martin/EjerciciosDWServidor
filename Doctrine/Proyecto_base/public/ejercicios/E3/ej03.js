'use strict'

const boton = document.getElementById('buscar');
const inputId = document.getElementById('id');
const inputCiudad = document.getElementById('ciudad');
const pInfo = document.getElementById('info');
const ulInfoEquipo = document.getElementById('infoEquipo');

boton.addEventListener('click', async (evento)=> {
    evento.preventDefault();

    const ciudadAcambiar = inputCiudad.value;
    const idAbuscar = inputId.value;

    const r = await fetch('../api/cambiarCiudad.php', {
        method : 'POST',
        headers : {'Content-Type': 'application/json'},
        body : JSON.stringify({
            'id': idAbuscar,
            'ciudad' : ciudadAcambiar,
        })
    });
    if(!r.ok) {
        throw new Error('La petición de modificar la ciudad falló');
    }
    const cuerpo = await r.json();
    if(cuerpo.codigo === 200) {
        const parametro = new URLSearchParams({id:idAbuscar});
        const getEquipo = await fetch(`../api/cambiarCiudad.php?${parametro}`);
        //recibir contenido del php y mostrarlo.
    }
    

})