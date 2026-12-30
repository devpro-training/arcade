<?php use function Arcade\text ?>
<h2>Best players</h2>
<?php foreach ($best as $score): ?>
<p><?= text($score->player) ?>, <?= $score->points ?> points in <?= text($score->maze) ?></p>
<?php endforeach ?>
