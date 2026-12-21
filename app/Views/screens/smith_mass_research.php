<?php
/**
 * Ferreiro - Pesquisa em todas as aldeias (mode=mass_research)
 */
$st_active = 'all_villages';
$mass = $mass ?? [];
$rows = $mass['rows'] ?? [];
$tech_units = array_keys($research);
$tech_max = (int) ($mass['tech_max'] ?? 10);
$mr_unit_widths = [];
foreach ($tech_units as $mr_u) {
    $mr_unit_widths[$mr_u] = 56;
}
foreach ($rows as $mr_row) {
    $mr_qcounts = array_count_values($mr_row['queued_units'] ?? []);
    foreach ($mr_qcounts as $mr_u => $mr_cnt) {
        if ($mr_cnt > 1 && isset($mr_unit_widths[$mr_u])) {
            $mr_unit_widths[$mr_u] = 84;
        }
    }
}
$group_id = (int) ($mass['group_id'] ?? 0);
$only = !empty($mass['only']);
$per_page = (int) ($mass['per_page'] ?? 100);
$page = (int) ($mass['page'] ?? 1);
$pages = (int) ($mass['pages'] ?? 1);
$hkey = $session['hkey'] ?? '';

$mr_base = !empty($mass_embed)
    ? 'game.php?village=' . $village['id'] . '&screen=accountmanager&mode=research'
    : 'game.php?village=' . $village['id'] . '&screen=smith&mode=mass_research';
