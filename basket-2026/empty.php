<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
global $APPLICATION;
?>
<section class="sCart sCart--empty section" id="sCart">
    <div class="container">
        <div class="section-title text-center">
            <h1>Корзина</h1>
            <div class="section-title__imty-img"><img loading="lazy" src="<?=SITE_TEMPLATE_PATH?>/img/svg/emty-cart.svg" alt=""/>
            </div>
            <div class="section-title__empty-txt"><?=Loc::getMessage("SBB_EMPTY_BASKET_TITLE")?></div>
        </div>
    </div>
</section>
