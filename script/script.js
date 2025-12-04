
const OPEN = document.getElementById('open');
const OPEN_IMG = document.getElementById('open-close');
const ANS_1 = document.getElementById('answer1');
OPEN.addEventListener('click', function(){
    if(OPEN_IMG.classList.contains('open-img')) {
        OPEN_IMG.classList.replace('open-img', 'close-img');
        ANS_1.classList.replace('hide', 'answer');
    } else {
        OPEN_IMG.classList.replace('close-img', 'open-img');
        ANS_1.classList.replace('answer', 'hide');
    }   
})
const OPEN2 = document.getElementById('open2');
const ANS_2 = document.getElementById('answer2');
const OPEN_IMG2 = document.getElementById('open-close2');
OPEN2.addEventListener('click', function () {
    if (OPEN_IMG2.classList.contains('open-img')) {
        OPEN_IMG2.classList.replace('open-img', 'close-img');
        ANS_2.classList.replace('hide', 'answer');
    } else {
        OPEN_IMG2.classList.replace('close-img', 'open-img');
        ANS_2.classList.replace('answer', 'hide');
    }
})

const NEXT_BUTTON = document.querySelector('.survey-button');
const STEP = document.getElementById('step');
const S1 = document.getElementById('s1');
const S2 = document.getElementById('s2');
const S3 = document.getElementById('s3');
const S4 = document.getElementById('s4');
const S5 = document.getElementById('s5');
let page = 1;
function nextStep(){
    IsPage();
    if(page <= 3){
        page++;
        STEP.textContent = page;
    }

    switch(page){
        case 2:
            S3.classList.add('hide')
            S4.classList.remove('hide')
            break;
        case 3:
            S4.classList.add('hide')
            S5.classList.remove('hide')
            break;
        case 4:
            S1.classList.add('hide');
            S2.classList.remove('hide');
    }
}

// document.getElementById('next-step').addEventListener('click', function(){
//     const SURVEY_INPUT = document.getElementById('survey-input');
//     const ERROR_5 = document.getElementById('error5');

//     ERROR_5.textContent = '';

//     if(SURVEY_INPUT === ''){
//         ERROR_5.textContent = 'Введите текст';
//     }
// })


document.getElementById('activeForm').addEventListener('submit', function(event){
    const USER_NAME = document.getElementById('username1').value.trim();
    const EMAIL = document.getElementById('email').value.trim();
    const ERROR_1 = document.getElementById('error1');
    const ERROR_2 = document.getElementById('error2');
    const INPUT = document.querySelectorAll('.survey-ready-input')

    ERROR_1.textContent = '';
    ERROR_2.textContent = '';
    
    if(USER_NAME === ''){
        INPUT.forEach(el => {
            el.style.margin = "0px";
        });
        ERROR_1.textContent = 'Введите имя';
        if (EMAIL === '') {
            ERROR_2.textContent = 'Введите почту';
            event.preventDefault();
            return;
        }
        event.preventDefault();
        return;
    }
    if (EMAIL === '') {
        ERROR_2.textContent = 'Введите почту';
        event.preventDefault();
        return;
    }
})

document.getElementById('activeForm2').addEventListener('submit', function (event) {
    const USER_NAME = document.getElementById('username2').value.trim();
    const TEL = document.getElementById('tel').value.trim();
    const ERROR_3 = document.getElementById('error3');
    const ERROR_4 = document.getElementById('error4');

    ERROR_3.textContent = '';
    ERROR_4.textContent = '';

    let hasErrors = false;

    if (USER_NAME === '') {
        ERROR_3.textContent = 'Введите имя';
        hasErrors = true;
    }


    if (TEL === '') {
        ERROR_4.textContent = 'Введите номер телефона';
        hasErrors = true;
    }

    if(hasErrors){
        event.preventDefault();
    }
})

const PREVIOUS_BUTTON = document.getElementById('previous-button')
function IsPage(){
    if(page !== 1){
        PREVIOUS_BUTTON.classList.remove('hide')
    } else{
        PREVIOUS_BUTTON.classList.toggle('hide')
    }
}

