<?php

use function Arcade\text;

require 'top.php';
?>
<h2>Rounds of <?= text($name) ?></h2>
<?php foreach ($rounds as $round): ?>
<p><?= $round->points ?> points in <?= text($round->maze) ?>, <?= text($round->playedAt ?? 'a long time ago') ?></p>
<?php endforeach ?>
<a href="/">Back to the arcade</a>
<?php require 'bottom.php' ?>
