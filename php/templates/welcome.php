<?php

use function Arcade\tokenField;

require 'top.php';
?>
<form method="post" action="/name">
    <?= tokenField() ?>

    <label>Who plays? <input name="name" required maxlength="100"></label>
    <button>Play</button>
</form>
<?php require 'bottom.php' ?>
