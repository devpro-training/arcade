<?php

use function Arcade\text;

require 'top.php';
?>
<h2>Rounds of <?= text($name) ?></h2>
<?php foreach ($rounds as $round): ?>
<?php $days = $round->daysAgo(new DateTimeImmutable()) ?>
<p><?= $round->points ?> points in <?= text($round->maze) ?>, <?= match ($days) {
    null => 'a long time ago',
    0 => 'today',
    1 => 'yesterday',
    default => "{$days} days ago",
} ?></p>
<?php endforeach ?>
<a href="/">Back to the arcade</a>
<?php require 'bottom.php' ?>
