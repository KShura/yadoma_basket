<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @var array $arUrls */
/** @var array $arHeaders */
use Bitrix\Sale\DiscountCouponsManager;

if (!empty($arResult["ERROR_MESSAGE"]))
	ShowError($arResult["ERROR_MESSAGE"]);

$bDelayColumn  = false;
$bDeleteColumn = false;
$bWeightColumn = false;
$bPropsColumn  = false;
$bPriceType    = false;

if ($normalCount > 0):
?>

    <div id="basket_items_list">
        <div id="basket_items">

        </div>
    </div>

<?
else:
?>
    <div id="basket_items_list">
        <div id="basket_items">
            <?=GetMessage("SALE_NO_ITEMS");?>
        </div>
    </div>
<?
endif;