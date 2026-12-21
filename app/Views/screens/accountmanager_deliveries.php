<?php
/**
 * Account Manager - Deliveries Mode
 * Create and manage supply routes between villages
 */

$day_labels = [
    'monday' => __('screens.accountmanager.deliveries.monday'),
    'tuesday' => __('screens.accountmanager.deliveries.tuesday'),
    'wednesday' => __('screens.accountmanager.deliveries.wednesday'),
    'thursday' => __('screens.accountmanager.deliveries.thursday'),
    'friday' => __('screens.accountmanager.deliveries.friday'),
    'saturday' => __('screens.accountmanager.deliveries.saturday'),
    'sunday' => __('screens.accountmanager.deliveries.sunday'),
];
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES);
?>

<h3><?= __('screens.accountmanager.deliveries.title') ?></h3>

<?php if (!empty($success)): ?>
    <div class="success_box" style="margin-bottom: 15px;">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="error_box" style="margin-bottom: 15px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" id="delivery_create_form" action="game.php?village=<?= $village['id'] ?>&screen=accountmanager&mode=deliveries&action=create">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

    <table class="vis" width="100%">
        <tr>
            <th colspan="2"><?= __('screens.accountmanager.deliveries.start') ?></th>
        </tr>
        <tr>
            <td width="150"><strong><?= __('screens.accountmanager.deliveries.village') ?></strong></td>
            <td>
                <select name="source_village" style="width: 300px;">
                    <option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>
                    <?php if (!empty($villages)): ?>
                        <?php foreach ($villages as $v): ?>
                            <option value="<?= $v['id'] ?>">
                                <?= htmlspecialchars($v['name']) ?> (<?= $v['x'] ?>|<?= $v['y'] ?>) K<?= $v['continent'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <div class="float-right">
                    <a href="#" id="link_src_recent"><?= __('screens.accountmanager.deliveries.last_villages') ?></a><br>
                    <a href="#" id="link_src_history"><?= __('screens.accountmanager.deliveries.history') ?></a>
                </div>
            </td>
        </tr>
    </table>

    <br>

    <table class="vis" width="100%">
        <tr>
            <th colspan="2"><?= __('screens.accountmanager.deliveries.target') ?></th>
        </tr>
        <tr>
            <td width="150"><strong><?= __('screens.accountmanager.deliveries.village') ?></strong></td>
            <td>
                <select name="target_village" style="width: 300px;">
                    <option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>
                    <?php if (!empty($villages)): ?>
                        <?php foreach ($villages as $v): ?>
                            <option value="<?= $v['id'] ?>">
                                <?= htmlspecialchars($v['name']) ?> (<?= $v['x'] ?>|<?= $v['y'] ?>) K<?= $v['continent'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <div class="float-right">
                    <a href="#" id="link_tgt_own"><?= __('screens.accountmanager.deliveries.your_villages') ?></a><br>
                    <a href="#" id="link_tgt_history"><?= __('screens.accountmanager.deliveries.history') ?></a>
                </div>
            </td>
        </tr>
    </table>

    <br>

    <table class="vis" width="100%">
        <tr>
            <th colspan="2"><?= __('screens.accountmanager.deliveries.resources') ?></th>
        </tr>
        <tr>
            <td width="150">
                <img src="graphic/icons/wood.png" class="v-align-middle" /> <strong><?= __('screens.accountmanager.deliveries.wood') ?></strong>
            </td>
            <td>
                <input type="number" name="wood" value="0" min="0" style="width: 100px;">
            </td>
        </tr>
        <tr>
            <td>
                <img src="graphic/icons/stone.png" class="v-align-middle" /> <strong><?= __('screens.accountmanager.deliveries.clay') ?></strong>
            </td>
            <td>
                <input type="number" name="clay" value="0" min="0" style="width: 100px;">
            </td>
        </tr>
        <tr>
            <td>
                <img src="graphic/icons/iron.png" class="v-align-middle" /> <strong><?= __('screens.accountmanager.deliveries.iron') ?></strong>
            </td>
            <td>
                <input type="number" name="iron" value="0" min="0" style="width: 100px;">
                <small style="margin-left: 10px; color: #666;"><?= __('screens.accountmanager.deliveries.min_resources_hint', 'Mínimo 500 no total.') ?></small>
            </td>
        </tr>
    </table>

    <br>

    <table class="vis" width="100%">
        <tr>
            <th colspan="8"><?= __('screens.accountmanager.deliveries.days_time') ?></th>
        </tr>
        <tr>
            <td><input type="checkbox" name="days[]" value="monday" id="day_mon"><label for="day_mon"><?= __('screens.accountmanager.deliveries.monday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="tuesday" id="day_tue"><label for="day_tue"><?= __('screens.accountmanager.deliveries.tuesday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="wednesday" id="day_wed"><label for="day_wed"><?= __('screens.accountmanager.deliveries.wednesday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="thursday" id="day_thu"><label for="day_thu"><?= __('screens.accountmanager.deliveries.thursday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="friday" id="day_fri"><label for="day_fri"><?= __('screens.accountmanager.deliveries.friday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="saturday" id="day_sat"><label for="day_sat"><?= __('screens.accountmanager.deliveries.saturday') ?></label></td>
            <td><input type="checkbox" name="days[]" value="sunday" id="day_sun"><label for="day_sun"><?= __('screens.accountmanager.deliveries.sunday') ?></label></td>
            <td>
                <input type="checkbox" name="all_days" id="all_days"><label for="all_days"><?= __('screens.accountmanager.deliveries.all_days') ?></label>

                <strong style="margin-left: 20px;"><?= __('screens.accountmanager.deliveries.time') ?></strong>
                <input type="time" name="time" value="00:00" style="width: 80px;">

                <img src="graphic/new/questionmark.webp" style="background-position: 0 0; width: 14px; height: 14px;"
                    alt="<?= __('screens.accountmanager.deliveries.info') ?>">
            </td>
        </tr>
    </table>

    <br>

    <div class="text-center">
        <input type="hidden" name="h" value="<?= $hkey ?>">
        <button type="submit" class="btn"><?= __('screens.accountmanager.deliveries.create') ?></button>
    </div>
</form>

<br>

<h3><?= __('screens.accountmanager.deliveries.routes_title', 'Rotas de abastecimento') ?></h3>

<form method="post" action="game.php?village=<?= $village['id'] ?>&screen=accountmanager&mode=deliveries&action=execute_now" style="margin-bottom: 15px;">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <button type="submit" class="btn"><?= __('screens.accountmanager.deliveries.execute_now', '⚡ Executar Agora') ?></button>
</form>

<table class="vis" width="100%">
    <tr>
        <th><?= __('screens.accountmanager.deliveries.source', 'Origem') ?></th>
        <th><?= __('screens.accountmanager.deliveries.target', 'Destino') ?></th>
        <th><?= __('screens.accountmanager.deliveries.resources') ?></th>
        <th><?= __('screens.accountmanager.deliveries.days', 'Dias') ?></th>
        <th><?= __('screens.accountmanager.deliveries.time') ?></th>
        <th><?= __('screens.accountmanager.deliveries.last_executed', 'Último envio') ?></th>
        <th width="90"><?= __('screens.accountmanager.deliveries.actions', 'Ações') ?></th>
    </tr>
    <?php if (empty($routes)): ?>
        <tr>
            <td colspan="7" class="text-center" style="padding: 20px; color: #999;">
                <?= __('screens.accountmanager.deliveries.no_routes', 'Ainda não existem rotas de abastecimento.') ?>
            </td>
        </tr>
    <?php else: ?>
        <?php foreach ($routes as $route): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($route['source_name'] ?? ('#' . $route['source_village_id'])) ?>
                    <?php if (isset($route['source_x'], $route['source_y'])): ?>
                        (<?= $route['source_x'] ?>|<?= $route['source_y'] ?>)
                    <?php endif; ?>
                </td>
                <td>
                    <?= htmlspecialchars($route['target_name'] ?? ('#' . $route['target_village_id'])) ?>
                    <?php if (isset($route['target_x'], $route['target_y'])): ?>
                        (<?= $route['target_x'] ?>|<?= $route['target_y'] ?>)
                    <?php endif; ?>
                </td>
                <td>
                    <?= __('screens.accountmanager.deliveries.wood') ?> <?= number_format((int) $route['wood']) ?><br>
                    <?= __('screens.accountmanager.deliveries.clay') ?> <?= number_format((int) $route['clay']) ?><br>
                    <?= __('screens.accountmanager.deliveries.iron') ?> <?= number_format((int) $route['iron']) ?>
                </td>
                <td>
                    <?php
                    $labels = [];
                    foreach ($route['days_list'] as $day) {
                        $labels[] = $day_labels[$day] ?? $day;
                    }
                    echo htmlspecialchars(implode(', ', $labels));
                    ?>
                </td>
                <td><?= htmlspecialchars(substr((string) $route['time'], 0, 5)) ?></td>
                <td>
                    <?= !empty($route['last_executed'])
                        ? htmlspecialchars($route['last_executed'])
                        : __('screens.accountmanager.deliveries.never', 'Nunca') ?>
                </td>
                <td>
                    <form method="post" action="game.php?village=<?= $village['id'] ?>&screen=accountmanager&mode=deliveries&action=remove" style="display: inline;" onsubmit="return confirm('<?= htmlspecialchars(__('screens.accountmanager.deliveries.confirm_remove', 'Remover esta rota de abastecimento?'), ENT_QUOTES) ?>');">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="route_id" value="<?= (int) $route['id'] ?>">
                        <button type="submit" class="btn"><?= __('screens.accountmanager.deliveries.remove', 'Remover') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<script>
    // Toggle all days checkbox
    const allDaysCheckbox = document.getElementById('all_days');
    const dayCheckboxes = document.querySelectorAll('input[name="days[]"]');
    allDaysCheckbox.addEventListener('change', function () {
        dayCheckboxes.forEach(cb => cb.checked = this.checked);
    });
    dayCheckboxes.forEach(cb => cb.addEventListener('change', function () {
        allDaysCheckbox.checked = Array.from(dayCheckboxes).every(c => c.checked);
    }));

    // Source village filters
    const sourceSelect = document.querySelector('select[name="source_village"]');
    const sourceOptions = Array.from(sourceSelect.options).slice(1); // Skip first "Escolher aldeia..."

    // Últimas aldeias - Show recently used source villages
    document.getElementById('link_src_recent').addEventListener('click', function (e) {
        e.preventDefault();
        const recent = JSON.parse(localStorage.getItem('recentSourceVillages') || '[]');
        if (recent.length === 0) {
            alert('<?= __('screens.accountmanager.deliveries.alert_no_recent_src') ?>');
            return;
        }

        sourceSelect.innerHTML = '<option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>';
        sourceOptions.forEach(opt => {
            if (recent.includes(opt.value)) {
                sourceSelect.appendChild(opt.cloneNode(true));
            }
        });
    });

    // Histórico - Show history of source villages
    document.getElementById('link_src_history').addEventListener('click', function (e) {
        e.preventDefault();
        sourceSelect.innerHTML = '<option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>';
        sourceOptions.forEach(opt => sourceSelect.appendChild(opt.cloneNode(true)));
    });

    // Target village filters
    const targetSelect = document.querySelector('select[name="target_village"]');
    const targetOptions = Array.from(targetSelect.options).slice(1);

    // As suas aldeias - Show only user villages (already default)
    document.getElementById('link_tgt_own').addEventListener('click', function (e) {
        e.preventDefault();
        targetSelect.innerHTML = '<option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>';
        targetOptions.forEach(opt => targetSelect.appendChild(opt.cloneNode(true)));
    });

    // Histórico - Show history of target villages
    document.getElementById('link_tgt_history').addEventListener('click', function (e) {
        e.preventDefault();
        const recent = JSON.parse(localStorage.getItem('recentTargetVillages') || '[]');
        if (recent.length === 0) {
            alert('<?= __('screens.accountmanager.deliveries.alert_no_recent_tgt') ?>');
            return;
        }

        targetSelect.innerHTML = '<option value=""><?= __('screens.accountmanager.deliveries.choose_village') ?></option>';
        targetOptions.forEach(opt => {
            if (recent.includes(opt.value)) {
                targetSelect.appendChild(opt.cloneNode(true));
            }
        });
    });

    // Save to history when the create form is submitted
    document.getElementById('delivery_create_form').addEventListener('submit', function () {
        const sourceValue = sourceSelect.value;
        const targetValue = targetSelect.value;

        if (sourceValue) {
            let recent = JSON.parse(localStorage.getItem('recentSourceVillages') || '[]');
            if (!recent.includes(sourceValue)) {
                recent.unshift(sourceValue);
                recent = recent.slice(0, 10);
                localStorage.setItem('recentSourceVillages', JSON.stringify(recent));
            }
        }

        if (targetValue) {
            let recent = JSON.parse(localStorage.getItem('recentTargetVillages') || '[]');
            if (!recent.includes(targetValue)) {
                recent.unshift(targetValue);
                recent = recent.slice(0, 10);
                localStorage.setItem('recentTargetVillages', JSON.stringify(recent));
            }
        }
    });
</script>
