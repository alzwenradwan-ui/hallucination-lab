# مختبر الهلوسة (Hallucination Lab)

موقع تفاعلي بسيط يشرح مصطلح هلوسة الذكاء الاصطناعي عبر ثلاثة أنشطة قصيرة:
1. اكشف الجملة المهلوسة
2. بمصدر وبدون مصدر (فكرة RAG)
3. نوعا الهلوسة: داخلية وخارجية

> ملاحظة: لا يحتاج قاعدة بيانات. المحتوى مُحضّر سلفاً في `includes/data.php` لتوضيح الفكرة، وليس ناتجاً عن ذكاء اصطناعي حي.

## التشغيل
- **XAMPP:** ضع المجلد في `htdocs` وشغّل `Apache`، ثم افتح `http://localhost/hallucination-lab/` (أو `http://localhost:8080/hallucination-lab/` إذا كان منفذ Apache 8080).
- **بدون XAMPP:** من داخل المجلد نفّذ `php -S localhost:8000` ثم افتح `http://localhost:8000`.

## الملفات
- `index.php`: الصفحة الرئيسية.
- `spot.php`, `rag.php`, `types.php`: الأنشطة الثلاثة.
- `includes/data.php`: المحتوى.
- `includes/layout.php`: الترويسة والتذييل.
- `assets/style.css`: التنسيق.
- `ai-hallucinations-radwan-alzwen.pdf`: ملف حلقة البحث.
- `ai-hallucinations-radwan-alzwen.pptx`: العرض التقديمي.

## بيانات التسليم
- المقرر: ويب 4 — موضوع حلقة البحث: هلوسة الذكاء الاصطناعي.
- الطالب: رضوان الزوين.
- رابط المستودع: https://github.com/alzwenradwan-ui/hallucination-lab
