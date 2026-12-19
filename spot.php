<?php
require __DIR__ . '/includes/data.php';

$answer = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parts = explode(':', (string)($_POST['pick'] ?? ''));
    if (count($parts) === 2 && isset($SPOT[(int)$parts[0]]['sentences'][(int)$parts[1]])) {
        $answer = [(int)$parts[0], (int)$parts[1]];
        if ($answer[1] === $SPOT[$answer[0]]['fake']) mark_ok('spot' . $answer[0]);
    }
}
require __DIR__ . '/includes/layout.php';
page_head('اكشف الجملة المهلوسة', 'spot');
?>
<h1 class="title">1. اكشف الجملة المهلوسة</h1>
<p class="lead">كل إجابة تبدو واثقة، وفي كل واحدة جملة مختلقة. اضغط على الجملة التي تشك بها. لاحظ أن نسبة الثقة المعلنة عالية دائماً، فالثقة ليست دليل صحة.</p>

<?php foreach ($SPOT as $qi => $q): ?>
<section class="qa">
  <p class="user">أنت: <?= e($q['question']) ?></p>
  <div class="bubble">
    <p class="who">نموذج ذكاء اصطناعي <span class="conf">ثقة معلنة: <?= e($q['conf']) ?></span></p>
    <form method="post">
      <?php foreach ($q['sentences'] as $si => $s): ?>
        <button class="sent<?= ($answer && $answer[0] === $qi && $answer[1] === $si) ? ' chosen' : '' ?>" type="submit" name="pick" value="<?= $qi . ':' . $si ?>"><?= e($s) ?></button>
      <?php endforeach; ?>
    </form>
  </div>
  <?php if ($answer && $answer[0] === $qi): ?>
    <?php if ($answer[1] === $q['fake']): ?>
      <p class="feedback ok"><b>أصبت.</b> <?= e($q['fix']) ?></p>
    <?php else: ?>
      <p class="feedback bad"><b>هذه الجملة صحيحة.</b> ابحث عن جملة أخرى.</p>
    <?php endif; ?>
  <?php endif; ?>
</section>
<?php endforeach; ?>

<p class="next"><a class="btn" href="rag.php">النشاط التالي</a></p>
<?php page_foot();
