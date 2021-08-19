const form = document.getElementById("register");
const email = document.getElementById("email");
const name = document.getElementById("name");
const surname = document.getElementById("surname");
const age = document.getElementById("age");
const city = document.getElementById("city");
const pass = document.getElementById("pass");


form.addEventListener('submit', (e) => {
    let array = [];
    if (pass.value === '' || pass.value == null) {
        array.push(1);
        document.getElementById("pass").classList.add('validationfalse');
        document.getElementById("passerror").innerHTML = 'Unesite željeni password.';
    }

    if (email.value === '' || email.value == null) {
        array.push(2);
        document.getElementById("email").classList.add('validationfalse');
        document.getElementById("emailerror").innerHTML= 'Unesite željeni email.';
    }
    
    if (name.value === '' || name.value == null) {
        array.push(3);
        document.getElementById("name").classList.add('validationfalse');
        document.getElementById("errorname").innerHTML= 'Unesite vaše ime.';
    }

    if (surname.value === '' || surname.value == null) {
        array.push(4);
        document.getElementById("surname").classList.add('validationfalse');
        document.getElementById("errorsurname").innerHTML= 'Unesite vaše prezime.';
    }

    if (age.value === '' || age.value == null) {
        array.push(5);
        document.getElementById("age").classList.add('validationfalse');
        document.getElementById("errorage").innerHTML= 'Unesite vaše godine.'
    }

    if (city.value === '' || city.value == null) {
        array.push(6);
        document.getElementById("city").classList.add('validationfalse');
        document.getElementById("cityerror").innerHTML= 'Unesite grad odakle dolazite.';
    }

    if (pass.value.length < 6) {
        array.push(7);
        document.getElementById("pass").classList.add('validationfalse');
        document.getElementById("passerror").innerHTML = 'Lozinka mora imati najmanje 6 karaktera';
    }


    if (array.length > 0) {
        e.preventDefault();
    }
});