<?php
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/layout.php';
page_head('مختبر الهلوسة', 'home');
?>
<section class="hero">
  <h1>الذكاء الاصطناعي قد يكتب خطأً بثقة تامة</h1>
  <p>هذه الظاهرة اسمها <b>الهلوسة (Hallucination)</b>: أن يقدّم النموذج معلومة خاطئة أو مختلقة بأسلوب واثق ومقنع، فيبدو كأنها حقيقة. والنموذج لا «يكذب»، بل يتوقع الكلمة الأكثر احتمالاً، وهذا لا يضمن الصحة.</p>
</section>

<h2>جرّب بنفسك</h2>
<div class="cards">
  <a class="card" href="spot.php">
    <h3>1. اكشف الجملة المهلوسة</h3>
    <p>ثلاث إجابات من نموذج واثق، في كل منها جملة مختلقة. هل تكتشفها؟</p>
  </a>
  <a class="card" href="rag.php">
    <h3>2. بمصدر وبدون مصدر</h3>
    <p>قارن بين إجابة تخمّن وأخرى تعتمد على مستند، وهو أحد حلول المشكلة.</p>
  </a>
  <a class="card" href="types.php">
    <h3>3. نوعا الهلوسة</h3>
    <p>صنّف ثلاثة ملخصات: داخلية، أو خارجية، أو سليمة.</p>
  </a>
</div>

<h2>حالات حقيقية</h2>
<ol class="timeline">
  <?php foreach ($CASES as $c): ?>
  <li><span class="year"><?= e($c['year']) ?></span><div><b><?= e($c['title']) ?></b><p><?= e($c['text']) ?></p></div></li>
  <?php endforeach; ?>
</ol>
<p class="small"><a href="index.php?reset=1">تصفير النتيجة والبدء من جديد</a></p>
<?php page_foot();
