<?php
// Calculate building image stage
$dbname = $screen;
$current_level = $village[$dbname] ?? 0;
$maxstage = $cl_builds->get_maxstage($dbname);
$aktu_build_prc = ($maxstage > 0) ? $current_level / $maxstage : 0;

// Determine image suffix
$img_suffix = '1';
if ($maxstage > 3) {
    if ($aktu_build_prc > 0.5) {
        $img_suffix = '3';
    } elseif ($aktu_build_prc > 0.2) {
        $img_suffix = '2';
    }
} else {
    // For buildings with maxstage <= 3, use the actual level
    if ($current_level >= 3) {
        $img_suffix = '3';
    } elseif ($current_level >= 2) {
        $img_suffix = '2';
    }
}
?>

<table>
    <tr>
        <td>
            <img src="graphic/big_buildings/<?= $dbname . $img_suffix ?>.png"
                title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
        </td>
        <td>
            <h2><?= $cl_builds->get_name($dbname) ?>
                (<?php if ($current_level > 0): ?><?= __('screens.recruitment.level') ?>
                    <?= $current_level ?><?php else: ?>     <?= __('screens.recruitment.not_built') ?><?php endif; ?>)
            </h2>
            <?= $cl_builds->get_description_bydbname($dbname) ?>
        </td>
    </tr>
</table>
<br />

