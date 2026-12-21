<div class="flags-help-container">
    <?php foreach ($flag_types as $type => $info): ?>
        <?php $helpFlagTypeId = \App\Models\FlagsModel::getFlagTypeId($type); ?>
        <div class="flag-help-item">
            <div class="flag-help-icon">
                <img src="graphic/flags/medium/<?= $helpFlagTypeId ?>_1.png" alt="<?= $info['name'] ?>"
                    onerror="this.src='graphic/flags/flag_disabled.png'">
            </div>
            <div class="flag-help-content">
                <h4><?= $info['name'] ?></h4>
                <p><?= $info['description'] ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>