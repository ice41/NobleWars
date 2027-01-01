<?php
/**
 * Loja comum dos eventos de mundo.
 *
 * Dados: $village, $event_name, $currency, $currency_name, $currency_icon,
 *        $shop_screen, $sync_selector (opcional).
 */
$items = \App\Models\EventShopCatalog::items();
$sync_selector = $sync_selector ?? '';
$shop_title = sprintf(__('screens.event_shop.title', 'Loja do evento (%s)'), $event_name);
?>
<div id="event-shop-root">
<style>
.event-shop-container { padding: 10px; background: #e3d5b8; border: 2px solid #8c5f0d; border-radius: 5px; }
.event-shop-header { margin-bottom: 20px; font-size: 14px; }
.event-shop-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
.event-shop-item { background: #f4e4bc; border: 1px solid #8c5f0d; text-align: center; padding: 10px; position: relative; display: flex; flex-direction: column; justify-content: space-between; }
.event-item-title { background: #8c5f0d; color: white; padding: 5px; margin: -10px -10px 10px -10px; font-weight: bold; border-bottom: 1px solid #5c3a1e; }
.event-item-desc { font-size: 11px; margin: 10px 0; text-align: left; flex-grow: 1; }
.event-item-price { margin: 10px 0; font-weight: bold; color: #8c5f0d; border-top: 1px solid #c8ab78; padding-top: 10px; }
.btn-buy { background: linear-gradient(to bottom, #2d7a2d, #1a4d1a); color: white; border: 1px solid #000; padding: 5px 10px; cursor: pointer; border-radius: 3px; font-weight: bold; width: 100%; }
.btn-buy:hover { background: linear-gradient(to bottom, #3a9a3a, #206020); }
/* Texto legivel nos modais claros com o tema modern */
#event-shop-root,
#event-shop-root h2,
#event-shop-root .event-shop-header,
#event-shop-root .event-item-desc { color: #3a2a12 !important; }
/* Botoes legiveis na loja clara com o tema dark */
.theme-dark #event-shop-root .btn-buy,
.theme-dark #event-shop-root a.btn,
.theme-dark #event-shop-root .btn-buy:hover,
.theme-dark #event-shop-root a.btn:hover {
    color: #fff !important;
    text-shadow: none !important;
}
.theme-dark #event-shop-root .btn-buy {
    background: linear-gradient(to bottom, #2d7a2d, #1a4d1a) !important;
    border-color: #1a4d1a !important;
}
.theme-dark #event-shop-root a.btn {
    background: #2d7a2d !important;
    border-color: #1a4d1a !important;
}
.theme-dark #event-shop-root .btn-buy:hover,
.theme-dark #event-shop-root a.btn:hover {
    background: linear-gradient(to bottom, #3a9a3a, #206020) !important;
}
</style>

<h2><?= htmlspecialchars($shop_title) ?></h2>

<div class="event-shop-container">
    <div class="event-shop-header">
        <div class="float-right">
            <a href="game.php?village=<?= (int) $village['id'] ?>&screen=inventory" class="btn" style="background: green; color: white; padding: 5px 10px;"><?= __('screens.event_shop.inventory', 'Abrir Inventário') ?></a>
        </div>
        <?= __('screens.event_shop.available', 'Disponível') ?> <?= htmlspecialchars($currency_name) ?>:
        <img src="<?= htmlspecialchars($currency_icon) ?>" width="16" class="v-align-middle" alt="">
        <b id="shop-currency"><?= number_format((int) $currency, 0, ',', '.') ?></b><br><br>
        <?= __('screens.event_shop.note', 'Os itens irão permanecer no inventário após o evento terminar.') ?>
    </div>

    <div class="event-shop-grid">
        <?php foreach ($items as $item): ?>
            <div class="event-shop-item">
                <div class="event-item-title"><?= htmlspecialchars($item['name']) ?></div>
                <div><img src="graphic/new/inventory/<?= htmlspecialchars($item['img']) ?>" width="64" style="margin: 10px 0;" alt=""></div>
                <div class="event-item-desc"><?= $item['desc'] ?></div>
                <div class="event-item-price">
                    <img src="<?= htmlspecialchars($currency_icon) ?>" width="16" class="v-align-middle" alt="">
                    <?= number_format((int) $item['cost'], 0, ',', '.') ?> <?= htmlspecialchars($currency_name) ?>
                </div>
                <button class="btn-buy" onclick="buyEventShopItem(<?= (int) $item['id'] ?>, <?= (int) $item['cost'] ?>)"><?= __('screens.event_shop.buy', 'Guardar no inventário') ?></button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function buyEventShopItem(itemId, cost) {
    var label = document.getElementById('shop-currency');
    var current = parseInt(label.textContent.replace(/\./g, ''), 10) || 0;
    var currencyName = <?= json_encode($currency_name) ?>;
    var noCurrencyTpl = <?= json_encode(__('screens.event_shop.no_currency', 'Não tens {currency} suficientes.')) ?>;
    var confirmTpl = <?= json_encode(__('screens.event_shop.confirm_buy', 'Queres comprar este item por {cost} {currency}?')) ?>;

    if (current < cost) {
        UI.ErrorMessage(noCurrencyTpl.replace('{currency}', currencyName));
        return;
    }

    var question = confirmTpl.replace('{cost}', cost).replace('{currency}', currencyName);
    if (!confirm(question)) {
        return;
    }

    $.post('game.php?village=<?= (int) $village['id'] ?>&screen=<?= htmlspecialchars($shop_screen) ?>&ajax_action=buy_item',
        { item_id: itemId, cost: cost, csrf_token: typeof csrf_token !== 'undefined' ? csrf_token : '' },
        function (res) {
            if (res.success) {
                UI.SuccessMessage(res.message);
                var newValue = parseInt(res.new_currency, 10) || 0;
                var newText = newValue.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                label.textContent = newText;
                var syncSelector = <?= json_encode($sync_selector) ?>;
                if (syncSelector && $(syncSelector).length > 0) {
                    $(syncSelector).text(newText);
                }
            } else {
                UI.ErrorMessage(res.error);
            }
        }, 'json');
}
</script>
</div>