const ERROR_5 = document.getElementById('error5') 
const NEXT_STEP = document.getElementById('next-step');
NEXT_STEP.addEventListener('click', function(){
    const CHECKBOXES = document.querySelectorAll('input[name^="choice"]'); 
    const CHECKBOXES2 = document.querySelectorAll('input[name^="schoice"]'); 
    const TEXT = document.querySelectorAll('input[name="message"]');
    const hasText = TEXT.length > 0 && TEXT[0].value.trim() !== "";
    let isChecked = false;
    let isChecked2 = false;
    const ERROR_NEXT = document.getElementById("errorNext");
    function isCHECKED(){
        CHECKBOXES.forEach(choice => {
            if(choice.checked !== false){
                isChecked = true;
            }
        });
    }
    function isCHECKED2(){
        CHECKBOXES2.forEach(choice => {
            if(choice.checked !== false){
                isChecked2 = true;
            }
        });
    }
    ERROR_NEXT.textContent = "";
    if(page === 1){
        isCHECKED();
        if(isChecked === false){
            NEXT_STEP.classList.toggle('next-step-disabled');
            setTimeout(() => {
                NEXT_STEP.classList.remove('next-step-disabled');
            }, 100)
            ERROR_NEXT.textContent = "Сделайте выбор";
        }
        else{
            nextStep()
        }
    }else if(page === 2){
        isCHECKED2();
        if(isChecked2 === false){
            NEXT_STEP.classList.toggle('next-step-disabled');
            setTimeout(() => {
                NEXT_STEP.classList.remove('next-step-disabled');
            }, 100);
            ERROR_NEXT.textContent = "Сделайте выбор";
        }
        else{
            nextStep()
        }
    }
    else{
        if(!hasText){
            NEXT_STEP.classList.toggle('next-step-disabled');
            setTimeout(() => {
                NEXT_STEP.classList.remove('next-step-disabled');
            }, 100);
            ERROR_5.classList.remove('hide');
        }
        else{
            nextStep()
        }
    }
})

document.getElementById('previous-button').addEventListener('click', function(){
    if(page!=1){
        function Minus_Step(){
            page-=1;
            STEP.textContent = page;
        }
    
        switch(page){
            case 2:
                S3.classList.remove('hide');
                S4.classList.toggle('hide');
                Minus_Step();
                PREVIOUS_BUTTON.classList.toggle('hide')
                break;
            case 3:
                S4.classList.remove('hide')
                S5.classList.toggle('hide')
                Minus_Step();
                break;
            case 4:
                S1.classList.add('hide');
                S2.classList.remove('hide');
        }
    }
})

const OPEN_MODAL = document.getElementById('open-modal');
const MODAL = document.getElementById('modal');
const BODY = document.body;

OPEN_MODAL.addEventListener('click', function(){
    // const DATA = data-this.id;
    // DATA.classList.replace('hide', 'flex');
    MODAL.classList.replace('hide', 'flex');
    BODY.classList.toggle('overflow');
})

document.getElementById('close-modal').addEventListener('click', function(){
    MODAL.classList.replace('flex', 'hide');
    BODY.classList.remove('overflow');
})
document.getElementById('close-modal-mobile').addEventListener('click', function(){
    MODAL.classList.replace('flex', 'hide');
    BODY.classList.remove('overflow');
})

const ORDER_MODAL = document.getElementById('order-modal');
document.getElementById('basket').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('hide', 'flex');
    BODY.classList.toggle('overflow');
})

document.getElementById('make_order').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('hide', 'flex');
})


document.getElementById('basket1').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('hide', 'flex');
    BODY.classList.toggle('overflow');
})


document.getElementById('close-order-modal').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('flex', 'hide');
    BODY.classList.remove('overflow');
})

const MAKE_MODAL_ORDER = document.getElementById('make-order-modal');
document.getElementById('make-order').addEventListener('click', function(){
    MAKE_MODAL_ORDER.classList.replace('hide', 'flex');
})

document.getElementById('close-make-order').addEventListener('click', function(){
    MAKE_MODAL_ORDER.classList.replace('flex', 'hide');
    BODY.classList.remove('overflow');
})

