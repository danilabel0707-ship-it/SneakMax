document.querySelector('.admin_form').addEventListener('submit', function(event) {
    const INPUTS = document.querySelectorAll('.admin_input');
    const ERRORS = document.querySelectorAll('.error');
    let hasErrors = false;

    ERRORS.forEach(error => error.textContent = '');

    INPUTS.forEach((inp, index) => {
        if(inp.value.trim() === '') {
            hasErrors = true;
            ERRORS[index].textContent = 'Обязательно для заполнения';
            inp.style.border = "1px solid red";
            inp.style.margin = "0px";
        } else {
            inp.style.border = "1px solid #ccc";
            inp.style.margin = "0px 0px 10px 0px";
        }
    });
    
    if(hasErrors) {
        event.preventDefault();
    }
});