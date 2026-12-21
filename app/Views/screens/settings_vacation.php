<h3><?= __('screens.settings_vacation.title') ?></h3>
<p><?= __('screens.settings_vacation.description') ?></p>

<?php if (!empty($sitting_owner_id)): ?>
    <p class="success">
        <a href="game.php?screen=settings&mode=vacation&action=unsit&h=<?= $hkey ?>">
            <?= __('screens.settings_vacation.leave_account', ['name' => $sitting_owner_name ?? '']) ?></a>
    </p>
<?php endif; ?>

<?php if (!empty($sitting_accounts)): ?>
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th colspan="2"><?= __('screens.settings_vacation.sitting_title') ?></th>
            </tr>
            <?php foreach ($sitting_accounts as $account): ?>
                <tr>
                    <td>
                        <a
                            href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $account['id'] ?>"><?= htmlspecialchars($account['username']) ?></a>
                    </td>
                    <td>
                        <a class="btn"
                            href="game.php?screen=settings&mode=vacation&action=sit&owner=<?= (int) $account['id'] ?>&h=<?= $hkey ?>"><?= __('screens.settings_vacation.enter_account') ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
<?php endif; ?>

<?php if (!empty($pending_substitute_requests)): ?>
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th colspan="2"><?= __('screens.settings_vacation.incoming_title') ?></th>
            </tr>
            <?php foreach ($pending_substitute_requests as $request): ?>
                <tr>
                    <td>
                        <a
                            href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $request['id'] ?>"><?= htmlspecialchars($request['username']) ?></a>
                    </td>
                    <td>
                        <a class="btn"
                            href="game.php?village=<?= $village['id'] ?>&screen=settings&mode=vacation&action=accept_substitute&owner=<?= (int) $request['id'] ?>&h=<?= $hkey ?>"><?= __('screens.settings_vacation.accept') ?></a>
                        <a class="btn"
                            href="game.php?village=<?= $village['id'] ?>&screen=settings&mode=vacation&action=decline_substitute&owner=<?= (int) $request['id'] ?>&h=<?= $hkey ?>"><?= __('screens.settings_vacation.decline') ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
<?php endif; ?>

<form action="game.php?village=<?= $village['id'] ?>&screen=settings&mode=vacation&action=activate&h=<?= $hkey ?>"
    method="post">
    <table class="vis">
        <tbody>
            <tr>
                <td><?= __('screens.settings_vacation.substitute') ?></td>
                <td><input name="substitute" type="text" value="<?= htmlspecialchars($vacation_substitute ?? '') ?>">
                </td>
                <td><input class="btn btn-default" value="OK" type="submit"></td>
            </tr>
        </tbody>
    </table>
</form>

<br>
<?php if (!empty($vacation_id)): ?>
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th><?= __('screens.settings_vacation.substitute') ?></th>
                <th><?= __('screens.settings_vacation.start') ?></th>
                <th><?= __('screens.settings_vacation.end') ?></th>
                <th><?= __('screens.settings_vacation.action') ?></th>
            </tr>
            <tr>
                <td><a
                        href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= $vacation_id ?>"><?= htmlspecialchars($vacation_name) ?></a>
                </td>
                <td>
                    <?php if (!empty($vacation_pending)): ?>
                        <span class="grey"><?= __('screens.settings_vacation.pending') ?></span>
                    <?php else: ?>
                        <?= $vacation_date ?>
                    <?php endif; ?>
                </td>
                <td>-</td>
                <td><a
                        href="game.php?village=<?= $village['id'] ?>&screen=settings&mode=vacation&action=deactivate&h=<?= $hkey ?>"><?= __('screens.settings_vacation.end_substitution') ?></a>
                </td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
