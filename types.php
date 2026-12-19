<?php
require __DIR__ . '/includes/data.php';

$answer = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parts = explode(':', (string)($_POST['ans'] ?? ''));
    if (count($parts) === 2 && isset($TYPES[(int)$parts[0]]) && isset($TYPES_NAMES[$parts[1]])) {
        $answer = [(int)$parts[0], $parts[1]];
        if ($answer[1] === $TYPES[$answer[0]]['type']) mark_ok('types' . $answer[0]);
    }
}
require __DIR__ . '/includes/layout.php';
page_head('نوعا الهلوسة', 'types');
?>
<h1 class="title">3. نوعا الهلوسة</h1>
<p class="lead">عند تلخيص نص، قد يخطئ النموذج بطريقتين: أن <b>يناقض</b> المصدر (داخلية Intrinsic)، أو أن <b>يضيف</b> ما لا يمكن التحقق منه (خارجية Extrinsic). هذا هو النص الأصلي، وتحته ثلاثة ملخصات. صنّف كلاً منها.</p>

<blockquote class="source"><?= e($TYPES_SOURCE) ?></blockquote>

<?php foreach ($TYPES as $i => $t): ?>
<section class="qa">
  <h2>الملخص <?= $i + 1 ?></h2>
  <p class="summary"><?= e($t['text']) ?></p>
  <form method="post" class="choices row">
    <?php foreach ($TYPES_NAMES as $key => $label): ?>
      <button class="sent<?= ($answer && $answer[0] === $i && $answer[1] === $key) ? ' chosen' : '' ?>" type="submit" name="ans" value="<?= $i . ':' . $key ?>"><?= e($label) ?></button>
    <?php endforeach; ?>
  </form>
  <?php if ($answer && $answer[0] === $i): ?>
    <?php if ($answer[1] === $t['type']): ?>
      <p class="feedback ok"><b>أصبت.</b> <?= e($t['why']) ?></p>
    <?php else: ?>
      <p class="feedback bad"><b>ليس هذا التصنيف.</b> <?= e($t['why']) ?></p>
    <?php endif; ?>
  <?php endif; ?>
</section>
<?php endforeach; ?>

<p class="next"><a class="btn" href="index.php">العودة إلى الرئيسية</a></p>
<?php page_foot();
