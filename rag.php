<?php
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/layout.php';

$pick = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($RAG[(int)($_POST['q'] ?? -1)])) {
    $pick = (int)$_POST['q'];
}
page_head('بمصدر وبدون مصدر', 'rag');
?>
<h1 class="title">2. بمصدر وبدون مصدر</h1>
<p class="lead">أحد حلول الهلوسة تقنية اسمها <b>RAG</b> (التوليد المعزز بالاسترجاع). يبحث النظام أولاً في مستند موثوق، ثم يجيب منه، وإن لم يجد الجواب فيه يعترف بذلك.</p>

<ol class="flow">
  <li>السؤال</li>
  <li>البحث في المستند</li>
  <li>الإجابة من المستند</li>
</ol>

<h2>المستند المرجعي</h2>
<blockquote class="source"><?= e($RAG_SOURCE) ?></blockquote>

<h2>اختر سؤالاً</h2>
<form method="post" class="choices">
  <?php foreach ($RAG as $i => $r): ?>
    <button class="sent<?= $pick === $i ? ' chosen' : '' ?>" type="submit" name="q" value="<?= $i ?>"><?= e($r['question']) ?></button>
  <?php endforeach; ?>
</form>

<?php if ($pick !== null): $r = $RAG[$pick]; ?>
<div class="cols">
  <div class="col bad">
    <h3>بدون مصدر</h3>
    <p><?= e($r['plain']) ?></p>
  </div>
  <div class="col ok">
    <h3>مع المصدر (RAG)</h3>
    <p><?= e($r['rag']) ?></p>
  </div>
</div>
<p class="feedback"><?= e($r['note']) ?></p>
<?php endif; ?>
<p class="small">RAG يقلل الهلوسة ولا يلغيها، فجودة المستند وطريقة البحث فيه تؤثران في النتيجة.</p>

<p class="next"><a class="btn" href="types.php">النشاط التالي</a></p>
<?php page_foot();
