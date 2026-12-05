
const OPEN = document.getElementById('open');
const OPEN_IMG = document.getElementById('open-close');
const ANS_1 = document.getElementById('answer1');
OPEN.addEventListener('click', function(){
    if(OPEN_IMG.classList.contains('faq__icon--open')) {
        OPEN_IMG.classList.replace('faq__icon--open', 'faq__icon--closed');
        ANS_1.classList.replace('display--hidden', 'faq__answer--visible');
    } else {
        OPEN_IMG.classList.replace('faq__icon--closed', 'faq__icon--open');
        ANS_1.classList.replace('faq__answer--visible', 'display--hidden');
    }   
})
const OPEN2 = document.getElementById('open2');
const ANS_2 = document.getElementById('answer2');
const OPEN_IMG2 = document.getElementById('open-close2');
OPEN2.addEventListener('click', function () {
    if (OPEN_IMG2.classList.contains('faq__icon--open')) {
        OPEN_IMG2.classList.replace('faq__icon--open', 'faq__icon--closed');
        ANS_2.classList.replace('display--hidden', 'faq__answer--visible');
    } else {
        OPEN_IMG2.classList.replace('faq__icon--closed', 'faq__icon--open');
        ANS_2.classList.replace('faq__answer--visible', 'display--hidden');
    }
})

const NEXT_BUTTON = document.querySelector('.survey__next');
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
            S3.classList.add('display--hidden')
            S4.classList.remove('display--hidden')
            break;
        case 3:
            S4.classList.add('display--hidden')
            S5.classList.remove('display--hidden')
            break;
        case 4:
            S1.classList.add('display--hidden');
            S2.classList.remove('display--hidden');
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
    const INPUT = document.querySelectorAll('.survey__result-input')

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
        PREVIOUS_BUTTON.classList.remove('display--hidden')
    } else{
        PREVIOUS_BUTTON.classList.toggle('display--hidden')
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
            NEXT_STEP.classList.toggle('survey__next--invalid');
            setTimeout(() => {
                NEXT_STEP.classList.remove('survey__next--invalid');
            }, 100)
            ERROR_NEXT.textContent = "Сделайте выбор";
        }
        else{
            nextStep()
        }
    }else if(page === 2){
        isCHECKED2();
        if(isChecked2 === false){
            NEXT_STEP.classList.toggle('survey__next--invalid');
            setTimeout(() => {
                NEXT_STEP.classList.remove('survey__next--invalid');
            }, 100);
            ERROR_NEXT.textContent = "Сделайте выбор";
        }
        else{
            nextStep()
        }
    }
    else{
        if(!hasText){
            NEXT_STEP.classList.toggle('survey__next--invalid');
            setTimeout(() => {
                NEXT_STEP.classList.remove('survey__next--invalid');
            }, 100);
            ERROR_5.classList.remove('display--hidden');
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
                S3.classList.remove('display--hidden');
                S4.classList.toggle('display--hidden');
                Minus_Step();
                PREVIOUS_BUTTON.classList.toggle('display--hidden')
                break;
            case 3:
                S4.classList.remove('display--hidden')
                S5.classList.toggle('display--hidden')
                Minus_Step();
                break;
            case 4:
                S1.classList.add('display--hidden');
                S2.classList.remove('display--hidden');
        }
    }
})

const OPEN_MODAL = document.getElementById('open-modal');
const MODAL = document.getElementById('modal');
const BODY = document.body;

OPEN_MODAL.addEventListener('click', function(){
    // const DATA = data-this.id;
    // DATA.classList.replace('display--hidden', 'display--flex');
    MODAL.classList.replace('display--hidden', 'display--flex');
    BODY.classList.toggle('page--scroll-locked');
})

document.getElementById('close-modal').addEventListener('click', function(){
    MODAL.classList.replace('display--flex', 'display--hidden');
    BODY.classList.remove('page--scroll-locked');
})
document.getElementById('close-modal-mobile').addEventListener('click', function(){
    MODAL.classList.replace('display--flex', 'display--hidden');
    BODY.classList.remove('page--scroll-locked');
})

const ORDER_MODAL = document.getElementById('order-modal');
document.getElementById('basket').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('display--hidden', 'display--flex');
    BODY.classList.toggle('page--scroll-locked');
})

document.getElementById('make_order').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('display--hidden', 'display--flex');
})


document.getElementById('basket1').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('display--hidden', 'display--flex');
    BODY.classList.toggle('page--scroll-locked');
})


document.getElementById('close-order-modal').addEventListener('click', function(){
    ORDER_MODAL.classList.replace('display--flex', 'display--hidden');
    BODY.classList.remove('page--scroll-locked');
})

const MAKE_MODAL_ORDER = document.getElementById('make-order-modal');
document.getElementById('make-order').addEventListener('click', function(){
    MAKE_MODAL_ORDER.classList.replace('display--hidden', 'display--flex');
})

document.getElementById('close-make-order').addEventListener('click', function(){
    MAKE_MODAL_ORDER.classList.replace('display--flex', 'display--hidden');
    BODY.classList.remove('page--scroll-locked');
})

document.getElementById('make-order-send').addEventListener('submit', function(event){
    const ERRORS = document.querySelectorAll('.checkout-dialog__error');
    const INPUT = document.querySelectorAll('.checkout-dialog__input');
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
    if (MAKE_MODAL_ORDER_LIST.classList.contains('display--flex')){
        MAKE_MODAL_ORDER_LIST.classList.replace('display--flex', 'display--hidden');   
        document.getElementById('make-order-down').classList.toggle('checkout-dialog__expand-icon--rotated')
    }
    else{
        MAKE_MODAL_ORDER_LIST.classList.replace('display--hidden', 'display--flex');
        document.getElementById('make-order-down').classList.remove('checkout-dialog__expand-icon--rotated')
    }
});

const BURGER_LIST = document.getElementById('burger-list')
document.getElementById("burger").addEventListener('click', function(){
    BURGER_LIST.classList.toggle('mobile-menu__list--expanded');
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

const SIZE_BOXES = document.querySelectorAll('.size-picker__option');
SIZE_BOXES.forEach(box => {
    box.addEventListener('click', function() {
        this.classList.toggle('size-picker__option--active');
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
        checkbox.classList.remove('size-picker__option--active');
    });
});

document.getElementById('submit-matching').addEventListener('submit', function(e) {
    const selectedValues = [];
    document.querySelectorAll('.size-picker__option[aria-checked="true"]').forEach(box => {
        selectedValues.push(box.getAttribute('data-value'));
    });
    
    document.getElementById('selected-sizes-input').value = selectedValues.join('|');
});