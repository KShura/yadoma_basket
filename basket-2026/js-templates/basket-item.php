<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $mobileColumns
 * @var array $arParams
 * @var string $templateFolder
 */

$usePriceInAdditionalColumn = in_array('PRICE', $arParams['COLUMNS_LIST']) && $arParams['PRICE_DISPLAY_MODE'] === 'Y';
$useSumColumn = in_array('SUM', $arParams['COLUMNS_LIST']);
$useActionColumn = in_array('DELETE', $arParams['COLUMNS_LIST']);

$restoreColSpan = 2 + $usePriceInAdditionalColumn + $useSumColumn + $useActionColumn;

$positionClassMap = array(
	'left' => 'basket-item-label-left',
	'center' => 'basket-item-label-center',
	'right' => 'basket-item-label-right',
	'bottom' => 'basket-item-label-bottom',
	'middle' => 'basket-item-label-middle',
	'top' => 'basket-item-label-top'
);

$discountPositionClass = '';
if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y' && !empty($arParams['DISCOUNT_PERCENT_POSITION']))
{
	foreach (explode('-', $arParams['DISCOUNT_PERCENT_POSITION']) as $pos)
	{
		$discountPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
	}
}

$labelPositionClass = '';
if (!empty($arParams['LABEL_PROP_POSITION']))
{
	foreach (explode('-', $arParams['LABEL_PROP_POSITION']) as $pos)
	{
		$labelPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
	}
}
?>
<script id="basket-item-template" type="text/html">
    {{#SHOW_RESTORE}}
    <td class="basket-items-list-item-notification" colspan="<?=$restoreColSpan?>">
        <div class="basket-items-list-item-notification-inner basket-items-list-item-notification-removed" id="basket-item-height-aligner-{{ID}}">
            {{#SHOW_LOADING}}
            <div class="basket-items-list-item-overlay"></div>
            {{/SHOW_LOADING}}
            <div class="basket-items-list-item-removed-container">
                <div>
                    <?=Loc::getMessage('SBB_GOOD_CAP')?> <strong>{{NAME}}</strong> <?=Loc::getMessage('SBB_BASKET_ITEM_DELETED')?>.
                </div>
                <div class="basket-items-list-item-removed-block">
                    <a href="javascript:void(0)" data-entity="basket-item-restore-button">
                        <?=Loc::getMessage('SBB_BASKET_ITEM_RESTORE')?>
                    </a>
                    <span class="basket-items-list-item-clear-btn" data-entity="basket-item-close-restore-button"></span>
                </div>
            </div>
        </div>
    </td>
    {{/SHOW_RESTORE}}
    {{^SHOW_RESTORE}}
    <div class="sCart__item{{#SHOW_RESTORE}} basket-items-list-item-container-expend{{/SHOW_RESTORE}} flo_row_8" id="basket-item-{{ID}}" data-entity="basket-item" data-id="{{ID}}">
        <!-- img -->
        <div class="sCart__img-box flo_col_xs_2 flo_col_3">
            <a class="sCart__img" href="{{DETAIL_PAGE_URL}}">
                <img src="{{IMAGE_URL}}{{^IMAGE_URL}}<?=$templateFolder?>/images/no_photo.png{{/IMAGE_URL}}" alt=""/>
                {{#DISCOUNT_PRICE_PERCENT}}
                <div class="basket-item-label-ring basket-item-label-small <?=$discountPositionClass?>">
                    -{{DISCOUNT_PRICE_PERCENT_FORMATED}}
                </div>
                {{/DISCOUNT_PRICE_PERCENT}}
            </a>           
        </div>
        <!-- name -->
        <div class="sCart__name-box flo_col_xs_3 flo_col_4">
            <div class="sCart__name">{{NAME}}</div>
            <div class="sCart__descr">
                {{#NAV}}
                <div>
                    <span>{{{TITLE}}}<a href="{{{URL}}}">{{{NAME}}}</a></span>
                </div>
                {{/NAV}}
            </div>
            
            <?
            if (!empty($arParams['PRODUCT_BLOCKS_ORDER']))
            {
                foreach ($arParams['PRODUCT_BLOCKS_ORDER'] as $blockName)
                {
                    switch (trim((string)$blockName))
                    {
                        case 'props':
                            if (in_array('PROPS', $arParams['COLUMNS_LIST']))
                            {
                                ?>

                                {{#PROPS}}
                                <div class="sCart__article<?=(!isset($mobileColumns['PROPS']) ? ' hidden-xs' : '')?>">
                                    <span> {{{NAME}}}:</span>
                                    <span data-entity="basket-item-property-value" data-property-code="{{CODE}}">{{{VALUE}}}</span>
                                </div>
                                {{/PROPS}}
                                <?
                            }

                            break;
                        case 'sku':
                            ?>
                            {{#SKU_BLOCK_LIST}}
                            {{#IS_IMAGE}}
                            <div class="basket-item-property basket-item-property-scu-image"
                                 data-entity="basket-item-sku-block">
                                <div class="basket-item-property-name">{{NAME}}</div>
                                <div class="basket-item-property-value">
                                    <ul class="basket-item-scu-list">
                                        {{#SKU_VALUES_LIST}}
                                        <li class="basket-item-scu-item{{#SELECTED}} selected{{/SELECTED}}
																		{{#NOT_AVAILABLE_OFFER}} not-available{{/NOT_AVAILABLE_OFFER}}"
                                            title="{{NAME}}"
                                            data-entity="basket-item-sku-field"
                                            data-initial="{{#SELECTED}}true{{/SELECTED}}{{^SELECTED}}false{{/SELECTED}}"
                                            data-value-id="{{VALUE_ID}}"
                                            data-sku-name="{{NAME}}"
                                            data-property="{{PROP_CODE}}">
																				<span class="basket-item-scu-item-inner"
                                                                                      style="background-image: url({{PICT}});"></span>
                                        </li>
                                        {{/SKU_VALUES_LIST}}
                                    </ul>
                                </div>
                            </div>
                            {{/IS_IMAGE}}

                            {{^IS_IMAGE}}
                            <div class="basket-item-property basket-item-property-scu-text"
                                 data-entity="basket-item-sku-block">
                                <div class="basket-item-property-name">{{NAME}}</div>
                                <div class="basket-item-property-value">
                                    <ul class="basket-item-scu-list">
                                        {{#SKU_VALUES_LIST}}
                                        <li class="basket-item-scu-item{{#SELECTED}} selected{{/SELECTED}}
																		{{#NOT_AVAILABLE_OFFER}} not-available{{/NOT_AVAILABLE_OFFER}}"
                                            title="{{NAME}}"
                                            data-entity="basket-item-sku-field"
                                            data-initial="{{#SELECTED}}true{{/SELECTED}}{{^SELECTED}}false{{/SELECTED}}"
                                            data-value-id="{{VALUE_ID}}"
                                            data-sku-name="{{NAME}}"
                                            data-property="{{PROP_CODE}}">
                                            <span class="basket-item-scu-item-inner">{{NAME}}</span>
                                        </li>
                                        {{/SKU_VALUES_LIST}}
                                    </ul>
                                </div>
                            </div>
                            {{/IS_IMAGE}}
                            {{/SKU_BLOCK_LIST}}

                            {{#HAS_SIMILAR_ITEMS}}
                            <div class="basket-items-list-item-double" data-entity="basket-item-sku-notification">
                                <div class="alert alert-info alert-dismissable text-center">
                                    {{#USE_FILTER}}
                                    <a href="javascript:void(0)"
                                       class="basket-items-list-item-double-anchor"
                                       data-entity="basket-item-show-similar-link">
                                        {{/USE_FILTER}}
                                        <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P1')?>{{#USE_FILTER}}</a>{{/USE_FILTER}}
                                    <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P2')?>
                                    {{SIMILAR_ITEMS_QUANTITY}} {{MEASURE_TEXT}}
                                    <br>
                                    <a href="javascript:void(0)" class="basket-items-list-item-double-anchor"
                                       data-entity="basket-item-merge-sku-link">
                                        <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P3')?>
                                        {{TOTAL_SIMILAR_ITEMS_QUANTITY}} {{MEASURE_TEXT}}?
                                    </a>
                                </div>
                            </div>
                            {{/HAS_SIMILAR_ITEMS}}
                            <?
                            break;
                        case 'columns':
                            ?>
                            {{#COLUMN_LIST}}
                            {{#IS_IMAGE}}
                            <div class="basket-item-property-custom basket-item-property-custom-photo
														{{#HIDE_MOBILE}}hidden-xs{{/HIDE_MOBILE}}"
                                 data-entity="basket-item-property">
                                <div class="basket-item-property-custom-name">{{NAME}}</div>
                                <div class="basket-item-property-custom-value">
                                    {{#VALUE}}
                                    <span>
																	<img class="basket-item-custom-block-photo-item"
                                                                         src="{{{IMAGE_SRC}}}" data-image-index="{{INDEX}}"
                                                                         data-column-property-code="{{CODE}}">
																</span>
                                    {{/VALUE}}
                                </div>
                            </div>
                            {{/IS_IMAGE}}

                            {{#IS_TEXT}}
                            <div class="basket-item-property-custom basket-item-property-custom-text"
                                 data-entity="basket-item-property">
                                <div class="basket-item-property-custom-name">{{NAME}}</div>
                                <div class="basket-item-property-custom-value"
                                     data-column-property-code="{{CODE}}"
                                     data-entity="basket-item-property-column-value">
                                    {{VALUE}}
                                </div>
                            </div>
                            {{/IS_TEXT}}

                            {{#IS_HTML}}
                            <div class="basket-item-property-custom basket-item-property-custom-text
														{{#HIDE_MOBILE}}hidden-xs{{/HIDE_MOBILE}}"
                                 data-entity="basket-item-property">
                                <div class="basket-item-property-custom-name">{{NAME}}</div>
                                <div class="basket-item-property-custom-value"
                                     data-column-property-code="{{CODE}}"
                                     data-entity="basket-item-property-column-value">
                                    {{{VALUE}}}
                                </div>
                            </div>
                            {{/IS_HTML}}

                            {{#IS_LINK}}
                            <div class="basket-item-property-custom basket-item-property-custom-text
														{{#HIDE_MOBILE}}hidden-xs{{/HIDE_MOBILE}}"
                                 data-entity="basket-item-property">
                                <div class="basket-item-property-custom-name">{{NAME}}</div>
                                <div class="basket-item-property-custom-value"
                                     data-column-property-code="{{CODE}}"
                                     data-entity="basket-item-property-column-value">
                                    {{#VALUE}}
                                    {{{LINK}}}{{^IS_LAST}}<br>{{/IS_LAST}}
                                    {{/VALUE}}
                                </div>
                            </div>
                            {{/IS_LINK}}
                            {{/COLUMN_LIST}}
                            <?
                            break;
                    }
                }
            }
            ?>

        </div>
        <!-- quantity -->
        <div class="y_basket__quantityInfo flo_col_xs_2 flo_offset_xs_6 flo_offset_4 flo_col_5">
            <!-- Цена за штуку -->
            <div class="sCart__price-per-box">
                <div class="sCart__price-per"  id="basket-item-price-{{ID}}">{{{PRICE_FORMATED}}}</div>
                {{#SHOW_DISCOUNT_PRICE}}
                <div class="sCart__old-price">{{{FULL_PRICE_FORMATED}}}</div>
                {{/SHOW_DISCOUNT_PRICE}}
                <div class="sCart__pr-per-txt"><?=Loc::getMessage('SBB_BASKET_ITEM_PRICE_FOR')?> {{MEASURE_RATIO}} {{MEASURE_TEXT}}</div>
                {{#SHOW_LOADING}}
                <div class="basket-items-list-item-overlay"></div>
                {{/SHOW_LOADING}}
            </div>
            <!-- Количество -->
            <div class="sCart__controll-box{{#NOT_AVAILABLE}} disabled{{/NOT_AVAILABLE}}"
                data-entity="basket-item-quantity-block">
                <span class="sCart__minus-btn" data-entity="basket-item-quantity-minus"></span>
                <div class="y_basket__quantityPrint"><span></span> шт</div>
                <input type="text" class="sCart__controll-inp form-control" value="{{QUANTITY}}"
                    {{#NOT_AVAILABLE}} disabled="disabled"{{/NOT_AVAILABLE}}
                data-value="{{QUANTITY}}" data-entity="basket-item-quantity-field"
                id="basket-item-quantity-{{ID}}">
                <span class="sCart__plus-btn {{CLASS}}" data-entity="basket-item-quantity-plus" data-max="{{AVAILABLE_QUANTITY}}" data-id-item="{{ID}}" {{#CLASS}}style="user-select: none;"{{/CLASS}}></span>
                {{#SHOW_LOADING}}
                <div class="basket-items-list-item-overlay"></div>
                {{/SHOW_LOADING}}
            </div>
            <!-- Общая цена за все шт-->
            <div class="sCart__result-box">
                <div class="sCart__result-pr"  id="basket-item-sum-price-{{ID}}">{{{SUM_PRICE_FORMATED}}}</div>
                {{#SHOW_DISCOUNT_PRICE}}
                <div class="sCart__old-price" id="basket-item-sum-price-old-{{ID}}">{{{SUM_FULL_PRICE_FORMATED}}}</div>
                {{/SHOW_DISCOUNT_PRICE}}
            </div>
        </div>
        <!-- Удалить -->
        <div class="sCart__delete-item">
            <a class="sCart__cross-btn" href="javascript:void(0)" data-entity="basket-item-delete">
                <svg class="icon icon-close ">
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/img/svg/sprite.svg#close"></use>
                </svg>
            </a>
        </div>
            
        {{/SHOW_RESTORE}}
    </div>


	<!--<tr class="basket-items-list-item-container">

		{{^SHOW_RESTORE}}
			<td class="basket-items-list-item-descriptions">
				<div class="basket-items-list-item-descriptions-inner" id="basket-item-height-aligner-{{ID}}">
					<?/*
					if (in_array('PREVIEW_PICTURE', $arParams['COLUMNS_LIST']))
					{
						*/?>
						<div class="basket-item-block-image<?/*=(!isset($mobileColumns['PREVIEW_PICTURE']) ? ' hidden-xs' : '')*/?>">
							{{#DETAIL_PAGE_URL}}
								<a href="{{DETAIL_PAGE_URL}}" class="basket-item-image-link">
							{{/DETAIL_PAGE_URL}}

							<img class="basket-item-image" alt="{{NAME}}"
								src="{{{IMAGE_URL}}}{{^IMAGE_URL}}<?/*=$templateFolder*/?>/images/no_photo.png{{/IMAGE_URL}}">

							{{#SHOW_LABEL}}
								<div class="basket-item-label-text basket-item-label-big <?/*=$labelPositionClass*/?>">
									{{#LABEL_VALUES}}
										<div{{#HIDE_MOBILE}} class="hidden-xs"{{/HIDE_MOBILE}}>
											<span title="{{NAME}}">{{NAME}}</span>
										</div>
									{{/LABEL_VALUES}}
								</div>
							{{/SHOW_LABEL}}

							<?/*
							if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y')
							{
								*/?>
								{{#DISCOUNT_PRICE_PERCENT}}
									<div class="basket-item-label-ring basket-item-label-small <?/*=$discountPositionClass*/?>">
										-{{DISCOUNT_PRICE_PERCENT_FORMATED}}
									</div>
								{{/DISCOUNT_PRICE_PERCENT}}
								<?/*
							}
							*/?>

							{{#DETAIL_PAGE_URL}}
								</a>
							{{/DETAIL_PAGE_URL}}
						</div>
						<?/*
					}
					*/?>
					<div class="basket-item-block-info">
						<?/*
						if (isset($mobileColumns['DELETE']))
						{
							*/?>
							<span class="basket-item-actions-remove visible-xs" data-entity="basket-item-delete"></span>
							<?/*
						}
						*/?>
						<h2 class="basket-item-info-name">
							{{#DETAIL_PAGE_URL}}
								<a href="{{DETAIL_PAGE_URL}}" class="basket-item-info-name-link">
							{{/DETAIL_PAGE_URL}}

							<span data-entity="basket-item-name">{{NAME}}</span>

							{{#DETAIL_PAGE_URL}}
								</a>
							{{/DETAIL_PAGE_URL}}
						</h2>
						{{#NOT_AVAILABLE}}
							<div class="basket-items-list-item-warning-container">
								<div class="alert alert-warning text-center">
									<?/*=Loc::getMessage('SBB_BASKET_ITEM_NOT_AVAILABLE')*/?>.
								</div>
							</div>
						{{/NOT_AVAILABLE}}
						{{#DELAYED}}
							<div class="basket-items-list-item-warning-container">
								<div class="alert alert-warning text-center">
									<?/*=Loc::getMessage('SBB_BASKET_ITEM_DELAYED')*/?>.
									<a href="javascript:void(0)" data-entity="basket-item-remove-delayed">
										<?/*=Loc::getMessage('SBB_BASKET_ITEM_REMOVE_DELAYED')*/?>
									</a>
								</div>
							</div>
						{{/DELAYED}}
						{{#WARNINGS.length}}
							<div class="basket-items-list-item-warning-container">
								<div class="alert alert-warning alert-dismissable" data-entity="basket-item-warning-node">
									<span class="close" data-entity="basket-item-warning-close">&times;</span>
										{{#WARNINGS}}
											<div data-entity="basket-item-warning-text">{{{.}}}</div>
										{{/WARNINGS}}
								</div>
							</div>
						{{/WARNINGS.length}}
						<div class="basket-item-block-properties">

						</div>
					</div>
					{{#SHOW_LOADING}}
						<div class="basket-items-list-item-overlay"></div>
					{{/SHOW_LOADING}}
				</div>
			</td>
			<?/*
			if ($usePriceInAdditionalColumn)
			{
				*/?>
				<td class="basket-items-list-item-price basket-items-list-item-price-for-one<?/*=(!isset($mobileColumns['PRICE']) ? ' hidden-xs' : '')*/?>">
					<div class="basket-item-block-price">
						{{#SHOW_DISCOUNT_PRICE}}
							<div class="basket-item-price-old">
								<span class="basket-item-price-old-text">
									{{{FULL_PRICE_FORMATED}}}
								</span>
							</div>
						{{/SHOW_DISCOUNT_PRICE}}

						<div class="basket-item-price-current">
							<span class="basket-item-price-current-text" id="basket-item-price-{{ID}}">
								{{{PRICE_FORMATED}}}
							</span>
						</div>

						<div class="basket-item-price-title">
							<?/*=Loc::getMessage('SBB_BASKET_ITEM_PRICE_FOR')*/?> {{MEASURE_RATIO}} {{MEASURE_TEXT}}
						</div>
						{{#SHOW_LOADING}}
							<div class="basket-items-list-item-overlay"></div>
						{{/SHOW_LOADING}}
					</div>
				</td>
				<?/*
			}
			*/?>

			<?/*
			if ($useSumColumn)
			{
				*/?>
				<td class="basket-items-list-item-price<?/*=(!isset($mobileColumns['SUM']) ? ' hidden-xs' : '')*/?>">
					<div class="basket-item-block-price">
						{{#SHOW_DISCOUNT_PRICE}}
							<div class="basket-item-price-old">
								<span class="basket-item-price-old-text" id="basket-item-sum-price-old-{{ID}}">
									{{{SUM_FULL_PRICE_FORMATED}}}
								</span>
							</div>
						{{/SHOW_DISCOUNT_PRICE}}

						<div class="basket-item-price-current">
							<span class="basket-item-price-current-text" id="basket-item-sum-price-{{ID}}">
								{{{SUM_PRICE_FORMATED}}}
							</span>
						</div>

						{{#SHOW_DISCOUNT_PRICE}}
							<div class="basket-item-price-difference">
								<?/*=Loc::getMessage('SBB_BASKET_ITEM_ECONOMY')*/?>
								<span id="basket-item-sum-price-difference-{{ID}}" style="white-space: nowrap;">
									{{{SUM_DISCOUNT_PRICE_FORMATED}}}
								</span>
							</div>
						{{/SHOW_DISCOUNT_PRICE}}
						{{#SHOW_LOADING}}
							<div class="basket-items-list-item-overlay"></div>
						{{/SHOW_LOADING}}
					</div>
				</td>
				<?/*
			}

			if ($useActionColumn)
			{
				*/?>
				<td class="basket-items-list-item-remove hidden-xs">
					<div class="basket-item-block-actions">
						<span class="basket-item-actions-remove" data-entity="basket-item-delete"></span>
						{{#SHOW_LOADING}}
							<div class="basket-items-list-item-overlay"></div>
						{{/SHOW_LOADING}}
					</div>
				</td>
				<?/*
			}
			*/?>
		{{/SHOW_RESTORE}}
	</tr>-->
</script>
