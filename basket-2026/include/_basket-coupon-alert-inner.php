<div class="basket-coupon-alert-inner">
    {{#COUPON_LIST}}
    <div class="basket-coupon-alert text-{{CLASS}}">
        <span class="basket-coupon-text">{{COUPON}} — <?/*=Loc::getMessage('SBB_COUPON')*/?> {{JS_CHECK_CODE}}
        {{#DISCOUNT_NAME}}({{DISCOUNT_NAME}}){{/DISCOUNT_NAME}}
        </span>
        <span class="close-link" data-entity="basket-coupon-delete" data-coupon="{{COUPON}}">
            <svg class="icon icon-close ">
                <use xlink:href="/local/templates/template/img/svg/sprite.svg#close"></use>
            </svg>
        </span>
    </div>
    {{/COUPON_LIST}}
</div>