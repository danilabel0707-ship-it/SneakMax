<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakMax</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style/style.css?v=bem2">
</head>

<body>
    <header class="site-header">
        <div class="container">
            <div class="site-header__mobile-logo">SneakMax</div>
            <div class="site-header__top">
                <a href="#" class="site-logo">
                    <span class="brand-logo">SneakMax</span>
                </a>
                <nav class="site-nav">
                    <ul class="site-nav__list">
                        <li><a class="site-nav__link" href="#catalog">Каталог</a></li>
                        <li><a class="site-nav__link" href="#about">О нас</a></li>
                        <li><a class="site-nav__link" href="#survey">Подбор товара</a></li>
                        <li><a class="site-nav__link" href="#team">Наша команда</a></li>
                        <li><a class="site-nav__link" href="#">Доставка и оплата</a></li>
                        <li><a class="site-nav__link" href="#contacts">Контакты</a></li>
                        <li class="site-header__cart">
                            <a class="site-nav__link" href="#">Корзина</a>
                            <!-- <div class="site-header__cart-icon"></div> -->
                            <img id="basket" class="site-header__cart-icon" src="img/basket/basket.svg" alt="basket">
                        </li>
                    </ul>                  
                </nav>
            </div>
            <div class="mobile-menu">
                <div class="mobile-menu__top">
                    <img id="burger" class="mobile-menu__toggle-icon" src="img/burger.svg" alt="burger-menu">
                    <div class="site-header__cart">
                        <a class="site-nav__link" href="#">Корзина</a>
                        <img id="basket1" class="site-header__cart-icon" src="img/basket/basket.svg" alt="basket">
                    </div>
                </div>
                <ul id="burger-list" class="display--hidden">
                    <li><a class="site-nav__link" href="#catalog">Каталог</a></li>
                    <li><a class="site-nav__link" href="#about">О нас</a></li>
                    <li><a class="site-nav__link" href="#survey">Подбор товара</a></li>
                    <li><a class="site-nav__link" href="#team">Наша команда</a></li>
                    <li><a class="site-nav__link" href="#">Доставка и оплата</a></li>
                    <li><a class="site-nav__link" href="#contacts">Контакты</a></li>
                </ul>            
            </div>
            <hr class="site-header__divider">
        </div>
        <div id="order-modal" class="dialog-overlay display--hidden">
            <div class="cart-dialog">
                <div class="cart-dialog__close-area">
                    <img id="close-order-modal" class="dialog__close" src="img/close.svg" alt="close">
                </div>
                <div class="cart-dialog__products">
                    <div class="cart-dialog__products-list">
                        <div class="cart-dialog__product">
                            <div class="cart-dialog__product-details">
                                <img class="cart-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div class="cart-dialog__product-info">
                                    <h3 class="cart-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h3>
                                    <span class="cart-dialog__product-price">8 678 ₽</span>
                                </div>
                            </div>
                            <img class="cart-dialog__remove-icon" src="img/trash.svg" alt="trash">
                        </div>
                        <div class="cart-dialog__product">
                            <div class="cart-dialog__product-details">
                                <img class="cart-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div class="cart-dialog__product-info">
                                    <h3 class="cart-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h3>
                                    <span class="cart-dialog__product-price">8 678 ₽</span>
                                </div>
                            </div>
                            <img class="cart-dialog__remove-icon" src="img/trash.svg" alt="trash">
                        </div>
                        <div class="cart-dialog__product">
                            <div class="cart-dialog__product-details">
                                <img class="cart-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div class="cart-dialog__product-info">
                                    <h3 class="cart-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h3>
                                    <span class="cart-dialog__product-price">8 678 ₽</span>
                                </div>
                            </div>
                            <img class="cart-dialog__remove-icon" src="img/trash.svg" alt="trash">
                        </div>
                    </div>
                </div>
                <div class="cart-dialog__summary">
                    <div>
                        <h4 class="cart-dialog__total-label">Итого:</h4>
                        <span class="cart-dialog__total">25 789 ₽</span>
                    </div>
                    <button id="make-order" class="cart-dialog__checkout">Перейти в корзину</button>
                </div>
            </div>
        </div>
        <div id="make-order-modal" class="dialog-overlay display--hidden">
            <div class="checkout-dialog">
                <div class="checkout-dialog__header">
                    <h2 class="checkout-dialog__title">Оформление заказа</h2>
                    <div class="checkout-dialog__header-side">
                        <span class="checkout-dialog__number">Заказ 3456 67</span>
                        <img class="checkout-dialog__close" id="close-make-order" src="img/close.svg" alt="close">
                    </div>
                </div>
                <div class="checkout-dialog__summary">
                    <div class="checkout-dialog__summary-row">
                        <span class="checkout-dialog__summary-label">Товаров в заказе:</span>
                        <span class="checkout-dialog__summary-value">3 шт</span>
                    </div>
                    <div class="checkout-dialog__summary-row">
                        <span class="checkout-dialog__summary-label">Общая сумма заказа:</span>
                        <span class="checkout-dialog__summary-value">25 789 ₽</span>
                    </div>
                    <div class="checkout-dialog__products-heading">
                        <h3 class="checkout-dialog__products-title">Состав заказа</h3>
                        <img id="make-order-down" class="checkout-dialog__expand-icon" src="img/down.svg" alt=" down">
                    </div>
                    <div id="make-order-sneakers-list" class="checkout-dialog__products display--hidden">
                        <div class="checkout-dialog__product">
                            <div class="checkout-dialog__product-main">
                                <img class="checkout-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div>
                                    <h4 class="checkout-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h4>
                                    <span>190 789 ₽</span>
                                </div>
                            </div>
                            <span class="checkout-dialog__remove">Удалить</span>
                        </div>
                        <div class="checkout-dialog__product">
                            <div class="checkout-dialog__product-main">
                                <img class="checkout-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div>
                                    <h4 class="checkout-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h4>
                                    <span>190 789 ₽</span>
                                </div>
                            </div>
                            <span class="checkout-dialog__remove">Удалить</span>
                        </div>
                        <div class="checkout-dialog__product">
                            <div class="checkout-dialog__product-main">
                                <img class="checkout-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div>
                                    <h4 class="checkout-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h4>
                                    <span>190 789 ₽</span>
                                </div>
                            </div>
                            <span class="checkout-dialog__remove">Удалить</span>
                        </div>
                        <div class="checkout-dialog__product">
                            <div class="checkout-dialog__product-main">
                                <img class="checkout-dialog__product-image" src="img/cards/card-1.png" alt="sneakers">
                                <div>
                                    <h4 class="checkout-dialog__product-name">Женские кроссовки Puma Force 1 Shadow</h4>
                                    <span>190 789 ₽</span>
                                </div>
                            </div>
                            <span class="checkout-dialog__remove">Удалить</span>
                        </div>
                    </div>
                </div>
                <form id="make-order-send" class="checkout-dialog__form" action="">
                    <input id="make-order-username" class="checkout-dialog__input" type="text" placeholder="Ваше имя">
                    <div id="make-order-error1" class="checkout-dialog__error"></div>
                    <input id="make-order-phone" type="tel" class="checkout-dialog__input" placeholder="Номер телефона">
                    <div id="make-order-error2" class="checkout-dialog__error"></div>
                    <input id="make-order-email" class="checkout-dialog__input" type="email" placeholder="E-mail">
                    <div id="make-order-error3" class="checkout-dialog__error"></div>
                    <button class="checkout-dialog__submit" type="submit">Оформить заказ</button>
                </form>
            </div>
        </div>
    </header>
    <main>
        <section id="main-info">
            <div class="container">
                <div class="hero__content">
                    <h1 class="hero__title">Кроссовки известных брендов с доставкой по России и СНГ</h1>
                    <p class="hero__description">Мы продаем кроссовки брендов Nike, Adidas, Puma, Reebok, Converse и многие другие
                        по низким ценам</p>
                    <a href="#catalog" class="hero__cta">Перейти к покупкам</a>
                </div>
                <div class="hero__watermark">
                    <span>SneakMax</span>
                </div>
            </div>
        </section>
        <section id="catalog">
            <div class="container">
                <div class="catalog__heading">
                    <span class="catalog__title">Каталог</span>
                </div>
            </div>
            <div class="container">
                <div class="catalog">
                    <div class="catalog-filter">
                        <h3 class="catalog-filter__subtitle">Подбор <br>по параметрам</h3>
                        <form id="submit-matching" action="script/matching.php" method="POST">
                            <div class="catalog-filter__price">
                                <div class="catalog-filter__price-range">
                                    <span class="catalog-filter__range-label">Цена, руб</span>
                                    <div class="catalog-filter__price-inputs">
                                        <input type="text" name="min_price" class="catalog-filter__price-input" id="min-price" value="0">
                                        <input type="text" name="max_price" class="catalog-filter__price-input" id="max-price" value="100000">
                                    </div>
                                    <div class="catalog-filter__range-control">
                                        <div class="catalog-filter__range-track"></div>
                                        <input type="range" min="0" max="100000" value="0" class="catalog-filter__range-input" id="range-min">
                                        <input type="range" min="0" max="100000" value="100000" class="catalog-filter__range-input" id="range-max">
                                    </div>
                                </div>
                                <div class="catalog-filter__field">
                                    <span>Пол</span>
                                    <div class="catalog-filter__genders">
                                        <div class="catalog-filter__checkbox-option">
                                            <input id="male" class="catalog-filter__checkbox" type="checkbox" name="gender" value="male">
                                            <label for="male">Мужской</label>
                                        </div>
                                        <div class="catalog-filter__checkbox-option">
                                            <input class="catalog-filter__checkbox" type="checkbox" name="gender" value="women" id="female">
                                            <label for="female">Женский</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="size-picker">
                                    <span>Размер</span>
                                    <div class="size-picker__options">
                                        <div role="checkbox" aria-checked="false" data-value="35" class="size-picker__option"><span>35</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="36" class="size-picker__option"><span>36</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="37" class="size-picker__option"><span>37</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="38" class="size-picker__option"><span>38</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="39" class="size-picker__option"><span>39</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="40" class="size-picker__option"><span>40</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="41" class="size-picker__option"><span>41</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="42" class="size-picker__option"><span>42</span></div>
                                        <div role="checkbox" aria-checked="false" data-value="43" class="size-picker__option"><span>43</span></div>
                                    </div>
                                </div>
                                <input type="hidden" name="selected_sizes" id="selected-sizes-input" value="">
                                <button class="catalog-filter__apply">Применить</button>
                                <button id="reset-checkboxes" class="catalog-filter__reset" type="reset">Сбросить</button>
                            </div>
                        </form>
                    </div>
                    <div class="product-grid">
                        <?php
                            $host = "localhost";
                            $user = "root";
                            $pass = "";
                            $db_name = "SneakMax";
                            $connection = mysqli_connect($host, $user, $pass, $db_name);

                            if (mysqli_connect_errno()) {
                                die("Data Base connection failed: " . mysqli_connect_error() . " (" . mysqli_connect_errno() . ")");
                            } else {
                                # echo "Connection = success!\n" . mysqli_get_host_info($connection) . "<br />";
                            }

                            $query = "SELECT * FROM sneakers";
                            $request = mysqli_query($connection, $query);
                            $db_data = [];
                            
                            while($response = mysqli_fetch_assoc($request)){
                                $db_data[] = $response;
                            }
                            # var_dump($db_data);
                        ?>
                        <?php foreach($db_data as $card_item): ?>
                        <div class="product-card">
                             <div class="product-card__image">
                                <img src="<?php echo $card_item['img']; ?>" alt="<?php echo $card_item['type'] ?> <?php echo $card_item['brand'] ?> <?php echo $card_item['name'] ?>">
                                <div class="product-card__actions">
                                    <button id="open-modal" class="product-card__action" data-id="<?php echo $card_item['id']; ?>">
                                        <img src="img/card-buttons/Show.svg" alt="">
                                    </button>
                                    <button class="product-card__action">
                                        <img src="img/card-buttons/basket.svg" alt="">
                                    </button>
                                </div>
                            </div>
                            <span class="product-card__name">
                                <?php echo $card_item['type']; ?> <?php echo $card_item['brand']; ?><?php echo $card_item['name']; ?>
                            </span>
                            <span class="product-card__price">
                                <?php echo $card_item['price']?> р
                            </span>
                        </div>
                        <?php endforeach;?>
                        <!-- <div class="product-card">
                            <div class="product-card__image">
                                <img src="img/card-1.png" alt="">
                                <div class="product-card__actions">
                                    <button id="open-modal1" class="product-card__action">
                                        <img src="img/card-buttons/Show.svg" alt="">
                                    </button>
                                    <button class="product-card__action">
                                        <img src="img/card-buttons/basket.svg" alt="">
                                    </button>
                                </div>
                            </div>
                            <span>Кроссовки Nike Air Force 1 '07 QS</span>
                            <span>11 000 р</span>
                        </div> -->
                        <div class="catalog__more">
                            <button class="catalog__more-button">Показать еще</button>
                        </div>
                    </div>
                </div>
                <div id="modal" class="product-modal__overlay display--hidden">
                    <div  class="product-modal__dialog">
                        <div class="product-modal__mobile-header">
                            <div class="product-modal__mobile-close-area">
                                <span class="product-modal__article">Артикул: 879876</span>
                                <span class="product-modal__article">В наличии: 13 шт</span>
                                <img id="close-modal-mobile" class="dialog__close" src="img/close.svg" alt="close">
                            </div>
                            <h2 class="product-modal__mobile-name">Женские кроссовки Puma Force 1 Shadow</h2>
                            <div class="product-modal__mobile-stars">
                                <img src="img/star.svg" alt="star">
                                <img src="img/star.svg" alt="star">
                                <img src="img/star.svg" alt="star">
                                <img src="img/star.svg" alt="star">
                                <img src="img/star.svg" alt="star">
                            </div>
                        </div>

                        <div class="product-modal__layout">
                            <div class="product-modal__gallery">
                                <img class="product-modal__main-image" src="img/cards/card-1.png" alt="">
                                <div class="product-modal__thumbnails">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                    <img src="img/cards/card-1.png" alt="sneakers">
                                </div>
                            </div>
                            <div class="product-modal__info product-modal__section">
                                <div class="product-modal__stats">
                                    <div class="product-modal__close-area">
                                        <span class="product-modal__article">Артикул: 879876</span>
                                        <span class="product-modal__article">В наличии: 13 шт</span>
                                        <img id="close-modal" class="dialog__close" src="img/close.svg" alt="close">
                                    </div>
                                    <h2 class="product-modal__name">Женские кроссовки Puma Force 1 Shadow</h2>
                                    <div class="product-modal__stars">
                                        <img src="img/star.svg" alt="star">
                                        <img src="img/star.svg" alt="star">
                                        <img src="img/star.svg" alt="star">
                                        <img src="img/star.svg" alt="star">
                                        <img src="img/star.svg" alt="star">                           
                                    </div>
                                    <span class="product-modal__meta">Выберите размер</span>
                                    <div class="product-modal__attributes-container">
                                        <ul class="product-modal__attributes">
                                            <li class="product-modal__attribute">36</li>
                                            <li class="product-modal__attribute">37</li>
                                            <li class="product-modal__attribute">38</li>
                                            <li class="product-modal__attribute">39</li>
                                            <li class="product-modal__attribute">40</li>
                                        </ul>
                                    </div>
                                    <div class="product-modal__prices">
                                        <span class="product-modal__current-price">19 789 ₽</span>
                                        <span class="product-modal__old-price">20 578 ₽</span>
                                    </div>
                                </div>

                                <div class="product-modal__features">
                                    <button id="make_order" class="product-modal__order-button">Заказать</button>
                                    <span class="product-modal__feature">Бесплатная доставка до двери</span>
                                    <span class="product-modal__feature">Оплата заказа при получении</span>
                                    <span class="product-modal__feature">Обмен в течении двух недель</span>
                                </div>
                            </div>
                        </div>
                        <div class="product-modal__description">
                            <div class="product-modal__description-wrap">
                                <h3 class="product-modal__description-title">Описание</h3>
                                <p class="product-modal__description-text">Кроссовки Nike Blazer Mid '77 Vintage Suede с винтажной подошвой возрождают стиль баскетбольных моделей Nike прошлого,
                                создавая впечатление, что они хранились в шкафу долгие годы.</p>
                            </div>
                            <div class="product-modal__characteristics product-modal__section">
                                <h3 class="product-modal__characteristics-title">Характеристики</h3>
                                <span class="product-modal__characteristic-value">Пол: Мужской</span>
                                <span class="product-modal__characteristic-value">Цвета: Разноцветный</span>
                                <span class="product-modal__characteristic-value">Состав: Кожа, текстиль, резина</span>
                                <span class="product-modal__characteristic-value">Страна: Вьетнам</span>
                            </div>
                        </div>
                    </div>
                </div>  
                </div>
        </section>
        <section id="about">
            <div class="container">
                <div class="about">
                    <div class="about__content">
                        <h2 class="about__title">Пара слов о нас</h2>
                        <p class="about__description">Спорт держит нас в форме. Учит дисциплине. Объединяет нас. Через спорт мы
                            можем менять жизни. В том числе с помощью
                            воодушевляющих историй спортсменов. Чтобы помочь тебе подняться и двигаться вперед.</p>
                        <div class="about__brand">
                            <span class="about__brand-name">SneakMax</span>
                        </div>
                    </div>
                    <img class="about__image" src="img/about.jpg" alt="man">
                </div>
            </div>
            <img class="team__decoration-first" src="img/figures/figure1.svg" alt="">
        </section>
        <section id="survey">
            <form id="activeForm" class="contact-form" action="script/form.php" method="POST">
                <div class="container survey__content">
                    <div id="s1">
                        <h2 class="survey__title">Мы подберем идеальную пару для вас</h2>
                        <span class="survey__subtitle">Ответьте на три вопроса и мы вышлем каталог с самыми подходящими для вас
                            моделями</span>
                        <hr class="survey__divider">
                        <div class="survey__progress">
                            <span class="survey__progress-number">Какой тип кроссовок рассматриваете?</span>
                        </div>
                        <div id="s3" class="survey__step">
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice1" type="checkbox" name="choice1">
                                    <label class="catalog-filter__label" for="choice1">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice2" type="checkbox" name="choice2">
                                    <label class="catalog-filter__label" for="choice2">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice3" type="checkbox" name="choice3">
                                    <label class="catalog-filter__label" for="choice3">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice4" type="checkbox" name="choice4">
                                    <label class="catalog-filter__label" for="choice4">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice5" type="checkbox" name="choice5">
                                    <label class="catalog-filter__label" for="choice5">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="choice6" type="checkbox" name="choice6">
                                    <label class="catalog-filter__label" for="choice6">Кеды</label>
                                </div>
                            </div>
                        </div>
                        
                        <div id="s4" class="survey__step display--hidden">
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice1" type="checkbox" name="schoice1">
                                    <label class="catalog-filter__label" for="schoice1">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice2" type="checkbox" name="schoice2">
                                    <label class="catalog-filter__label" for="schoice2">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice3" type="checkbox" name="schoice3">
                                    <label class="catalog-filter__label" for="schoice3">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice4" type="checkbox" name="schoice4">
                                    <label class="catalog-filter__label" for="schoice4">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice5" type="checkbox" name="schoice5">
                                    <label class="catalog-filter__label" for="schoice5">Кеды</label>
                                </div>
                            </div>
                            <div class="survey__option">
                                <img src="img/survey.jpg" alt="">
                                <div class="catalog-filter__checkbox-option">
                                    <input class="catalog-filter__checkbox" id="schoice6" type="checkbox" name="schoice6">
                                    <label class="catalog-filter__label" for="schoice6">Кеды</label>
                                </div>
                            </div>
                        </div>
                        
                        <div id="s5" class="survey__message display--hidden">
                            <h4 class="survey__hint">Уточните какие-либо моменты</h4>
                            <input class="survey__message-input" id="survey-input" type="textarea" placeholder="Введите сообщение" name="message">
                            <div id="error5" class="form-error display--hidden">Введите сообщение</div>
                        </div>
                        <div id="errorNext"></div>
                        <hr class="survey__divider">
                        <div class="survey__footer">
                            <div class="survey__pagination">
                                <button id="previous-button" class="survey__previous display--hidden">
                                    <img class="survey__previous-icon" src="img/back.png" alt="back">
                                </button>
                                <div>
                                    <span id="step">1</span>
                                    <span>из 3</span>
                                </div>
                            </div>
                            <button type="button" class="survey__next" id="next-step">Следующий шаг</button>
                        </div>
                    </div>
                    <div id="s2" class="survey__result display--hidden">
                        <h2 class="survey__result-title">Ваша подборка готова!</h2>
                        <span class="survey__result-caption">Оставьте свои контактные данные, чтобы бы мы могли отправить
                            подготовленный для вас каталог</span>
                        <hr class="survey__result-divider">
                        <div class="survey__result-form">
                            <div class="survey__completion">
                                <h2 class="survey__completion-title">Получить предложение</h2>
                                <span class="survey__completion-text">Получите подборку подходящих для вас моделей на почту</span>
                            </div>
                                <input class="survey__result-input" type="text" id="username1" name="username"
                                    placeholder="Ваше имя">
                                <div id="error1" class="form-error"></div>
                                <input class="survey__result-input" type="email" id="email" name="email" placeholder="E-mail">
                                <div id="error2" class="form-error"></div>
                                <input class="survey__result-submit" id="form-submit1" type="submit" value="Отправить">
                                <img class="survey__phone-illustration" src="img/phone.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
        <section id="team">
            <div class="container">
                <h2 class="team__title">Наша команда</h2>
                <div class="team">
                    <div>
                        <img src="img/team/member-1.jpg" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                    <div>
                        <img src="img/team/member-2.png" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                    <div>
                        <img src="img/team/member-3.jpg" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                    <div>
                        <img src="img/team/member-4.png" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                    <div>
                        <img src="img/team/member-5.png" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                    <div>
                        <img src="img/team/member-6.png" alt="">
                        <h4 class="team__member-name">Максим Золотарев</h4>
                        <span class="team__member-position">Администратор</span>
                    </div>
                </div>
            </div>
            <img class="team__decoration-second" src="img/figures/figure2.svg" alt="">
        </section>
        <section id="questions">
            <div class="container">
                <h2 class="questions-title">Часто задаваемые вопросы</h2>
                <div class="faq">
                    <hr>
                    <button id="open" class="faq__toggle">
                        <h4 class="faq__question-title">Вопрос 1</h4>
                        <div id="open-close" class="faq__icon--open"></div>
                    </button>
                    <span id="answer1" class="display--hidden">А это ответ 1: в комплексе функционируют 6 детских садов с
                        площадками, воспитателями и всякими другими людьми</span>
                    <hr class="faq__divider">
                    <button id="open2" class="faq__toggle">
                        <h4 class="faq__question-title">Вопрос 2</h4>
                        <div id="open-close2" class="faq__icon--open"></div>
                    </button>
                    <span id="answer2" class="display--hidden">А это ответ 2: в комплексе функционируют 6 детских садов с
                        площадками, воспитателями и
                        всякими другими людьми</span>
                    <hr class="faq__divider">
                </div>
            </div>
        </section>
        <section id="contacts">
            <div class="container">
                <div class="contacts-section">
                    <div>
                        <h2 class="contacts-section__title">Контакты</h2>
                        <div class="contacts-section__details">
                            <div class="contacts-section__office">
                                <h4 class="contacts-section__category">ГЛАВНЫЙ ОФИС</h4>
                                <button class="contacts-section__office-button">?</button>
                                <div class="contacts-section__tooltip">
                                    <span>Адрес и телефон для корреспонденции, инвесторов. Вопросы о доставке, качестве обслуживания и товара просьба задавать в
                                    отдел продаж</span>
                                </div>
                            </div>
                            <a class="contacts-section__phone" href="tel:78007898989">+7 800 789 89 89</a>
                            <span>г. Санкт-Петербург, Комсомольская, 43 к1</span>
                            <div>
                            </div>
                            <div class="contacts-section__details2">
                                <h4 class="contacts-section__category2">ОТДЕЛ ПРОДАЖ</h4>
                                <a class="contacts-section__phone" href="tel:78007898989">+7 800 789 89 89</a>
                                <span>г. Санкт-Петербург, Комсомольская, 43 к1</span>
                            </div>
                            <div class="contacts-section__social-links">
                                <a href="vk.com" target="_blank">
                                    <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M0 21.8862C0 9.79879 9.84974 0 22 0C34.1503 0 44 9.79879 44 21.8862C44 33.9736 34.1503 43.7724 22 43.7724C9.84974 43.7724 0 33.9736 0 21.8862Z"
                                            fill="#0E5A4C" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M23.1508 29.069C23.1508 29.069 23.5743 29.0231 23.7912 28.7955C23.9898 28.5871 23.9829 28.1937 23.9829 28.1937C23.9829 28.1937 23.9565 26.3567 24.8299 26.0854C25.6908 25.8187 26.796 27.8619 27.9691 28.6476C28.8551 29.2416 29.5277 29.1116 29.5277 29.1116L32.6622 29.069C32.6622 29.069 34.3012 28.9704 33.5242 27.7117C33.4599 27.6086 33.0708 26.7803 31.1942 25.0789C29.2281 23.298 29.4921 23.586 31.8588 20.5049C33.3004 18.6287 33.8766 17.4832 33.6964 16.9935C33.5253 16.525 32.4648 16.6494 32.4648 16.6494L28.9366 16.6707C28.9366 16.6707 28.6749 16.6359 28.481 16.7491C28.2916 16.8601 28.1688 17.119 28.1688 17.119C28.1688 17.119 27.611 18.5704 26.8661 19.8056C25.2948 22.4103 24.667 22.5482 24.4099 22.3868C23.8119 22.0091 23.9611 20.8714 23.9611 20.0633C23.9611 17.5382 24.3536 16.4857 23.1978 16.2134C22.8145 16.1226 22.5321 16.0632 21.5508 16.0531C20.2917 16.0408 19.2266 16.0576 18.6229 16.3456C18.2212 16.5373 17.9113 16.9654 18.1007 16.9901C18.3336 17.0204 18.8616 17.1291 19.1417 17.5012C19.5032 17.982 19.4906 19.0602 19.4906 19.0602C19.4906 19.0602 19.6983 22.0326 19.0051 22.4013C18.5299 22.6546 17.878 22.1379 16.4766 19.7742C15.7592 18.5637 15.2175 17.2255 15.2175 17.2255C15.2175 17.2255 15.113 16.9755 14.926 16.841C14.6999 16.6785 14.3842 16.6281 14.3842 16.6281L11.0316 16.6494C11.0316 16.6494 10.5278 16.6628 10.343 16.8769C10.1788 17.0663 10.3303 17.4597 10.3303 17.4597C10.3303 17.4597 12.9553 23.4571 15.9279 26.48C18.6539 29.2506 21.7482 29.069 21.7482 29.069H23.1508Z"
                                            fill="white" />
                                    </svg>

                                </a>
                                <a href="instagram.com" target="_blank">
                                    <svg class="feedback__instagram-icon" width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_47_762" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="44" height="44">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 21.8862C0 9.79879 9.84974 0 22 0C34.1503 0 44 9.79879 44 21.8862C44 33.9736 34.1503 43.7724 22 43.7724C9.84974 43.7724 0 33.9736 0 21.8862Z"
                                                fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_47_762)">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 21.8862C0 9.79879 9.84974 0 22 0C34.1503 0 44 9.79879 44 21.8862C44 33.9736 34.1503 43.7724 22 43.7724C9.84974 43.7724 0 33.9736 0 21.8862Z"
                                                fill="#0E5A4C" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M22.001 10.2135C18.8144 10.2135 18.4145 10.2274 17.1629 10.284C15.9138 10.3409 15.0612 10.5377 14.3151 10.8263C13.5434 11.1245 12.8888 11.5233 12.2366 12.1723C11.5839 12.8211 11.183 13.4724 10.8824 14.2399C10.5915 14.9823 10.3935 15.8308 10.3372 17.073C10.2813 18.318 10.2666 18.7161 10.2666 21.8863C10.2666 25.0564 10.2808 25.453 10.3375 26.6981C10.3949 27.9408 10.5927 28.789 10.8826 29.5312C11.1825 30.2989 11.5834 30.9502 12.2359 31.599C12.8878 32.2483 13.5424 32.6481 14.3137 32.9462C15.0602 33.2349 15.9131 33.4316 17.162 33.4885C18.4135 33.5452 18.8132 33.559 21.9996 33.559C25.1864 33.559 25.5851 33.5452 26.8367 33.4885C28.0858 33.4316 28.9394 33.2349 29.686 32.9462C30.4574 32.6481 31.1111 32.2483 31.763 31.599C32.4157 30.9502 32.8166 30.2989 33.1173 29.5314C33.4057 28.789 33.6037 27.9405 33.6624 26.6984C33.7186 25.4533 33.7333 25.0564 33.7333 21.8863C33.7333 18.7161 33.7186 18.3183 33.6624 17.0732C33.6037 15.8305 33.4057 14.9823 33.1173 14.2401C32.8166 13.4724 32.4157 12.8211 31.763 12.1723C31.1104 11.523 30.4577 11.1242 29.6852 10.8263C28.9372 10.5377 28.0841 10.3409 26.835 10.284C25.5834 10.2274 25.185 10.2135 21.9974 10.2135H22.001ZM20.9486 12.3173C21.261 12.3168 21.6096 12.3173 22.0012 12.3173C25.134 12.3173 25.5053 12.3285 26.7425 12.3844C27.8865 12.4365 28.5074 12.6266 28.921 12.7864C29.4686 12.998 29.8589 13.2509 30.2694 13.6594C30.68 14.068 30.9343 14.4571 31.1474 15.0018C31.308 15.4128 31.4994 16.0305 31.5515 17.1686C31.6077 18.3991 31.6199 18.7687 31.6199 21.8839C31.6199 24.999 31.6077 25.3687 31.5515 26.5992C31.4992 27.7373 31.308 28.355 31.1474 28.7659C30.9347 29.3107 30.68 29.6986 30.2694 30.1069C29.8587 30.5154 29.4688 30.7683 28.921 30.9799C28.5079 31.1404 27.8865 31.3301 26.7425 31.3821C25.5056 31.438 25.134 31.4502 22.0012 31.4502C18.8681 31.4502 18.4968 31.438 17.2599 31.3821C16.1159 31.3296 15.495 31.1394 15.0811 30.9796C14.5336 30.7681 14.1425 30.5152 13.7318 30.1066C13.3211 29.6981 13.0669 29.3099 12.8537 28.765C12.6931 28.354 12.5017 27.7363 12.4497 26.5982C12.3934 25.3677 12.3822 24.9981 12.3822 21.881C12.3822 18.7638 12.3934 18.3962 12.4497 17.1656C12.502 16.0276 12.6931 15.4099 12.8537 14.9984C13.0664 14.4537 13.3211 14.0646 13.7318 13.656C14.1425 13.2475 14.5336 12.9946 15.0811 12.7825C15.4947 12.622 16.1159 12.4323 17.2599 12.3801C18.3423 12.3314 18.7618 12.3168 20.9486 12.3144V12.3173ZM28.2643 14.2552C27.487 14.2552 26.8563 14.8819 26.8563 15.6555C26.8563 16.4288 27.487 17.0562 28.2643 17.0562C29.0417 17.0562 29.6724 16.4288 29.6724 15.6555C29.6724 14.8822 29.0417 14.2548 28.2643 14.2548V14.2552ZM22.0011 15.8921C18.6734 15.8921 15.9755 18.5761 15.9755 21.8865C15.9755 25.197 18.6734 27.8797 22.0011 27.8797C25.3287 27.8797 28.0257 25.197 28.0257 21.8865C28.0257 18.5761 25.3285 15.8921 22.0008 15.8921H22.0011ZM22.0012 17.9956C24.1612 17.9956 25.9124 19.7375 25.9124 21.8865C25.9124 24.0353 24.1612 25.7774 22.0012 25.7774C19.8411 25.7774 18.0901 24.0353 18.0901 21.8865C18.0901 19.7375 19.8411 17.9956 22.0012 17.9956Z"
                                                fill="white" />
                                        </g>
                                    </svg>

                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="contacts-section__map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d3085.325776410771!2d27.556944625233477!3d53.89156109659352!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1z0LHQs9GC0YM!5e0!3m2!1sru!2sus!4v1759701467743!5m2!1sru!2sus"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>
        <section id="feedback">
            <div class="container">
                <div class="feedback">
                    <div class="feedback__contact">
                        <div class="section-heading">
                            <h2 class="feedback__title">Есть вопросы?</h2>
                            <span class="feedback__subtitle">Заполните форму и наш менеджер свяжется с вами</span>
                        </div>
                        <form class="contact-form" id="activeForm2" action="script/form_mailer.php" method="POST">
                            <input class="contact-form__input" type="text" name="username" id="username2" placeholder="Ваше имя">
                            <div id="error3" class="form-error"></div>
                            <input class="contact-form__input" type="tel" name="tel" id="tel" placeholder="Номер телефона">
                            <div id="error4" class="form-error"></div>
                            <input class="contact-form__submit" type="submit" id="form-submit2" value="Отправить">
                        </form>
                    </div>
                    <div class="feedback__instagram">
                        <div class="feedback__instagram-title">
                        <a href="https://www.instagram.com/">
                            <img src="img/sm/inst-text.svg" alt="inst">
                        </a>
                        </div>
                        <div class="feedback__gallery">
                            <a href="https://www.instagram.com/">
                                <img class="feedback__gallery-image" src="img/sm/img1.jpg" alt="inst-img">
                            </a>
                            <a class="feedback__gallery-link--third" href="https://www.instagram.com/">
                                <img src="img/sm/img3.jpg" alt="inst-img">
                            </a>
                            <a href="https://www.instagram.com/">
                                <img class="feedback__gallery-image" src="img/sm/img2.jpg" alt="inst-img">
                            </a>
                            <a href="https://www.instagram.com/">
                                <img class="feedback__gallery-image" src="img/sm/img4.jpg" alt="inst-img">
                            </a>
                            <a href="https://www.instagram.com/">
                                <img class="feedback__gallery-image" src="img/sm/img5.jpg" alt="inst-img">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="container">
            <div class="site-footer__nav">
                <a href="#" class="site-footer__logo">
                    <span class="brand-logo">SneakMax</span>
                </a>
                <nav class="site-nav">
                    <ul class="site-nav__list">
                        <li><a class="site-footer__link" href="#catalog">Каталог</a></li>
                        <li><a class="site-footer__link" href="#about">О нас</a></li>
                        <li><a class="site-footer__link" href="#survey">Подбор товара</a></li>
                        <li><a class="site-footer__link" href="#team">Наша команда</a></li>
                        <li><a class="site-footer__link" href="#">Доставка и оплата</a></li>
                        <li><a class="site-footer__link" href="#contacts">Контакты</a></li>
                        <li class="site-footer__hide">
                            <a href="#">
                                <span class="contacts-section__logo">SneakMax</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </footer>
    <script src="script/script.js?v=bem2"></script>
</body>
</html>