<?php if ($current_level > 0): ?>
    <br>
    <?php if (count($queue_rows) > 0): ?>
        <?php
        $finish_label = function ($ts) {
            if (date('Y-m-d', $ts) === date('Y-m-d')) {
                return __('screens.recruitment.finish_today', ['time' => date('H:i:s', $ts)]);
            }
            if (date('Y-m-d', $ts) === date('Y-m-d', strtotime('+1 day'))) {
                return __('screens.recruitment.finish_tomorrow', ['time' => date('H:i:s', $ts)]);
            }
            return __('screens.recruitment.finish_date', ['date' => date('d.m', $ts), 'time' => date('H:i:s', $ts)]);
        };
        ?>
        <div class="trainqueue_wrap" id="trainqueue_wrap_church">
            <table class="vis" id="recruit_queue">
                <tr>
                    <th width="230"><?= __('screens.recruitment.units') ?></th>
                    <th width="90"><?= __('screens.recruitment.time_left') ?></th>
                    <th width="170"><?= __('screens.recruitment.finish_time') ?></th>
                    <th width="215"><?= __('screens.recruitment.refund') ?></th>
                    <th width="110"></th>
                </tr>
                <?php foreach ($queue_rows as $queue_row): ?>
                    <?php if ($queue_row['active']): ?>
                        <tr class="lit" data-qs-start="<?= (int) $queue_row['time_start'] ?>"
                            data-qs-per="<?= (float) $queue_row['per_unit'] ?>"
                            data-qs-total="<?= (int) $queue_row['total'] ?>"
                            data-qs-finished="<?= (int) $queue_row['finished'] ?>"
                            data-qs-now="<?= time() ?>">
                    <?php else: ?>
                        <tr>
                    <?php endif; ?>
                        <td>
                            <img src="graphic/unit/<?= $queue_row['unit'] ?>.png" alt="" class="v-align-middle" />
                            <b><?= $queue_row['remaining'] ?> <?= $queue_row['unit_name'] ?></b>
                            <?php if ($queue_row['active']): ?>
                                <?php $queue_done_pct = $queue_row['total'] > 0 ? min(100, (int) round($queue_row['finished'] * 100 / $queue_row['total'])) : 0; ?>
                                <div
                                    style="width: 170px; height: 10px; border: 1px solid #7d510f; background: #e3d5b3; margin: 3px 0 2px;">
                                    <span class="qs-bar"
                                        style="display: block; height: 100%; background: #5a9e2f; width: <?= $queue_done_pct ?>%;"></span>
                                </div>
                                <span style="font-size: 7pt; white-space: nowrap;"><span
                                        class="qs-count"><?= $queue_row['finished'] ?>/<?= $queue_row['total'] ?></span>
                                    &middot;
                                    <?= __('screens.recruitment.next_unit_in', ['time' => '<span class="qs-next-time">' . format_time($queue_row['next_unit_in']) . '</span>']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="white-space: nowrap;"><span class="timer"><?= format_time($queue_row['time_left']) ?></span></td>
                        <td style="white-space: nowrap;"><?= $finish_label($queue_row['time_finished']) ?></td>
                        <td style="white-space: nowrap;">
                            <img src="graphic/icons/wood.png" alt="" /> <?= format_number($queue_row['refund']['wood']) ?>
                            <img src="graphic/icons/stone.png" alt="" /> <?= format_number($queue_row['refund']['stone']) ?>
                            <img src="graphic/icons/iron.png" alt="" /> <?= format_number($queue_row['refund']['iron']) ?><br />
                            <img src="graphic/icons/face.png" alt="" /> <?= format_number($queue_row['refund']['bh']) ?>
                        </td>
                        <td>
                            <a class="btn btn-cancel"
                                href="game.php?village=<?= $village['id'] ?>&screen=<?= $dbname ?>&action=cancel&id=<?= $queue_row['id'] ?>&h=<?= $hkey ?>"><?= __('screens.recruitment.cancel') ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th class="text-left"><?= __('screens.recruitment.whole_queue') ?></th>
                    <td style="white-space: nowrap;"><span class="timer"><?= format_time($queue_totals['time_left']) ?></span></td>
                    <td style="white-space: nowrap;"><?= $finish_label($queue_totals['finish']) ?></td>
                    <td style="white-space: nowrap;">
                        <img src="graphic/icons/wood.png" alt="" /> <?= format_number($queue_totals['refund']['wood']) ?>
                        <img src="graphic/icons/stone.png" alt="" /> <?= format_number($queue_totals['refund']['stone']) ?>
                        <img src="graphic/icons/iron.png" alt="" /> <?= format_number($queue_totals['refund']['iron']) ?><br />
                        <img src="graphic/icons/face.png" alt="" /> <?= format_number($queue_totals['refund']['bh']) ?>
                    </td>
                    <td>
                        <a class="btn btn-cancel"
                            href="game.php?village=<?= $village['id'] ?>&screen=<?= $dbname ?>&action=cancel_all&h=<?= $hkey ?>"><?= __('screens.recruitment.cancel_all') ?></a>
                    </td>
                </tr>
            </table>
        </div>
        <div style="font-size: 7pt;"><?= __('screens.recruitment.queue_note') ?></div>
        <br>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <span class="error"><?= $error ?></span>
    <?php endif; ?>

    <form action="game.php?village=<?= $village['id'] ?>&screen=church&action=train&h=<?= $hkey ?>" method="post"
        onsubmit="this.submit.disabled=true;">
        <table class="vis">
            <tbody>
                <tr>
                    <th><?= __('screens.recruitment.unit') ?></th>
                    <th colspan="4"><?= __('screens.recruitment.cost') ?></th>
                    <th><?= __('screens.recruitment.time') ?></th>
                    <th><?= __('screens.recruitment.in_village') ?></th>
                    <th><?= __('screens.recruitment.recruitment') ?></th>
                </tr>
                <?php
                ?>
                <?php foreach ($units as $unit => $name): ?>
                    <tr>
                        <td>
                            <a href="javascript:showUnitModal('<?= $unit ?>')"> <img src="graphic/unit/<?= $unit ?>.png"
                                    alt="" /> <?= $name ?></a>
                        </td>
                        <td>
                            <img src="graphic/icons/wood.png" title="Madeira" alt="" />
                            <?= $cl_units->get_woodprice($unit) ?>
                        </td>
                        <td>
                            <img src="graphic/icons/stone.png" title="Argila" alt="" />
                            <?= $cl_units->get_stoneprice($unit) ?>
                        </td>
                        <td>
                            <img src="graphic/icons/iron.png" title="Ferro" alt="" />
                            <?= $cl_units->get_ironprice($unit) ?>
                        </td>
                        <td>
                            <img src="graphic/icons/face.png" title="População" alt="" />
                            <?= $cl_units->get_bhprice($unit) ?>
                        </td>

                        <td>
                            <?= format_time($cl_units->get_time_round($village[$screen], $unit, $village['bonus'])) ?>
                        </td>

                        <td><?= format_number($village['all_' . $unit] ?? 0) ?></td>
                         <td>
                            <?php if ($village['r_wood'] >= $cl_units->get_woodprice($unit) && $village['r_stone'] >= $cl_units->get_stoneprice($unit) && $village['r_iron'] >= $cl_units->get_ironprice($unit)): ?>
                                <?php if ($free_population >= $cl_units->get_bhprice($unit)): ?>
                                    <input class="text-black" name="<?= $unit ?>" size="5" maxlength="5" type="text">
                                <?php else: ?>
                                    <span class="inactive"><?= __('screens.recruitment.not_enough_farm') ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="inactive"><?= __('screens.recruitment.not_enough_resources') ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="8" align="right"><input name="submit" class="btn btn-recruit font-10pt" type="submit"
                            value="<?= __('screens.recruitment.recruit') ?>" /></td>
                </tr>
            </tbody>
        </table>
    </form>

    <!-- Unit Info Modal -->
    <div id="unit_info_modal"
         class="w-100" style="display:none; position:fixed; z-index:9999; left:0; top:0; height:100%; background-color:rgba(0,0,0,0.6);">
        <div id="unit_modal_container"
             class="p-10" style="background-color: #f7eed3; border: 2px solid #804000; width: 700px; margin: 100px auto; position: relative; box-shadow: 0px 0px 15px #000; cursor: move;">
            <div id="unit_modal_header"
                 class="p-5 bold mb-10" style="background-color: #c1a264; border: 1px solid #7d510f; color: #fff; cursor: move;">
                <span id="modal_unit_title"><?= __('screens.recruitment.unit') ?></span>
                <span onclick="closeUnitModal()"
                     class="float-right pointer" style="color: #5c0d0d; background: #e3d5b3; border: 1px solid #804000; padding: 0 5px;">X</span>
            </div>
            <div id="modal_unit_desc"
                 class="p-10 mb-10" style="font-style: italic; border-bottom: 1px solid #804000;"></div>
            <div id="modal_unit_content"  class="p-10" style="display: flex; gap: 20px;">
                <div id="modal_unit_tables"  style="flex-grow: 1;">
                    <table class="vis" width="100%">
                        <tr>
                            <th width="100">Custo</th>
                            <td id="modal_unit_cost"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.population') ?></th>
                            <td id="modal_unit_pop"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.speed') ?></th>
                            <td id="modal_unit_speed"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.carry_capacity') ?></th>
                            <td id="modal_unit_booty"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.attack') ?></th>
                            <td id="modal_unit_att"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.defense') ?></th>
                            <td id="modal_unit_def"></td>
                        </tr>
                    </table>

                    <div id="modal_unit_requirements"  class="mt-15" style="display: none;">
                        <table class="vis" width="100%">
                            <tr>
                                <th colspan="2"><?= __('screens.recruitment.requirements') ?></th>
                            </tr>
                            <tbody id="modal_unit_req_body">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="modal_unit_img_container"  style="flex-shrink: 0;">
                    <img id="modal_unit_img" src="" alt="" />
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        // Unit definitions for modal
        var unit_info = {
            <?php
            $u_infos = [];
            foreach ($units as $u_db => $u_name) {
                // Get requirements
                $needed = $cl_units->get_needed($u_db);
                $req_str = '[]';
                if (count($needed) > 0) {
                    $req_arr = [];
                    foreach ($needed as $build => $level) {
                        $req_arr[] = "{building: " . json_encode($cl_builds->get_name($build)) . ", level: $level}";
                    }
                    $req_str = '[' . implode(',', $req_arr) . ']';
                }

                $u_infos[] = "'$u_db': {
                    name: " . json_encode($u_name) . ",
                    desc: " . json_encode($cl_units->get_description($u_db)) . ",
                    wood: " . $cl_units->get_woodprice($u_db) . ",
                    stone: " . $cl_units->get_stoneprice($u_db) . ",
                    iron: " . $cl_units->get_ironprice($u_db) . ",
                    pop: " . $cl_units->get_bhprice($u_db) . ",
                    speed: " . ($cl_units->get_speed($u_db) / 60) . ",
                    booty: " . $cl_units->get_booty($u_db) . ",
                    att: " . $cl_units->get_att($u_db, 1) . ",
                    def: " . $cl_units->get_def($u_db, 1) . ",
                    def_cav: " . $cl_units->get_defcav($u_db, 1) . ",
                    def_arch: " . $cl_units->get_defarcher($u_db, 1) . ",
                    requirements: " . $req_str . "
                }";
            }
            echo implode(",\n", $u_infos);
            ?>
        };

        function showUnitModal(unit) {
            var info = unit_info[unit];
            if (!info) return;

            var imgOverrides = {
                'unit_mnich': 'monge'
            };
            var imgBase = imgOverrides[unit] || unit.replace('unit_', '');

            document.getElementById('modal_unit_title').innerHTML = info.name;
            document.getElementById('modal_unit_img').src = 'graphic/unit_big/' + imgBase + '_b.png';
            document.getElementById('modal_unit_desc').innerHTML = info.desc;

            var costStr = '<img src="graphic/icons/wood.png"/> ' + info.wood + ' <img src="graphic/icons/stone.png"/> ' + info.stone + ' <img src="graphic/icons/iron.png"/> ' + info.iron;
            document.getElementById('modal_unit_cost').innerHTML = costStr;
            document.getElementById('modal_unit_pop').innerHTML = '<img src="graphic/icons/face.png"/> ' + info.pop;
            document.getElementById('modal_unit_speed').innerHTML = info.speed + ' <?= __('screens.recruitment.min_per_field') ?>';
            document.getElementById('modal_unit_booty').innerHTML = info.booty;

            document.getElementById('modal_unit_att').innerHTML = '<img src="graphic/unit/att.png"/> ' + info.att;
            document.getElementById('modal_unit_def').innerHTML =
                '<img src="graphic/unit/def.png" title="Geral"/> ' + info.def +
                ' <img src="graphic/unit/def_cav.png" title="Cavalaria"/> ' + info.def_cav +
                ' <img src="graphic/unit/def_archer.png" title="Arqueiros"/> ' + info.def_arch;

            // Display requirements
            var reqDiv = document.getElementById('modal_unit_requirements');
            var reqBody = document.getElementById('modal_unit_req_body');
            if (info.requirements && info.requirements.length > 0) {
                reqBody.innerHTML = '';
                info.requirements.forEach(function (req) {
                    var row = '<tr><td><b>' + req.building + '</b></td><td><?= __('screens.common.level') ?> ' + req.level + '</td></tr>';
                    reqBody.innerHTML += row;
                });
                reqDiv.style.display = 'block';
            } else {
                reqDiv.style.display = 'none';
            }

            document.getElementById('unit_info_modal').style.display = 'block';
        }

        function closeUnitModal() {
            document.getElementById('unit_info_modal').style.display = 'none';
        }

        // Make modal draggable with vanilla JS since jQuery UI might not be loaded
        (function () {
            var modal = document.getElementById('unit_modal_container');
            var header = document.getElementById('unit_modal_header');
            var isDragging = false;
            var currentX;
            var currentY;
            var initialX;
            var initialY;
            var xOffset = 0;
            var yOffset = 0;

            if (header && modal) {
                header.addEventListener('mousedown', dragStart);
                document.addEventListener('mousemove', drag);
                document.addEventListener('mouseup', dragEnd);
            }

            function dragStart(e) {
                if (e.target === header || header.contains(e.target)) {
                    initialX = e.clientX - xOffset;
                    initialY = e.clientY - yOffset;
                    isDragging = true;
                }
            }

            function drag(e) {
                if (isDragging) {
                    e.preventDefault();
                    currentX = e.clientX - initialX;
                    currentY = e.clientY - initialY;
                    xOffset = currentX;
                    yOffset = currentY;
                    setTranslate(currentX, currentY, modal);
                }
            }

            function dragEnd(e) {
                initialX = currentX;
                initialY = currentY;
                isDragging = false;
            }

            function setTranslate(xPos, yPos, el) {
                el.style.transform = 'translate(' + xPos + 'px, ' + yPos + 'px)';
            }
        })();

        // Barra da fila (igreja): avanca a cada segundo
        (function () {
            var qTable = document.getElementById('recruit_queue');
            if (!qTable) return;

            function qsPad(n) { return n < 10 ? '0' + n : '' + n; }
            function qsFormat(sec) {
                sec = Math.max(0, Math.round(sec));
                return Math.floor(sec / 3600) + ':' + qsPad(Math.floor((sec % 3600) / 60)) + ':' + qsPad(sec % 60);
            }

            var qsOffset = null;

            function queueTick() {
                var rows = qTable.querySelectorAll('tr[data-qs-start]');
                if (!rows.length) return;
                if (qsOffset === null) {
                    qsOffset = parseFloat(rows[0].getAttribute('data-qs-now')) - Date.now() / 1000;
                }
                var now = Date.now() / 1000 + qsOffset;

                for (var i = 0; i < rows.length; i++) {
                    var tr = rows[i];
                    var per = parseFloat(tr.getAttribute('data-qs-per')) || 0;
                    var total = parseInt(tr.getAttribute('data-qs-total'), 10) || 0;
                    if (per <= 0 || total <= 0) continue;
                    var start = parseFloat(tr.getAttribute('data-qs-start')) || 0;
                    var finished = Math.min(total, Math.max(0, Math.floor((now - start) / per)));

                    var bar = tr.querySelector('.qs-bar');
                    if (bar) bar.style.width = Math.min(100, finished * 100 / total) + '%';

                    var count = tr.querySelector('.qs-count');
                    if (count) count.textContent = finished + '/' + total;

                    var next = tr.querySelector('.qs-next-time');
                    if (next) next.textContent = qsFormat(Math.max(1, Math.ceil(start + per * (finished + 1) - now)));
                }
            }

            queueTick();
            setInterval(queueTick, 1000);
        })();
    </script>
<?php else: ?>
    <div class="error_box">
        A igreja ainda não foi construída nesta aldeia.
    </div>
<?php endif; ?>