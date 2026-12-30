<?php use function Arcade\text ?>
<h2>Best players</h2>
<?php foreach ($best as $score): ?>
<p><a href="/rounds?player=<?= urlencode($score->player) ?>"><?= text($score->player) ?></a>, <?= $score->points ?> points in <?= text($score->maze) ?></p>
<?php endforeach ?>
