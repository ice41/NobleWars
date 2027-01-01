<?php
// Helper functions
if (!function_exists('format_number')) {
    function format_number($number)
    {
        return number_format($number, 0, '.', '.');
    }
}

if (!function_exists('format_time')) {
    function format_time($seconds)
    {
        $seconds = (int) $seconds;
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;
        return sprintf("%02d:%02d:%02d", $hours, $minutes, $secs);
    }
}

$dbname = 'main';
$lvl = $village[$dbname] ?? 0;
$max = $cl_builds->get_maxstage($dbname);

// Helper to determine building image suffix (1, 2, or 3)
if (!function_exists('get_building_suffix')) {
    function get_building_suffix($lvl, $max)
    {
        if ($max <= 1)
            return 1;
        if ($max <= 3)
            return max(1, min((int) $lvl, (int) $max));
        $prc = $lvl / $max;
        if ($prc > 0.5)
            return 3;
        if ($prc > 0.2)
            return 2;
        return 1;
    }
}
$suffix = get_building_suffix($lvl, $max);
?>

<table>
    <tr>
        <td>
            <img src="graphic/big_buildings/<?= $dbname ?><?= $suffix ?>.webp"
                title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
        </td>
        <td>
            <h2><?= $cl_builds->get_name($dbname) ?>
                (<?php if (($village[$dbname] ?? 0) > 0): ?><?= __('screens.main.level') ?>
                    <?= $village[$dbname] ?><?php else: ?>     <?= __('screens.main.not_built') ?><?php endif; ?>)
            </h2>
            <?= $cl_builds->get_description_bydbname($dbname) ?>
        </td>
    </tr>
</table>
<br />

