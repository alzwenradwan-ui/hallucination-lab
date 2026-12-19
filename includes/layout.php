<?php
function page_head(string $title, string $active): void {
    global $SPOT, $TYPES;
    $total = count($SPOT) + count($TYPES);
    $links = ['home' => ['index.php', 'الرئيسية'], 'spot' => ['spot.php', '1. اكشف'], 'rag' => ['rag.php', '2. المصدر'], 'types' => ['types.php', '3. النوعان']]; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="index.php">مختبر الهلوسة</a>
  <nav>
    <?php foreach ($links as $key => $l): ?>
      <a href="<?= $l[0] ?>"<?= $active === $key ? ' class="on"' : '' ?>><?= e($l[1]) ?></a>
    <?php endforeach; ?>
    <span class="score">النتيجة: <?= score() ?> / <?= $total ?></span>
  </nav>
</header>
<main>
<?php }

function page_foot(): void { ?>
</main>
<footer>مشروع مادة ويب 4 · المحتوى محضّر سلفاً لتوضيح الفكرة وليس ناتجاً عن ذكاء اصطناعي حيّ</footer>
</body>
</html>
<?php }
