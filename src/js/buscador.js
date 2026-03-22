document.addEventListener('DOMContentLoaded', function(){
    iniciarApp();
});

function iniciarApp(){
    buscadorPorFecha(); 
}

function buscadorPorFecha(){
    const inputFecha = document.querySelector('#fecha');
    inputFecha.addEventListener('input', function(e){
        const fechaSelec = e.target.value;

        window.location = `?fecha=${fechaSelec}`;
    });
}
