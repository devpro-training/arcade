<?php

use function Arcade\text;
use function Arcade\tokenField;

require 'top.php';
?>
<form method="post" action="/round">
    <?= tokenField() ?>

    <label>Who plays? <input name="name" required maxlength="20"></label>
    <p>In which maze?</p>
<?php foreach ($mazes as $maze): ?>
    <button name="maze" value="<?= text($maze) ?>"><?= text($maze) ?></button>
<?php endforeach ?>
</form>
<?php require 'scores.php' ?>
<?php require 'bottom.php' ?>