<?php if ($display_modes): ?>
    <table class="vis modemenu">
        <tbody>
            <tr>
                <?php foreach ($modes as $modename => $modephp): ?>
                    <?php if ($modephp === $mode): ?>
                        <td class="selected" width="100"><a
                                href="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;mode=<?= $modephp ?>"><?= $modename ?>
                            </a></td>
                    <?php else: ?>
                        <td width="100"><a
                                href="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;mode=<?= $modephp ?>"><?= $modename ?>
                            </a></td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($mode === 'build'): ?>

    <?php /* BUILD QUEUE */ ?>
    <?php if ($num_do_build > 0): ?>
        <table class="vis">
            <tbody class="ui-sortable" id="buildqueue">
                <tr>
                    <th class="w-23"><?= __('screens.main.build_command') ?></th>
                    <th><?= __('screens.main.duration') ?></th>
                    <th><?= __('screens.main.increase_speed') ?: 'Aumentar a velocidade' ?></th>
                    <th><?= __('screens.main.complete') ?></th>
                    <th class="w-15"><?= __('screens.main.cancel') ?></th>
                </tr>
                <?php foreach ($do_build as $id => $item): ?>
                    <?php
                    $buildname = $item['build'];
                    $stage = $item['stage'];
                    $max = $cl_builds->get_maxstage($buildname);
                    $suffix = get_building_suffix($stage, $max);
                    ?>
                    <tr class="lit nodrag buildorder_wood">
                        <td class="lit-item">
                            <img src="graphic/buildings/mid/<?= $buildname ?><?= $suffix ?>.webp"
                                title="<?= $cl_builds->get_name($buildname) ?>" class="icon-float-left" alt="">
                            <?= $cl_builds->get_name($buildname) ?> <br> <?= __('screens.main.level') ?>             <?= $item['stage'] ?>
                        </td>
                        <td class="nowrap lit-item">
                            <?php if ($id === 0): ?>
                                <span class="timer"><?= format_time($item['dauer']) ?></span>
                            <?php else: ?>
                                <?= format_time($item['dauer']) ?>
                            <?php endif; ?>
                        </td>
                        <td class="lit-item text-center">
                            <?php if ($config['premium_enabled'] ?? true): ?>
                                <?php if ($id === 0 && $item['dauer'] <= 180): ?>
                                    <a class="btn btn-confirm-yes btn-premium-build"
                                        href="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;action=instant_complete&amp;id=<?= $item['r_id'] ?>&amp;mode=build&amp;h=<?= $hkey ?>">
                                        Completar
                                    </a>
                                <?php else: ?>
                                    <a class="btn btn-btr"
                                        href="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;action=reduce_time&amp;id=<?= $item['r_id'] ?>&amp;mode=build&amp;h=<?= $hkey ?>"
                                        onclick="return nwConfirmPremiumSpeed(event, this.href, 'Desejas reduzir o tempo de construção em 50% por 10 Pontos Premium?');">
                                        Completar
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="lit-item"><?= date('d.m.Y H:i:s', $item['finished']) ?></td>
                        <td class="lit-item nowrap">
                            <a class="btn btn-cancel"
                                href="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;action=cancel&amp;id=<?= $item['r_id'] ?>&amp;mode=build&amp;h=<?= $hkey ?>"><?= __('screens.main.cancel') ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            <?php /* ADDITIONAL COSTS */ ?>
            <?php if ($num_do_build > 2): ?>
                <tr>
                    <td colspan="5">
                        <?= __('screens.main.additional_costs') ?>
                        <b><?= $cl_builds->get_buildsharpens_costs($num_do_build) ?>%</b><br />
                        <small><?= __('screens.main.additional_costs_note') ?></small>
                    </td>
                </tr>
            <?php endif; ?>
        </table>
        <br />
    <?php endif; ?>

    <?php /* DESTROY QUEUE */ ?>
    <?php
    $destroy_queued = [];
    foreach (($do_destory ?? []) as $dq) {
        $destroy_queued[$dq['build']] = ($destroy_queued[$dq['build']] ?? 0) + 1;
    }
    ?>
    <?php if ($num_do_destory > 0): ?>
        <table class="vis">
            <tbody class="ui-sortable" id="buildqueue">
                <tr>
                    <th width="250">
                        <?= __('screens.main.demolish_command') ?>
                    </th>
                    <th width="100">
                        <?= __('screens.main.duration') ?>
                    </th>
                    <th width="150">
                        <?= __('screens.main.complete') ?>
                    </th>
                    <th><?= __('screens.main.cancel') ?></th>
                </tr>
                <?php foreach ($do_destory as $id => $item): ?>
                    <?php $buildname = $item['build']; ?>
                    <?php if ($id === 0): ?>
                        <tr class="lit">
                        <?php else: ?>
                        <tr>
                        <?php endif; ?>
                        <td><img src="graphic/buildings/mid/<?= $buildname ?><?= get_building_suffix($village[$buildname] ?? 0, $cl_builds->get_maxstage($buildname)) ?>.webp"
                            title="<?= $cl_builds->get_name($buildname) ?>" class="icon-float-left" alt="" />
                        <?= $cl_builds->get_name($buildname) ?> (<?= __('screens.main.demolish_to_level', ['level' => $destroy_target ?? max(1, ($village[$buildname] ?? 0) - 1)]) ?>)</td>
                        <?php if ($id === 0): ?>
                            <?php if ($item['finished'] < ($time ?? time())): ?>
                                <td><?= format_time($item['dauer']) ?></td>
                            <?php else: ?>
                                <td><span class="timer"><?= format_time($item['dauer']) ?></span></td>
                            <?php endif; ?>
                        <?php else: ?>
                            <td><?= format_time($item['dauer']) ?></td>
                        <?php endif; ?>
                        <td><?= date('d.m.Y H:i:s', $item['finished']) ?></td>
                        <td>
                            <a href="game.php?village=<?= $village['id'] ?>&amp;screen=main&mode=build&amp;action=cancel_dest&amp;id=<?= $item['r_id'] ?>&amp;h=<?= $hkey ?>"
                                class="btn btn-cancel"><?= __('screens.main.cancel') ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br />
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <script>
            (function () {
                var msg = <?= json_encode((string) $error, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
                function showError() {
                    if (window.UI && typeof UI.ErrorMessage === 'function') {
                        UI.ErrorMessage(msg.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'), 5000);
                    } else {
                        var box = document.createElement('div');
                        box.className = 'autoHideBox error';
                        var p = document.createElement('p');
                        p.textContent = msg;
                        box.appendChild(p);
                        box.addEventListener('click', function () { box.remove(); });
                        document.body.appendChild(box);
                        setTimeout(function () { box.remove(); }, 5000);
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', showError);
                } else {
                    showError();
                }
            })();
        </script>
    <?php endif; ?>

    <style>
        #bcr-tip {
            display: none;
            position: absolute;
            z-index: 9999;
            background: #fff8e7;
            border: 1px solid #9b7b3a;
            border-radius: 4px;
            padding: 7px 10px;
            font-size: 11px;
            color: #333;
            box-shadow: 2px 3px 8px rgba(0, 0, 0, 0.35);
            pointer-events: none;
            white-space: nowrap;
            line-height: 20px;
        }
    </style>
    <script type="text/javascript">
        //<![[CDATA[
        var BuildingMain = {};
        $(document).ready(function () {
            BuildingMain.upgrade_building_link = 'game.php?village=<?= $village['id'] ?>&akcja=build&screen=main&h=<?= $hkey ?>';
            BuildingMain.downgrade_building_link = 'game.php?village=<?= $village['id'] ?>&akcja=d_build&screen=main&h=<?= $hkey ?>';
            BuildingMain.confirm_queue = false;
            BuildingMain.mode = 0;
            $('.inactive img').fadeTo(0, .5);

            // Move tooltip div to body so absolute positioning is relative to document
            if ($('#bcr-tip').length === 0) {
                $('body').append('<div id="bcr-tip"></div>');
            } else {
                $('#bcr-tip').appendTo('body');
            }

            // Tooltip HTML junto ao botão -20%
            $(document).on('mouseenter', '[data-tiphtml]', function () {
                var $el = $(this);
                var offset = $el.offset();
                var html = $el.data('tiphtml');
                $('#bcr-tip').html(html).css({
                    top: (offset.top + $el.outerHeight() + 4) + 'px',
                    left: offset.left + 'px'
                }).show();
            }).on('mouseleave', '[data-tiphtml]', function () {
                $('#bcr-tip').hide();
            });
        });
        //]]>
    </script>

    <form name="building" action="game.php?village=<?= $village['id'] ?>&screen=main&action=build&h=<?= $hkey ?>"
        method="POST">
        <div id="building_wrapper">
            <input name="id" value="-1" type="hidden" />
            <input name="reduce_cost" value="0" type="hidden" />

            <table id="buildings" class="vis nowrap">
                <tbody>
                    <tr>
                        <th style="width: 190px; min-width: 190px;"><?= __('screens.main.buildings') ?></th>
                        <th colspan="5" style="width: 52%;"><?= __('screens.main.requirements') ?></th>
                        <th class="w-14"><?= __('screens.main.build') ?></th>
                        <th class="w-8"></th>
                    </tr>
                    <?php foreach ($fulfilled_builds as $id => $dbname): ?>
                        <tr id="main_buildrow_<?= $dbname ?>">
                            <td class="text-left">
                                <?php
                                $lvl = $village[$dbname] ?? 0;
                                $max = $cl_builds->get_maxstage($dbname);
                                $suffix = get_building_suffix($lvl, $max);
                                ?>
                                <a
                                    href="game.php?village=<?= $village['id'] ?>&amp;screen=<?= $dbname ?><?= $dbname === 'market' ? '&amp;mode=other_offer' : '' ?>"><img
                                        src="graphic/buildings/mid/<?= $dbname ?><?= $suffix ?>.webp"
                                        title="<?= $cl_builds->get_name($dbname) ?>" class="icon-float-left"
                                        alt=""></a>
                                <a
                                    href="game.php?village=<?= $village['id'] ?>&amp;screen=<?= $dbname ?><?= $dbname === 'market' ? '&amp;mode=other_offer' : '' ?>"><?= $cl_builds->get_name($dbname) ?></a><br>
                                <?php if (($village[$dbname] ?? 0) > 0): ?>             <?= __('screens.main.level') ?>
                                    <?= $village[$dbname] ?> / <?= $cl_builds->get_maxstage($dbname) ?><?php $queued_levels = (int) ($counts_do_build[$dbname] ?? 0); ?><?php if ($queued_levels > 0): ?> <span style="font-weight:bold;">(+<?= $queued_levels ?>)</span><?php endif; ?>         <?php else: ?>             <?= __('screens.main.not_built') ?>         <?php endif; ?>
                            </td> <?php if ($cl_builds->get_maxstage($dbname) <= ($build_village[$dbname] ?? 0)): ?>
                                <td colspan="7" align="center" class="inactive">
                                    <?= __('screens.main.building_fully_developed') ?>
                                </td>
                            <?php else: ?>
                                <td><span class="icon header wood">
                                    </span><?php if ($cl_builds->get_wood($dbname, ($build_village[$dbname] ?? 0) + 1) > ($village['r_wood'] ?? 0)): ?>
                                        <font color="red">
                                            <?= format_number($cl_builds->get_wood($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                        </font>
                                    <?php else: ?>
                                        <?= format_number($cl_builds->get_wood($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                    <?php endif; ?>
                                </td>
                                <td><span class="icon header stone">
                                    </span><?php if ($cl_builds->get_stone($dbname, ($build_village[$dbname] ?? 0) + 1) > ($village['r_stone'] ?? 0)): ?>
                                        <font color="red">
                                            <?= format_number($cl_builds->get_stone($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                        </font>
                                    <?php else: ?>
                                        <?= format_number($cl_builds->get_stone($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                    <?php endif; ?>
                                </td>
                                <td><span class="icon header iron">
                                    </span><?php if ($cl_builds->get_iron($dbname, ($build_village[$dbname] ?? 0) + 1) > ($village['r_iron'] ?? 0)): ?>
                                        <font color="red">
                                            <?= format_number($cl_builds->get_iron($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                        </font>
                                    <?php else: ?>
                                        <?= format_number($cl_builds->get_iron($dbname, ($build_village[$dbname] ?? 0) + 1)) ?>
                                    <?php endif; ?>
                                </td>
                                <td><span
                                        class="icon header time"></span><?= format_time($cl_builds->get_time($village['main'], $dbname, ($build_village[$dbname] ?? 0) + 1, $village['userid'], $village['id'])) ?>
                                </td>
                                <td><span class="icon header population">
                                    </span><?php if ($cl_builds->get_bh($dbname, ($build_village[$dbname] ?? 0) + 1) > 0): ?><?php if ($cl_builds->get_bh($dbname, ($build_village[$dbname] ?? 0) + 1) > ($max_bh - ($village['r_bh'] ?? 0))): ?>
                                            <font color="red"><?= $cl_builds->get_bh($dbname, ($build_village[$dbname] ?? 0) + 1) ?></font>
                                        <?php else: ?>                     <?= $cl_builds->get_bh($dbname, ($build_village[$dbname] ?? 0) + 1) ?>
                                        <?php endif; ?>             <?php endif; ?>
                                </td>

                                <?php
                                // -20% discount: same calculation as the build action in MainScreen
                                $discount_lvl = ($build_village[$dbname] ?? 0) + 1;
                                $discount_surcharge = 1 + ((int) ($build_queue_surcharge ?? 0) / 100);
                                $w_base = $cl_builds->get_wood($dbname, $discount_lvl);
                                $s_base = $cl_builds->get_stone($dbname, $discount_lvl);
                                $i_base = $cl_builds->get_iron($dbname, $discount_lvl);
                                $bh_base = $cl_builds->get_bh($dbname, $discount_lvl);
                                $w_full = $w_base * $discount_surcharge;
                                $s_full = $s_base * $discount_surcharge;
                                $i_full = $i_base * $discount_surcharge;
                                $w_red = (int) floor($w_full * 0.8);
                                $s_red = (int) floor($s_full * 0.8);
                                $i_red = (int) floor($i_full * 0.8);
                                $has_ress_discount = ($village['r_wood'] >= $w_red && $village['r_stone'] >= $s_red && $village['r_iron'] >= $i_red);
                                $has_farm_discount = ($max_bh - ($village['r_bh'] ?? 0)) >= $bh_base;
                                $discount_active = $has_ress_discount && $has_farm_discount && ($config['premium_enabled'] ?? true);
                                $discount_tooltip =
                                    "<b>20% de custos reduzidos:</b><br/>" .
                                    "<span class='icon header wood'></span> <span class='discount-old-cost'>" . format_number(floor($w_full)) . "</span> " . format_number($w_red) . " " .
                                    "<span class='icon header stone'></span> <span class='discount-old-cost'>" . format_number(floor($s_full)) . "</span> " . format_number($s_red) . "<br/>" .
                                    "<span class='icon header iron'></span> <span class='discount-old-cost'>" . format_number(floor($i_full)) . "</span> " . format_number($i_red) . "<br/>" .
                                    "Custos: <img src='graphic/new/premium/coinbag_15x15.png' class='icon-12'/> 30";
                                ?>
                                <?php if (($can_build[$dbname] ?? '') === 'not_enough_ress'): ?>
                                    <td class="inactive"><span><?= __('screens.main.resources_available_at') ?> <span
                                                class="timer_replace"><?= $res_timer[$dbname] ?? '' ?></span></span><span
                                            style="display:none">
                                            <?php if (($build_village[$dbname] ?? 0) < 1): ?>
                                                <a class="btn btn-build" id="main_buildlink_<?= $dbname ?>" href="#"
                                                    onclick="insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();"><?= __('screens.main.build_action') ?><?php if (!empty($build_queue_surcharge)): ?> (<?= $build_queue_surcharge > 0 ? '+' : '' ?><?= (int) $build_queue_surcharge ?> %)<?php endif; ?></a>
                                            <?php else: ?>
                                                <a class="btn btn-build" id="main_buildlink_<?= $dbname ?>" href="#building"
                                                    onclick="insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();"><?= __('screens.main.level') ?>
                                                    <?= ($build_village[$dbname] ?? 0) + 1 ?><?php if (!empty($build_queue_surcharge)): ?> (<?= $build_queue_surcharge > 0 ? '+' : '' ?><?= (int) $build_queue_surcharge ?> %)<?php endif; ?></a>
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (($can_build[$dbname] ?? '') !== 'not_fulfilled' && ($can_build[$dbname] ?? '') !== 'not_enough_bh' && ($can_build[$dbname] ?? '') !== 'not_enough_storage'): ?>
                                        <?php if ($discount_active): ?>
                                                <a class="btn btn-bcr" data-tiphtml="<?= htmlspecialchars($discount_tooltip) ?>" href="#"
                                                    onclick="document.forms['building'].reduce_cost.value = '1'; insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();">
                                                    -20%
                                                </a>
                                            <?php else: ?>
                                                <a class="btn btn-bcr btn-disabled" data-tiphtml="Recursos insuficientes mesmo com 20% de desconto"
                                                    href="#" onclick="return false;">
                                                    -20%
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            &nbsp;
                                        <?php endif; ?>
                                    </td>
                                <?php elseif (($can_build[$dbname] ?? '') === 'not_enough_ress_plus'): ?>
                                    <td class="inactive"><?= __('screens.main.errors.resources_queue_too_low') ?></td>
                                    <td>
                                        <?php if ($discount_active): ?>
                                                <a class="btn btn-bcr" data-tiphtml="<?= htmlspecialchars($discount_tooltip) ?>" href="#"
                                                    onclick="document.forms['building'].reduce_cost.value = '1'; insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();">
                                                    -20%
                                                </a>
                                            <?php else: ?>
                                                <a class="btn btn-bcr btn-disabled" data-tiphtml="Recursos insuficientes mesmo com 20% de desconto"
                                                    href="#" onclick="return false;">
                                                    -20%
                                                </a>
                                            <?php endif; ?>                                    </td>
                                <?php elseif (($can_build[$dbname] ?? '') === 'not_fulfilled'): ?>
                                    <td class="inactive" colspan="2">
                                        <?= __('screens.main.not_fulfilled') ?: 'Não atende aos requisitos deste edifício!' ?>
                                    </td>
                                <?php elseif (($can_build[$dbname] ?? '') === 'not_enough_bh'): ?>
                                    <td class="inactive" colspan="2"><?= __('screens.main.not_enough_space_farm') ?></td>
                                <?php elseif (($can_build[$dbname] ?? '') === 'not_enough_storage'): ?>
                                    <td class="inactive" colspan="2"><?= __('screens.main.not_enough_space_storage') ?></td>
                                <?php else: ?>
                                    <?php if (($build_village[$dbname] ?? 0) < 1): ?>
                                        <td><a class="btn btn-build" id="main_buildlink_<?= $dbname ?>" href="#"
                                                onclick="insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();"><?= __('screens.main.build_action') ?><?php if (!empty($build_queue_surcharge)): ?> (<?= $build_queue_surcharge > 0 ? '+' : '' ?><?= (int) $build_queue_surcharge ?> %)<?php endif; ?></a>
                                        <?php else: ?>
                                        <td><a class="btn btn-build" id="main_buildlink_<?= $dbname ?>" href="#building"
                                                onclick="insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();"><?= __('screens.main.level') ?>
                                                <?= ($build_village[$dbname] ?? 0) + 1 ?><?php if (!empty($build_queue_surcharge)): ?> (<?= $build_queue_surcharge > 0 ? '+' : '' ?><?= (int) $build_queue_surcharge ?> %)<?php endif; ?></a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (($can_build[$dbname] ?? '') !== 'not_fulfilled' && ($can_build[$dbname] ?? '') !== 'not_enough_bh' && ($can_build[$dbname] ?? '') !== 'not_enough_storage'): ?>
                                        <?php if ($discount_active): ?>
                                                <a class="btn btn-bcr" data-tiphtml="<?= htmlspecialchars($discount_tooltip) ?>" href="#"
                                                    onclick="document.forms['building'].reduce_cost.value = '1'; insertUnit(document.forms['building'].id,'<?= $dbname ?>');document.forms['building'].submit();">
                                                    -20%
                                                </a>
                                            <?php else: ?>
                                                <a class="btn btn-bcr btn-disabled" data-tiphtml="Recursos insuficientes mesmo com 20% de desconto"
                                                    href="#" onclick="return false;">
                                                    -20%
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            &nbsp;
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <br>

        <table class="vis m-0-p-0 w-100">
            <tbody>
                <tr>
                    <th colspan="2"><?= __('screens.main.village_construction_process') ?></th>
                </tr>
                <tr>
                    <td class="p-4">
                        <div class="progress-bar progress-bar-container">
                            <div style="width: <?= $village_build_process ?>%;" class="progress-bar-fill">
                            </div>
                            <span style="color: <?= $village_build_process > 50 ? '#fff' : '#000' ?>;" class="progress-bar-text"><?= $village_build_process ?>%</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <br>
    </form>

    <form action="game.php?village=<?= $village['id'] ?>&amp;screen=main&amp;action=change_name&amp;h=<?= $hkey ?>"
        method="post">
        <table class="vis" width="300">
            <tr>
                <th colspan="3"><?= __('screens.main.rename_village') ?></th>
            </tr>
            <tr>
                <td><input type="text" name="name" value="<?= htmlspecialchars($village['name']) ?>"></td>
                <td><input type="submit" value="<?= __('screens.main.change') ?>" class="btn btn-default">
            </tr>
        </table>
    </form>

<?php endif; ?>

<?php if ($mode === 'destroy'): ?>
    <?php /* BUILD QUEUE IN DESTROY MODE */ ?>
    <?php if ($num_do_build > 0): ?>
        <table class="vis">
            <tr>
                <th width="250"><?= __('screens.main.build_command') ?></th>
                <th width="100"><?= __('screens.main.duration') ?></th>
                <th width="150"><?= __('screens.main.complete') ?></th>
                <th><?= __('screens.main.cancel') ?></th>
            </tr>
            <?php foreach ($do_build as $id => $item): ?>
                <?php $buildname = $item['build']; ?>
                <?php if ($id === 0): ?>
                    <tr class="lit">
                    <?php else: ?>
                    <tr>
                    <?php endif; ?>
                    <td><?= $cl_builds->get_name($buildname) ?> (<?= __('screens.main.level') ?>             <?= $item['stage'] ?>)</td>
                    <?php if ($id === 0): ?>
                        <?php if ($item['finished'] < ($time ?? time())): ?>
                            <td><?= format_time($item['dauer']) ?></td>
                        <?php else: ?>
                            <td><span class="timer"><?= format_time($item['dauer']) ?></span></td>
                        <?php endif; ?>
                    <?php else: ?>
                        <td><?= format_time($item['dauer']) ?></td>
                    <?php endif; ?>
                    <td><?= date('d.m.Y H:i:s', $item['finished']) ?></td>
                    <td>
                        <a
                            href="javascript:ask('<?= __('screens.main.ask_cancel_build') ?>', 'game.php?village=<?= $village['id'] ?>&amp;screen=main&mode=destroy&amp;action=cancel&amp;id=<?= $item['r_id'] ?>&amp;h=<?= $hkey ?>')"><?= __('screens.main.cancel') ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <br />
    <?php endif; ?>

    <?php /* DESTROY QUEUE */ ?>
    <?php
    $destroy_queued = [];
    foreach (($do_destory ?? []) as $dq) {
        $destroy_queued[$dq['build']] = ($destroy_queued[$dq['build']] ?? 0) + 1;
    }
    ?>
    <?php if ($num_do_destory > 0): ?>
        <table class="vis">
            <tr>
                <th width="250"><?= __('screens.main.demolish_command') ?></th>
                <th width="100"><?= __('screens.main.duration') ?></th>
                <th width="150"><?= __('screens.main.complete') ?></th>
                <th><?= __('screens.main.cancel') ?></th>
            </tr>
            <?php $destroy_seen = []; ?>
            <?php foreach ($do_destory as $id => $item): ?>
                <?php
                $buildname = $item['build'];
                $destroy_seen[$buildname] = ($destroy_seen[$buildname] ?? 0) + 1;
                $destroy_target = max(1, ($village[$buildname] ?? 0) - $destroy_seen[$buildname]);
                ?>
                <?php if ($id === 0): ?>
                    <tr class="lit">
                    <?php else: ?>
                    <tr>
                    <?php endif; ?>
                    <td><img src="graphic/buildings/mid/<?= $buildname ?><?= get_building_suffix($village[$buildname] ?? 0, $cl_builds->get_maxstage($buildname)) ?>.webp"
                            title="<?= $cl_builds->get_name($buildname) ?>" class="icon-float-left" alt="" />
                        <?= $cl_builds->get_name($buildname) ?> (<?= __('screens.main.demolish_to_level', ['level' => $destroy_target ?? max(1, ($village[$buildname] ?? 0) - 1)]) ?>)</td>
                    <?php if ($id === 0): ?>
                        <?php if ($item['finished'] < ($time ?? time())): ?>
                            <td><?= format_time($item['dauer']) ?></td>
                        <?php else: ?>
                            <td><span class="timer"><?= format_time($item['dauer']) ?></span></td>
                        <?php endif; ?>
                    <?php else: ?>
                        <td><?= format_time($item['dauer']) ?></td>
                    <?php endif; ?>
                    <td><?= date('d.m.Y H:i:s', $item['finished']) ?></td>
                    <td>
                        <a class="btn btn-cancel"
                            href="javascript:ask('<?= __('screens.main.ask_cancel_demolish') ?>', 'game.php?village=<?= $village['id'] ?>&amp;screen=main&mode=destroy&amp;action=cancel_dest&amp;id=<?= $item['r_id'] ?>&amp;h=<?= $hkey ?>')"><?= __('screens.main.cancel') ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <br />
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <script>
            (function () {
                var msg = <?= json_encode((string) $error, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
                function showError() {
                    if (window.UI && typeof UI.ErrorMessage === 'function') {
                        UI.ErrorMessage(msg.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'), 5000);
                    } else {
                        var box = document.createElement('div');
                        box.className = 'autoHideBox error';
                        var p = document.createElement('p');
                        p.textContent = msg;
                        box.appendChild(p);
                        box.addEventListener('click', function () { box.remove(); });
                        document.body.appendChild(box);
                        setTimeout(function () { box.remove(); }, 5000);
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', showError);
                } else {
                    showError();
                }
            })();
        </script>
    <?php endif; ?>

    <form name="burzenie"
        action="game.php?village=<?= $village['id'] ?>&screen=main&mode=destroy&action=destroy&h=<?= $hkey ?>"
        method="POST">
        <input name="id" value="-1" type="hidden" />

        <table class="vis" width="100%">
            <tr>
                <th><?= __('screens.main.buildings') ?></th>
                <th><?= __('screens.main.demolition_time') ?><br />(hh:mm:ss)</th>
                <th><?= __('screens.main.population') ?></th>
                <th><?= __('screens.main.demolish') ?></th>
            </tr>

            <?php foreach ($fulfilled_builds as $id => $dbname): ?>
                <tr>
                    <td>
                        <?php
                        $lvl = $village[$dbname] ?? 0;
                        $max = $cl_builds->get_maxstage($dbname);
                        $suffix = get_building_suffix($lvl, $max);
                        ?>
                        <a
                            href="game.php?village=<?= $village['id'] ?>&screen=<?= $dbname ?><?= $dbname === 'market' ? '&mode=other_offer' : '' ?>">
                            <img src="graphic/buildings/mid/<?= $dbname ?><?= $suffix ?>.webp">
                            <?= $cl_builds->get_name($dbname) ?>
                        </a>
                        <?= __('screens.main.level') ?> <?= $village[$dbname] ?? 0 ?><?php if (($destroy_queued[$dbname] ?? 0) > 0): ?> <b>(-<?= (int) $destroy_queued[$dbname] ?>)</b><?php endif; ?>
                    </td>

                    <?php if (($village_builds_do_destory[$dbname] ?? 0) <= 0): ?>
                        <td colspan="3" class="inactive"><?= __('screens.main.building_cannot_be_demolished') ?></td>
                    <?php else: ?>
                        <?php if (in_array($dbname, $arr_builds_starts_by_one ?? []) && ($village_builds_do_destory[$dbname] ?? 0) <= 1): ?>
                            <td colspan="3" class="inactive"><?= __('screens.main.building_cannot_be_demolished') ?></td>
                        <?php else: ?>
                            <td><?= format_time($cl_builds->get_time($village['main'], $dbname, $village_builds_do_destory[$dbname] ?? 0, $village['userid'], $village['id'])) ?>
                            </td>
                            <td>
                                <img src="graphic/icons/face.png" title="Aldeão" alt="" />
                                <?= $cl_builds->get_bh($dbname, $village_builds_do_destory[$dbname] ?? 0) ?>
                            </td>
                            <?php if (($counts_do_build[$dbname] ?? 0) > 0): ?>
                                <td class="inactive"><?= __('screens.main.building_already_in_progress') ?></td>
                            <?php else: ?>
                                <td><a class="btn btn-default"
                                        onclick="insertUnit(document.forms['burzenie'].id,'<?= $dbname ?>');document.forms['burzenie'].submit();"><?= __('screens.main.demolish_to_level', ['level' => max(1, ($village[$dbname] ?? 0) - ($destroy_queued[$dbname] ?? 0) - 1)]) ?></a>
                                </td>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </form>

    <br>

    <table class="vis m-0-p-0 w-100">
        <tbody>
            <tr>
                <th colspan="2"><?= __('screens.main.village_construction_process') ?></th>
            </tr>
            <tr>
                <td class="p-4">
                    <div class="progress-bar progress-bar-container">
                        <div style="width: <?= $village_build_process ?>%;" class="progress-bar-fill"></div>
                        <span style="color: <?= $village_build_process > 50 ? '#fff' : '#000' ?>;" class="progress-bar-text"><?= $village_build_process ?>%</span>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <br>

    <form
        action="game.php?village=<?= $village['id'] ?>&amp;screen=main&mode=destroy&amp;action=change_name&amp;h=<?= $hkey ?>"
        method="post">
        <table class="vis" width="300">
            <tr>
                <th colspan="3"><?= __('screens.main.rename_village') ?></th>
            </tr>
            <tr>
                <td><input type="text" name="name" value="<?= htmlspecialchars($village['name']) ?>"></td>
                <td><input type="submit" value="<?= __('screens.main.change') ?>">
            </tr>
        </table>
    </form>
<?php endif; ?>

<!-- Modal de confirmação (reduzir tempo de construção com Pontos Premium) -->
<style>
    #nw-confirm-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 10000;
        background: rgba(0, 0, 0, 0.55);
        align-items: center;
        justify-content: center;
    }
    #nw-confirm-overlay.open { display: flex; }
    #nw-confirm-modal {
        width: calc(100% - 40px);
        max-width: 420px;
        padding: 18px 22px;
        text-align: center;
        background: #f4e4bc;
        border: 2px solid #7d510f;
        border-radius: 6px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }
    #nw-confirm-modal h3 {
        margin: 0 0 10px;
        font-size: 16px;
        color: #402a0a;
    }
    #nw-confirm-modal p {
        margin: 0 0 16px;
        font-size: 12px;
        line-height: 1.5;
        color: #3a2410;
    }
    #nw-confirm-actions {
        display: flex;
        gap: 8px;
        justify-content: center;
    }
    #nw-confirm-actions .btn {
        min-width: 90px;
        padding: 5px 12px;
    }
    body.theme-modern #nw-confirm-modal {
        background: #fdf6e2;
        border-color: #aa7c11;
        border-radius: 10px;
    }
    body.theme-modern #nw-confirm-modal h3 { color: #4e3629; }
    body.theme-modern #nw-confirm-modal p { color: #2d1b10; }
    body.theme-newgen #nw-confirm-modal {
        background: #16130f;
        border: 1px solid rgba(176, 122, 63, 0.35);
        border-radius: 3px;
    }
    body.theme-newgen #nw-confirm-modal h3 {
        color: #d8b26a;
        font-family: 'Cinzel', Georgia, serif, sans-serif;
    }
    body.theme-newgen #nw-confirm-modal p { color: #f3efe8; }
</style>
<div id="nw-confirm-overlay" role="dialog" aria-modal="true" aria-labelledby="nw-confirm-title" aria-hidden="true">
    <div id="nw-confirm-modal">
        <h3 id="nw-confirm-title"><?= __('screens.common.confirm') ?></h3>
        <p id="nw-confirm-text"></p>
        <div id="nw-confirm-actions">
            <button type="button" class="btn btn-confirm-yes" id="nw-confirm-ok"><?= __('screens.common.confirm') ?></button>
            <button type="button" class="btn btn-default" id="nw-confirm-cancel"><?= __('screens.common.cancel') ?></button>
        </div>
    </div>
</div>

<script type="text/javascript">
    function insertUnit(input, unit) {
        input.value = unit;
    }

    (function () {
        var overlay = document.getElementById('nw-confirm-overlay');
        var okBtn = document.getElementById('nw-confirm-ok');
        var cancelBtn = document.getElementById('nw-confirm-cancel');
        var textEl = document.getElementById('nw-confirm-text');
        var pendingHref = null;
        if (!overlay) { return; }

        function closeModal() {
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            pendingHref = null;
        }

        window.nwConfirmPremiumSpeed = function (event, href, text) {
            if (event && event.preventDefault) { event.preventDefault(); }
            pendingHref = href || null;
            textEl.textContent = text || '';
            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
            if (okBtn) { okBtn.focus(); }
            return false;
        };

        okBtn.addEventListener('click', function () {
            var href = pendingHref;
            closeModal();
            if (href) { window.location.href = href; }
        });
        cancelBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) { closeModal(); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('open')) { closeModal(); }
        });
    })();
</script>