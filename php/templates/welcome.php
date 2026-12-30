<?php

use function Arcade\tokenField;

require 'top.php';
?>
<form method="post" action="/enter">
    <?= tokenField() ?>

    <label>Who plays? <input name="name" required maxlength="20"></label>
    <label>Password <input name="password" type="password" required minlength="8"></label>
    <button>Enter</button>
    <p>A new name opens a new account.</p>
</form>
<?php require 'scores.php' ?>
<?php require 'bottom.php' ?>
