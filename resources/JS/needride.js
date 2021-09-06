
let from = document.getElementById("from");
let where = document.getElementById("where");
let date = document.getElementById("date");
let form = document.getElementById("form");

form.addEventListener('submit',(e) => {

    if(from.value === '' || where.value === '' || date.value === '')
    {
         e.preventDefault();
    }
   })