$mr_filter = '&group=' . $group_id . '&only=' . ($only ? '1' : '0') . '&per_page=' . $per_page;
$mr_pager = function ($p) use ($mr_base, $mr_filter) {
    return $mr_base . $mr_filter . '&page=' . (int) $p;
};
?>
<style>
    .mr-wrap { font-size: 11px; line-height: 1.35; }
    .mr-groupsel { padding: 2px 6px; }
    .mr-groupsel b { color: #3d2b12; }
    .mr-groupsel a { color: #5c3317; }
    .mr-groupsel > * + * { margin-left: 7px; }
    .mr-filter { padding: 3px 2px 5px; }
    .mr-filter .mr-line { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 2px 0; }
    .mr-filter label { cursor: pointer; }
    .mr-filter input[type="number"] { width: 60px; height: 18px; font-size: 11px; padding: 0 3px; }
    .mr-filter .btn { font-size: 11px; padding: 1px 8px; }
    .mr-pager { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; margin: 4px 0 6px; }
    .mr-pager a, .mr-pager b { display: inline-block; padding: 1px 7px; border: 1px solid #c1a264; background: #f7eed3; color: #5c3317; text-decoration: none; font-size: 11px; }
    .mr-pager b { background: #efb45a; border-color: #b08a3e; color: #3d2b12; }
    .mr-pager .mr-muted { color: #7a6a4a; }
    .mr-scroll { max-height: calc(100vh - 600px); min-height: 400px; overflow: auto; border: 1px solid #c8a86a; }
    .mr-wrap .mr-table thead th { position: sticky; top: 0; z-index: 2; }
    .mr-wrap .mr-table thead th.mr-th-village { left: 0; z-index: 3; }
    .mr-table td.mr-village { position: sticky; left: 0; z-index: 1; }
    .mr-table-foot { border-top: 0 !important; }
    .mr-blocked img { opacity: 0.45; }
    .mr-table { width: 100%; min-width: 860px; border-collapse: collapse; table-layout: fixed; border: 1px solid #c8a86a; }
    .mr-wrap .mr-table { overflow: visible !important; }
    .mr-wrap .mr-table th { background: #d9b876 !important; color: #3d2b12 !important; font-family: Verdana, Geneva, sans-serif !important; font-size: 12px !important; font-weight: bold !important; text-align: center; padding: 4px 3px !important; border: 1px solid #c8a86a !important; text-shadow: none !important; box-shadow: none !important; line-height: 16px; letter-spacing: 0; }
    .mr-wrap .mr-table th.mr-th-village { text-align: left; padding-left: 8px !important; width: 170px; }
    .mr-wrap .mr-table th.mr-th-unit { width: 56px; }
    .mr-wrap .mr-table th.mr-th-queue { width: 56px; }
    .mr-wrap .mr-table th.mr-th-missing { width: 132px; }
    .mr-wrap .mr-table td { background: #f4e4bc !important; border: 1px solid #ecd7ac; padding: 2px 3px; font-size: 11px; line-height: 18px; }
    .mr-table td.mr-village { text-align: left; padding-left: 8px; }
    .mr-table td.mr-village a { color: #603000; font-weight: bold; text-decoration: none; white-space: nowrap; font-size: 12px; }
    .mr-table td.mr-village small { font-size: 10px; color: #7a5a2a; margin-left: 2px; }
    .mr-filter .mr-count { color: #7a6a4a; }
    .mr-table td.mr-queue { text-align: center; }
    .mr-table td.mr-misscell { text-align: left; }
    .mr-unit { text-align: center; white-space: nowrap; }
    .mr-unit img { width: 18px; height: 18px; vertical-align: middle; }
    .mr-cell-link { display: inline-block !important; width: 20px !important; min-width: 20px !important; max-width: 20px !important; height: 20px !important; padding: 0 !important; margin: 0 0 0 3px !important; vertical-align: middle; line-height: 0 !important; text-decoration: none !important; position: relative; background: #f7eed3 !important; border: 1px solid #a97b2e !important; border-radius: 3px !important; }
    .mr-cell-link img { display: block; width: 15px !important; height: 15px !important; margin: 2px auto 0 auto; border: none; }
    .mr-cell-link:hover { background: #c1a264 !important; border-color: #7d510f !important; }
    .mr-mark { display: inline-block; width: 10px; height: 10px; margin-left: 3px; vertical-align: middle; line-height: 0; }
    .mr-mark img { display: block; width: 10px !important; height: 10px !important; margin: 0; border: none; }
    .mr-legend { margin: 4px 0 8px; padding: 0; font-size: 11px; color: #5a4a2f; background: none !important; }
    .mr-legend .lg { display: inline-block; margin: 0 12px 0 0; white-space: nowrap; }
    .mr-legend .lg img { width: 10px; height: 10px; vertical-align: -1px; margin-right: 4px; border: none; }
    .mr-legend .lg img[src$="research.png"] { width: 15px; height: 15px; vertical-align: -3px; }
    .mr-n { display: inline-block; min-width: 12px; text-align: right; font-size: 12px; color: #3d2b12; vertical-align: middle; }
    .mr-q { font-size: 11px; color: #3d2b12; vertical-align: middle; margin-left: 1px; cursor: help; }
    .mr-missing { color: #7a6a4a; }
    .mr-missing.mr-done { color: #5c3317; }
    .mr-missing.mr-full { color: #8b1a1a; }
    .mr-ml { display: inline-block; margin: 0 5px 1px 0; font-size: 10px; white-space: nowrap; color: #3d2b12; }
    .mr-ml img { width: 14px !important; height: 14px !important; vertical-align: -3px; margin: 0 1px 0 0; border: none; }
    .mr-ml b { font-weight: bold; }
    .mr-model { width: 100%; margin-top: 10px; }
    .mr-model td, .mr-model th { vertical-align: middle; }
    .mr-model .mr-lbl { width: 260px; }
    .mr-model .mr-inline { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .mr-model select { height: auto; min-height: 22px; padding: 1px 2px; font-size: 11px; line-height: 16px; }
    .mr-model .btn { font-size: 11px; padding: 1px 8px; }
    .mr-model input[type="number"] { width: 44px; height: 20px; font-size: 11px; padding: 0 3px; text-align: center; }
    .mr-model input[type="text"] { width: 150px; height: 22px; font-size: 11px; padding: 0 4px; }
    .mr-model .mr-units { display: flex; flex-wrap: wrap; gap: 4px 16px; margin-bottom: 8px; }
    .mr-model .mr-u { display: inline-flex; align-items: center; gap: 3px; }
    .mr-model .mr-u img { width: 18px; height: 18px; }
    .mr-model .mr-saved { color: #2f8f24; }
</style>

<div class="mr-wrap">
    <?php include __DIR__ . '/../components/smith_tabs.php'; ?>

    <table width="100%" class="vis" cellpadding="1" cellspacing="2" border="0">
        <tr>
            <td class="mr-groupsel">
                <b><?= __('screens.smith.mass_group') ?></b>
                <?php if ($group_id === 0): ?>
                    <b>[<?= __('screens.smith.mass_all_groups') ?>]</b>
                <?php else: ?>
                    <a href="<?= $mr_base ?>&group=0&only=<?= $only ? '1' : '0' ?>&per_page=<?= $per_page ?>"><?= __('screens.smith.mass_all_groups') ?></a>
                <?php endif; ?>
                <?php foreach (($mass['groups_list'] ?? []) as $mr_g): ?>
                    <?php if ((int) $mr_g['id'] === $group_id): ?>
                        <b>[<?= htmlspecialchars($mr_g['name']) ?>]</b>
                    <?php else: ?>
                        <a href="<?= $mr_base ?>&group=<?= (int) $mr_g['id'] ?>&only=<?= $only ? '1' : '0' ?>&per_page=<?= $per_page ?>"><?= htmlspecialchars($mr_g['name']) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </td>
        </tr>
    </table>

    <?php if ($done !== null): ?>
        <div class="success"><?= __('screens.smith.mass_started', ['count' => (int) $done]) ?></div>
    <?php endif; ?>

    <?php if ($result === 'invalid_key'): ?>
        <div class="error"><?= __('screens.smith.result_invalid_key') ?></div>
    <?php endif; ?>

    <form action="game.php" method="get" class="mr-filter">
        <input type="hidden" name="village" value="<?= $village['id'] ?>" />
        <?php if (!empty($mass_embed)): ?>
            <input type="hidden" name="screen" value="accountmanager" />
            <input type="hidden" name="mode" value="research" />
        <?php else: ?>
            <input type="hidden" name="screen" value="smith" />
            <input type="hidden" name="mode" value="mass_research" />
        <?php endif; ?>
        <input type="hidden" name="group" value="<?= $group_id ?>" />

        <div class="mr-line">
            <label>
                <input type="checkbox" name="only" value="1" <?= $only ? 'checked="checked"' : '' ?>
                    onchange="this.form.submit();" />
                <?= __('screens.smith.mass_only_can') ?>
            </label>

            <span class="mr-count"><?= (int) ($mass['total_villages'] ?? 0) ?> <?= __('screens.smith.mass_villages') ?></span>

            <label for="mr-per-page"><?= __('screens.smith.mass_per_page') ?></label>
            <input type="number" id="mr-per-page" name="per_page" min="10" max="500" step="10"
                value="<?= $per_page ?>" />
            <input type="submit" class="btn" value="<?= __('screens.smith.mass_ok') ?>" />
        </div>
    </form>

    <?php if ($pages > 1): ?>
        <div class="mr-pager">
            <?php if ($page > 1): ?>
                <a href="<?= $mr_pager($page - 1) ?>">&lsaquo;</a>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $pages; $p++): ?>
                <?php if ($p === $page): ?>
                    <b><?= $p ?></b>
                <?php else: ?>
                    <a href="<?= $mr_pager($p) ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
                <a href="<?= $mr_pager($page + 1) ?>">&rsaquo;</a>
            <?php endif; ?>
            <span class="mr-muted"><?= $page ?> / <?= $pages ?></span>
        </div>
    <?php endif; ?>

    <?php if (empty($rows)): ?>
        <p><?= __('screens.smith.mass_no_villages') ?></p>
    <?php else: ?>
        <div class="mr-scroll">
        <table width="100%" class="vis mr-table" cellpadding="1" cellspacing="2" border="0">
            <colgroup>
                <col style="width: 170px" />
                <?php foreach ($tech_units as $unit): ?><col data-u="<?= htmlspecialchars($unit) ?>" style="width: <?= $mr_unit_widths[$unit] ?? 56 ?>px" /><?php endforeach; ?>
                <col style="width: 56px" />
                <col style="width: 132px" />
            </colgroup>
            <thead>
            <tr>
                <th class="mr-th-village"><?= __('screens.smith.village') ?></th>
                <?php foreach ($tech_units as $unit): ?>
                    <th class="mr-th-unit mr-unit" title="<?= $cl_units->get_name($unit) ?>">
                        <img src="graphic/unit/<?= str_replace('unit_', '', $unit) ?>.png" alt="" />
                    </th>
                <?php endforeach; ?>
                <th class="mr-th-queue"><?= __('screens.smith.mass_queue') ?></th>
                <th class="mr-th-missing"><?= __('screens.smith.mass_missing') ?></th>
            </tr>
            </thead>
            <tbody>

            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="mr-village">
                        <a href="game.php?village=<?= (int) $row['id'] ?>&screen=smith"><?= htmlspecialchars($row['name']) ?></a>
                        <small>(<?= (int) $row['x'] ?>|<?= (int) $row['y'] ?>)</small>
                    </td>
                    <?php foreach ($tech_units as $unit): ?><?= $row['cells'][$unit] ?? '' ?><?php endforeach; ?>
                    <td class="mr-queue"><?= (int) $row['queued'] ?>/<?= $tech_max ?></td>
                    <td class="mr-misscell"><?= $row['missing_html'] ?? '-' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <table width="100%" class="vis mr-table mr-table-foot" cellpadding="1" cellspacing="2" border="0">
            <colgroup>
                <col style="width: 170px" />
                <?php foreach ($tech_units as $unit): ?><col data-u="<?= htmlspecialchars($unit) ?>" style="width: <?= $mr_unit_widths[$unit] ?? 56 ?>px" /><?php endforeach; ?>
                <col style="width: 56px" />
                <col style="width: 132px" />
            </colgroup>
            <tr>
                <td><b><?= __('screens.smith.mass_researched_in') ?></b></td>
                <?php foreach ($tech_units as $unit): ?>
                    <td class="mr-unit"><b><?= (int) ($mass['unit_researched'][$unit] ?? 0) ?>/<?= (int) ($mass['total_villages'] ?? 0) ?></b>
                    </td>
                <?php endforeach; ?>
                <td colspan="2"></td>
            </tr>
        </table>

        <div class="mr-legend">
            <span class="lg"><img src="graphic/overview/research.png" alt="" /><?= __('screens.smith.legend_can') ?></span>
            <span class="lg"><img src="graphic/overview/prod_running.png" alt="" /><?= __('screens.smith.legend_queue') ?></span>
            <span class="lg"><img src="graphic/overview/prod_finish.png" alt="" /><?= __('screens.smith.legend_researched') ?></span>
            <span class="lg"><img src="graphic/overview/prod_avail.png" alt="" /><?= __('screens.smith.legend_waiting') ?></span>
            <span class="lg"><img src="graphic/overview/prod_impossible.png" alt="" /><?= __('screens.smith.legend_missing') ?></span>
        </div>

        <?php if ($pages > 1): ?>
            <div class="mr-pager">
                <?php if ($page > 1): ?>
                    <a href="<?= $mr_pager($page - 1) ?>">&lsaquo;</a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $pages; $p++): ?>
                    <?php if ($p === $page): ?>
                        <b><?= $p ?></b>
                    <?php else: ?>
                        <a href="<?= $mr_pager($p) ?>"
                            style="border-color:#b08a3e;color:#b08a3e;background:#f7eed3;"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $pages): ?>
                    <a href="<?= $mr_pager($page + 1) ?>">&rsaquo;</a>
                <?php endif; ?>
                <span class="mr-muted"><?= $page ?> / <?= $pages ?></span>
            </div>
        <?php endif; ?>

        <?php $vids = array_map(function ($row) { return (int) $row['id']; }, $rows); ?>

        <table class="vis mr-model" width="100%">
            <tr>
                <th colspan="2"><?= __('screens.smith.mass_page_block', ['count' => count($rows)]) ?></th>
            </tr>
            <tr class="row_a">
                <td class="mr-lbl"><?= __('screens.smith.mass_research_listed') ?></td>
                <td>
                    <form action="<?= $mr_base ?>&action=mass_research_now" method="post" class="mr-inline">
                        <input type="hidden" name="h" value="<?= $hkey ?>" />
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" />
                        <?php foreach ($vids as $vid): ?>
                            <input type="hidden" name="vids[]" value="<?= $vid ?>" />
                        <?php endforeach; ?>

                        <select name="unit">
                            <option value="all"><?= __('screens.smith.mass_all_affordable') ?></option>
                            <?php foreach ($tech_units as $unit): ?>
                                <option value="<?= $unit ?>"><?= __('screens.smith.mass_one_level', ['unit' => $cl_units->get_name($unit)]) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="submit" class="btn" value="<?= __('screens.smith.mass_research_btn') ?>" />
                    </form>
                </td>
            </tr>
            <tr class="row_b">
                <td class="mr-lbl"><?= __('screens.smith.mass_model') ?></td>
                <td>
                    <div class="mr-inline">
                        <select id="mr-model"></select>
                        <input type="button" class="btn" value="<?= __('screens.smith.mass_apply') ?>"
                            onclick="mrModelApply()" />
                    </div>
                </td>
            </tr>
            <tr class="row_a">
                <td class="mr-lbl"><?= __('screens.smith.mass_targets') ?></td>
                <td>
                    <form id="mr-targets" action="<?= $mr_base ?>&action=apply_targets" method="post">
                        <input type="hidden" name="h" value="<?= $hkey ?>" />
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" />
                        <?php foreach ($vids as $vid): ?>
                            <input type="hidden" name="vids[]" value="<?= $vid ?>" />
                        <?php endforeach; ?>

                        <div class="mr-units">
                            <?php foreach ($tech_units as $unit): ?>
                                <span class="mr-u" title="<?= $cl_units->get_name($unit) ?>">
                                    <img src="graphic/unit/<?= str_replace('unit_', '', $unit) ?>.png" alt="" />
                                    <input type="number" name="levels[<?= $unit ?>]" min="0" max="<?= $tech_max ?>"
                                        step="1" value="0" />
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <div class="mr-inline">
                            <input type="submit" class="btn" value="<?= __('screens.smith.mass_apply') ?>" />
                            <input type="text" id="mr-model-name" maxlength="40"
                                placeholder="<?= __('screens.smith.mass_model_name') ?>" />
                            <input type="button" class="btn" id="mr-model-save"
                                value="<?= __('screens.smith.mass_save_model') ?>" onclick="mrModelSave()" />
                            <span class="mr-saved" id="mr-model-saved"></span>
                        </div>
                    </form>
                </td>
            </tr>
        </table>

        <script>
            (function () {
                var KEY = 'mass_research_models';
                var MAX = <?= (int) $tech_max ?>;

                function loadModels() {
                    try { return JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) { return {}; }
                }
                function saveModels(m) {
                    try { localStorage.setItem(KEY, JSON.stringify(m)); } catch (e) { }
                }
                function inputs() {
                    return Array.prototype.slice.call(document.querySelectorAll('#mr-targets input[type="number"]'));
                }
                function fillSelect() {
                    var sel = document.getElementById('mr-model');
                    if (!sel) { return; }
                    var keep = sel.value;
                    sel.innerHTML = '';
                    sel.add(new Option('full', '__full'));
                    var models = loadModels();
                    Object.keys(models).sort().forEach(function (n) { sel.add(new Option(n, n)); });
                    if (keep) { sel.value = keep; }
                }
                window.mrModelApply = function () {
                    var sel = document.getElementById('mr-model');
                    var form = document.getElementById('mr-targets');
                    if (!sel || !form) { return; }
                    if (sel.value === '__full') {
                        inputs().forEach(function (i) { i.value = MAX; });
                    } else {
                        var models = loadModels();
                        var model = models[sel.value];
                        if (!model) { return; }
                        inputs().forEach(function (i) {
                            if (model[i.name] !== undefined) { i.value = model[i.name]; }
                        });
                    }
                    form.submit();
                };
                window.mrModelSave = function () {
                    var nameInput = document.getElementById('mr-model-name');
                    var name = (nameInput && nameInput.value ? nameInput.value : '').trim();
                    if (!name) { return; }
                    var levels = {};
                    inputs().forEach(function (i) { levels[i.name] = i.value; });
                    var models = loadModels();
                    models[name] = levels;
                    saveModels(models);
                    fillSelect();
                    document.getElementById('mr-model').value = name;
                    var msg = document.getElementById('mr-model-saved');
                    if (msg) { msg.textContent = <?= json_encode(__('screens.smith.mass_model_saved')) ?>; }
                };
                fillSelect();

                // Alarga a coluna da unidade quando uma celula mostra x2, x3, etc.
                function mrFitUnitCols() {
                    var need = {};
                    var cells = document.querySelectorAll('.mr-wrap .mr-table tbody td.mr-unit[data-u]');
                    for (var i = 0; i < cells.length; i++) {
                        if (cells[i].querySelector('.mr-q')) {
                            need[cells[i].getAttribute('data-u')] = true;
                        }
                    }
                    var cols = document.querySelectorAll('.mr-wrap .mr-table col[data-u]');
                    for (var j = 0; j < cols.length; j++) {
                        var u = cols[j].getAttribute('data-u');
                        cols[j].style.width = (need[u] ? 84 : 56) + 'px';
                    }
                }
                mrFitUnitCols();

                // Pesquisar um nivel sem recarregar a pagina: atualiza a celula, a fila e Faltando.
                // Quando a pesquisa termina, a celula e pedida outra vez e o botao volta.
                var mrTimers = {};

                function mrUpdateCell(href, row, unit, isClick) {
                    var url = href + (isClick ? '&ajax=1' : '&ajax=state');
                    fetch(url, {
                        credentials: 'same-origin',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(function (r) {
                        return r.json();
                    }).then(function (d) {
                        if (!d) { if (isClick) { window.location.href = href; } return; }
                        if (isClick && !d.ok) { window.location.href = href; return; }

                        var q = row.querySelector('.mr-queue');
                        if (q && typeof d.queue === 'number') { q.textContent = d.queue + '/' + d.limit; }
                        var m = row.querySelector('.mr-misscell');
                        if (m && typeof d.missing_html === 'string') { m.innerHTML = d.missing_html; }

                        var cell = row.querySelector('.mr-unit[data-u="' + unit + '"]');
                        if (cell && typeof d.cell_html === 'string') { cell.outerHTML = d.cell_html; }
                        mrFitUnitCols();

                        if (mrTimers[href]) { clearTimeout(mrTimers[href]); delete mrTimers[href]; }
                        if (d.remain > 0) {
                            mrTimers[href] = setTimeout(function () {
                                delete mrTimers[href];
                                mrUpdateCell(href, row, unit, false);
                            }, (d.remain + 1) * 1000);
                        }
                    }).catch(function () {
                        if (isClick) { window.location.href = href; }
                    });
                }

                document.addEventListener('click', function (e) {
                    var link = e.target && e.target.closest ? e.target.closest('a.mr-cell-link') : null;
                    if (!link) { return; }
                    e.preventDefault();
                    var cell = link.closest('td');
                    var row = cell ? cell.parentNode : null;
                    if (!row) { return; }
                    mrUpdateCell(link.getAttribute('href'), row, cell.getAttribute('data-u'), true);
                });

                function fitBox() {
                    var box = document.querySelector('.mr-scroll');
                    var foot = document.querySelector('.mr-table-foot');
                    if (!box || !foot) { return; }
                    var bar = document.getElementById('footer');
                    var legend = document.querySelector('.mr-legend');
                    var barH = (bar ? bar.offsetHeight : 0) + (legend ? legend.offsetHeight : 0);
                    var top = box.getBoundingClientRect().top + window.pageYOffset;
                    var h = window.innerHeight - top - foot.offsetHeight - barH - 18;
                    box.style.maxHeight = (h > 420 ? h : 420) + 'px';
                }
                window.addEventListener('load', fitBox);
                window.addEventListener('resize', fitBox);
                setTimeout(fitBox, 400);
            })();
        </script>
    <?php endif; ?>
</div>
