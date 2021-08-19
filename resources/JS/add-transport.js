const form = document.getElementById("add-ride");
const from = document.getElementById("from");
const where = document.getElementById("to");
const date = document.getElementById("date");
const time = document.getElementById("time");
const seats = document.getElementById("seats");
// const date = document.getElementById("price");
// const error = document.getElementById("error");


form.addEventListener('submit', (e) => {
    let array = [];
    if (from.value === '' || from.value == null) {
        array.push(1);
        document.getElementById("from").classList.add('validationfalse');
    }

    if (where.value === '' || where.value == null) {
        array.push(2);
        document.getElementById("to").classList.add('validationfalse');
    }

    if (date.value === '' || price.value == null) {
        array.push(3);
        document.getElementById("date").classList.add('validationfalse');
    }

    if (time.value === '' || time.value == null) {
        array.push(4);
        document.getElementById("time").classList.add('validationfalse');
    }

    if (seats.value === '' || seats.value == null || seats.value === 0 || seats.value < 1) {
        array.push(5);
        document.getElementById("seats").classList.add('validationfalse');
    }

    // if (date.value === '' || price.value == null) {
    //     array.push(3);
    //     document.getElementById("date").classList.add('validationfalse');
    // }

    if (array.length > 0) {
        e.preventDefault();
    }
});