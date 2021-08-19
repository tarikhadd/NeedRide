const form = document.getElementById("login");
const email = document.getElementById("email");
const pass = document.getElementById("pass");



form.addEventListener('submit', (e) => {
    let array = [];
    if (pass.value === '' || pass.value == null) {
        array.push(1);
        document.getElementById("pass").classList.add('validationfalse');
        document.getElementById("passerror").innerHTML = 'Unesite vaš password.'
    }

    if (pass.value.length < 6) {
        array.push(3);
        document.getElementById("pass").classList.add('validationfalse');
        document.getElementById("passerror").innerHTML = 'Lozinka mora imati najmanje 6 karaktera';
    }

    if (email.value === '' || email.value == null) {
        array.push(2);
        document.getElementById("email").classList.add('validationfalse');
        document.getElementById("emailerror").innerHTML= 'Unesite vaš email.'
    }


    if (array.length > 0) {
        e.preventDefault();
    }
});