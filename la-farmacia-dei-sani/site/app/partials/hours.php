<?php
/**
 * Orari di apertura (home, contatti, prenota).
 * Ogni giorno è un'unica riga (giorno + orari nello stesso elemento),
 * così il giorno corrente può avere un solo sfondo continuo.
 */
$today = (int) date('w');
?>
<dl class="hours-rows" aria-label="Orari di apertura settimanali">
  <?php foreach (hours_rows() as $r): $isToday = $today === $r['dow']; ?>
    <div class="hours-row<?= $isToday ? ' is-today' : '' ?>">
      <dt><?= e($r['day']) ?><?= $isToday ? ' <span class="sr-only">(oggi)</span>' : '' ?></dt>
      <dd><?= e($r['text']) ?></dd>
    </div>
  <?php endforeach; ?>
</dl>
