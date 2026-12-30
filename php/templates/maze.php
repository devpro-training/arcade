<?php

use Arcade\Direction;
use Arcade\Outcome;

use function Arcade\text;
use function Arcade\tokenField;

$looks = ['#' => 'wall', '.' => 'dot', 'c' => 'cherry', 'G' => 'ghost', ' ' => 'floor', '@' => 'player'];
$board = array_map(str_split(...), $round->tiles);
$board[$round->player->row][$round->player->column] = $round->outcome === Outcome::Caught ? 'G' : '@';

require 'top.php';
?>
<h2><?= text($name) ?>: <?= $round->score ?> points</h2>

<div class="board" role="img" aria-label="Maze">
<?php foreach (array_merge(...$board) as $tile): ?>
    <span class="<?= $looks[$tile] ?>"></span>
<?php endforeach ?>
</div>

<?php if ($round->outcome === Outcome::Playing): ?>
<form method="post" action="/moves">
    <?= tokenField() ?>

<?php foreach (Direction::cases() as $direction): ?>
    <button name="direction" value="<?= $direction->value ?>"><?= $direction->name ?></button>
<?php endforeach ?>
</form>
<?php else: ?>
<p><?= $round->outcome === Outcome::Cleared ? 'The maze is clear!' : 'The ghost wins.' ?></p>
<?php endif ?>

<form method="post" action="/again">
    <?= tokenField() ?>

    <button>Play again</button>
</form>
<form method="post" action="/leave">
    <?= tokenField() ?>

    <button>Leave</button>
</form>
<?php require 'bottom.php' ?>
