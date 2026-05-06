<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 */
?>

<script id="basket-total-template" type="text/html">
        
<div class="y_cart_billing">
    <!-- order -->
    <div class="y_cart_order">
        <div class="y_font_5 y_mb_6">Ваш заказ</div>
        <!-- products sum -->
        <div class="y_cart_order__item y_font_2 flo_row_6">
            <div class="y_cart_order__itemTitle flo_col_4">Товары</div>
            <div class="y_cart_order__itemVal flo_col_2">
                <!-- <span data-entity="basket-total-price">{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}</span> -->
                <span>{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}</span>
                
                <? if ( isset($_GET['dev']) ) : ?>
                    <br><br>
                    <div>PRICE_WITHOUT_DISCOUNT_FORMATED</div>
                    <div class="y_cart_total__price" data-entity="basket-total-price">{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}</div>
                    <br>
                    <div>PRICE_FORMATED</div>
                    <div class="y_cart_total__price" data-entity="basket-total-price">{{{PRICE_FORMATED}}}</div>
                <? endif; ?>
                
            </div>
        </div>
        <!-- prduct qnty -->
        <div class="y_cart_order__item y_font_2 flo_row_6">
            <div class="y_cart_order__itemTitle flo_col_4">Количество</div>
            <div class="y_cart_order__itemVal flo_col_2">
                <span>{{{QUANTITY}}} шт</span>
            </div>
        </div>
        <!-- discount -->
        {{#DISCOUNT}}
        <div class="y_cart_order__item y_font_2 flo_row_6">
            <div class="flo_col_4 y_cart_order__itemTitle">Скидка</div>
            <div class="flo_col_2 y_cart_order__itemVal">- {{{DISCOUNT}}} RUB </div>
        </div>
        {{/DISCOUNT}}
        <!-- promo code -->
        <!-- <div class="y_cart_order__item y_font_2 flo_row_6">
            <div class="flo_col_4">Сертификат/промокод</div>
            <div class="flo_col_2">-25 000 RUB</div>
        </div> -->
    </div>
    <!-- discount form -->
    <div class="y_cart_discount">
        <div class="">
            <div class="y_cart_discount__form">
                <input type="text" class="y_input" id="" placeholder="Сертификат/промокод" data-entity="basket-coupon-input">
                <span class="y_btn_1 y_cart_discount__btn">Применить</span>
                <!-- <div class="y_form_message__fixed">
                    <div class="success">Вы успешно применили сертификат/промокод</div>
                </div> -->
            </div>
        </div>

        <!-- promo code message -->
        <?/*
        if ($arParams['HIDE_COUPON'] !== 'Y')
        {
        */?>
        <div class="y_coupon_message">
            <? 
            $APPLICATION->IncludeFile(
                SITE_TEMPLATE_PATH . "/components/bitrix/sale.basket.basket/basket-super-new/include/_basket-coupon-alert-inner.php",
            );
            ?>
        </div>
        <?/*
        }
        */?>

    </div>

    <!-- total -->
    <div class="y_cart_total flo_row_6">
        <div class="y_cart_total__title flo_col_4">Итого</div>
        <div class="y_cart_total__total flo_col_2">
            <!-- old price -->
            {{#DISCOUNT_PRICE_FORMATED}}
            <div class="y_cart_total__oldPrice">{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}</div>
            {{/DISCOUNT_PRICE_FORMATED}}
            <div class="y_cart_total__price" data-entity="basket-total-price">{{{PRICE_FORMATED}}}</div>
        </div>
    </div>
    <!-- form -->
    <div class="y_cart_form">
        <div class="y_font_3 y_mb_4">Укажите контактные данные</div>
        <form action="" class="y_cart_form__form custom">
            <div class="y_cart_form__inputs">
                <input type="text" name="firstname" placeholder="Имя*" value="<?//=$_SESSION["ORDER_PARAMS"]["firstname"]?>{{{FIRSTNAME}}}" required class="y_input flo_col_sm_1">
                <input type="text" name="lastname" placeholder="Фамилия*" pattern=".*\S.*" minlength="2" value="<?//=$_SESSION["ORDER_PARAMS"]["lastname"]?>{{{LASTNAME}}}" required pattern=".*\S.*" minlength="2" class="y_input flo_col_sm_1">
                <input type="email" name="email" autocomplete="email" value="<?//=$_SESSION["ORDER_PARAMS"]["email"]?>{{{EMAIL}}}" placeholder="email*" required class="y_input flo_col_sm_2">
                <input type="tel" name="tel" autocomplete="tel" placeholder="+_ (___) ___-__-__*" value="+<?//=$_SESSION["ORDER_PARAMS"]["tel"]?>{{{TEL}}}" required class="y_input flo_col_sm_2">
            </div>
            <!-- <span class="y_cart_form__formSubmit y_btn_1">Перейти к оформлению заказа</span> -->
            <button type="submit" class="y_cart_form__formSubmit y_btn_1">Оформить заказ</button>
        </form>
    </div>

    <!-- help -->
    <div class="y_cart_help y_mt_5">
        <div class="y_font_3 y_mb_4">Нужна помощь?</div>
        <div>Позвоните нам: <a href="tel:+79213412020">+7 (921) 341 20 20</a></div>
        <div>Или напишите на почту: <a href="mailto:hello@yadoma.com">hello@yadoma.com</a></div>
    </div>
</div>

</script>