document.getElementById('make-order-send').addEventListener('submit', function(event){
    const ERRORS = document.querySelectorAll('.error_inp');
    const INPUT = document.querySelectorAll('.make-order-form-input');
    let hasErrors = false;

    ERRORS.forEach(err => {
        err.textContent = "";
    });

    INPUT.forEach((inp, index) => {
        if (inp.value.trim() === ""){
            hasErrors = true;
            ERRORS[index].textContent = 'Обязательно для заполнения';
            inp.style.border = "1px solid red";
            inp.style.margin = "0px";
        } else {
            inp.style.border = "1px solid #ccc";
            inp.style.margin = "0px 0px 10px 0px";
        }
    });
    
    if(hasErrors){
        event.preventDefault();
    }
});

document.getElementById('make-order-down').addEventListener('click', function(){
    const MAKE_MODAL_ORDER_LIST = document.getElementById('make-order-sneakers-list');
    if (MAKE_MODAL_ORDER_LIST.classList.contains('flex')){
        MAKE_MODAL_ORDER_LIST.classList.replace('flex', 'hide');   
        document.getElementById('make-order-down').classList.toggle('transform-img')
    }
    else{
        MAKE_MODAL_ORDER_LIST.classList.replace('hide', 'flex');
        document.getElementById('make-order-down').classList.remove('transform-img')
    }
});

const BURGER_LIST = document.getElementById('burger-list')
document.getElementById("burger").addEventListener('click', function(){
    BURGER_LIST.classList.toggle('burger-list');
});

//input-range
const minRange = document.getElementById('range-min');
const maxRange = document.getElementById('range-max');
const minPrice = document.getElementById('min-price');
const maxPrice = document.getElementById('max-price');
function InputRange() {
    let minVal = parseInt(minRange.value);
    let maxVal = parseInt(maxRange.value);
    
    if (minVal >= maxVal && minVal != 0) {
        minVal = maxVal - 1;
        minRange.value = minVal;
    }
    
    minPrice.value = formatPrice(minVal);
    maxPrice.value = formatPrice(maxVal);
}

function InputText() {
    let minVal = parseInt(minPrice.value);
    let maxVal = parseInt(maxPrice.value);

    if (minVal < 0){
        minVal = 0;
        minPrice.value = minVal;
    }
    if (minVal > 100000){
        minVal = 100000;
        minPrice.value = minVal;
    }

    if (maxVal < 0){
        maxVal = 0;
        maxPrice.value = maxVal;
    }

    if (maxVal > 100000){
        maxVal = 100000;
        maxPrice.value = maxVal;
    }
    
    if (minVal >= maxVal && minVal != 0) {
        minVal = maxVal - 1;
        minPrice.value = formatPrice(minVal);
    }
    
    minRange.value = minVal;
    maxRange.value = maxVal;
}

function formatPrice(price) {
    return price.toString();
}

minRange.addEventListener('input', InputRange);
maxRange.addEventListener('input', InputRange);

minPrice.addEventListener('input', InputText);
maxPrice.addEventListener('change', InputText);
maxPrice.addEventListener('blur', function() {
    this.value = formatPrice(parseInt(this.value));
});

InputRange();

const SIZE_BOXES = document.querySelectorAll('.size-place-box');
SIZE_BOXES.forEach(box => {
    box.addEventListener('click', function() {
        this.classList.toggle('size-place-box-active');
        switch(this.getAttribute('aria-checked')){
            case "false":
                this.setAttribute('aria-checked', 'true');
                break;
             case "true":
                this.setAttribute('aria-checked', 'false');
                break;
        }
    });
});

document.getElementById('reset-checkboxes').addEventListener('click', function() {
    document.querySelectorAll('[role="checkbox"]').forEach(checkbox => {
        checkbox.setAttribute('aria-checked', "false");
        checkbox.classList.remove('size-place-box-active');
    });
});

document.getElementById('submit-matching').addEventListener('submit', function(e) {
    const selectedValues = [];
    document.querySelectorAll('.size-place-box[aria-checked="true"]').forEach(box => {
        selectedValues.push(box.getAttribute('data-value'));
    });
    
    document.getElementById('selected-sizes-input').value = selectedValues.join('|');
});