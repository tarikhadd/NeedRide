var toast = document.getElementById('toast');
var toast2 = document.getElementById('toast-2');
var dissmiss = document.getElementById('dismiss');
var dismiss2 = document.getElementById('dismiss-2');

dismiss.addEventListener('click', () => {
    toast.classList.add('hide');
    setTimeout(() => {
        toast2.classList.remove('hide');
        toast2.classList.add('show');
    }, 1000)
   
});


setTimeout(() => {
    toast.classList.remove('hide');
    toast.classList.add('show');
}, 2000)

dismiss2.addEventListener('click', () => {
    toast2.classList.add('hide');
})

