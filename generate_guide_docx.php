<?php
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Style\Language;

require __DIR__ . '/vendor/autoload.php';

$phpWord = new PhpWord();
$phpWord->getSettings()->setThemeFontLang(new Language('ar', 'en_US'));

$section = $phpWord->addSection([
    'marginLeft'  => Converter::cmToTwip(2),
    'marginRight' => Converter::cmToTwip(2),
    'marginTop'   => Converter::cmToTwip(2),
    'marginBottom'=> Converter::cmToTwip(2),
]);

$phpWord->addTitleStyle(1, ['size' => 24, 'bold' => true, 'color' => '0ea5e9'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$phpWord->addTitleStyle(2, ['size' => 18, 'bold' => true, 'color' => '1e293b'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
$phpWord->addTitleStyle(3, ['size' => 14, 'bold' => true, 'color' => '334155'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);

$phpWord->addParagraphStyle('pRTL', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
$phpWord->addParagraphStyle('pCenter', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$phpWord->addParagraphStyle('pStep', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT, 'spaceAfter' => 120]);

$section->addTitle('📋 نظام إدارة المهام والمستخدمين', 1);
$section->addText('دليل التركيب والتشغيل - خطوات 1 إلى 9 مع الصور التوضيحية', ['size' => 14, 'color' => '64748b', 'italic' => true], 'pCenter');
$section->addTextBreak(2);

// -- TOC --
$section->addTitle('📋 فهرس المحتويات', 2);
$tocItems = [
    '1. المتطلبات الأساسية',
    '2. الخطوة 1: نسخ ملفات المشروع وفتح المجلد',
    '3. الخطوة 2: تثبيت الاعتمادات - Composer',
    '4. إعداد قاعدة البيانات (خطوتين 3-4)',
    '5. تكوين ملف البيئة .env (خطوتين 5-6)',
    '6. تشغيل الترحيلات (الخطوة 7)',
    '7. توليد مفتاح التطبيق (الخطوة 8)',
    '8. تشغيل المنصة (الخطوة 9)',
];
foreach ($tocItems as $item) {
    $section->addText('• ' . $item, ['size' => 12], 'pRTL');
}
$section->addTextBreak(2);

$imagesBase = __DIR__ . '/صور_خطوات_تسطيب_المشروع';

// -- Section 1 --
$section->addTitle('🔧 1. المتطلبات الأساسية', 2);
$section->addText('قبل البدء في تثبيت النظام، تأكد من توفر المتطلبات التالية:', ['size' => 12], 'pRTL');
$section->addTextBreak(1);
$section->addTitle('متطلبات السيرفر:', 3);
$requirements = [
    'PHP 8.2 أو أحدث',
    'Composer 2.6 أو أحدث',
    'MySQL 5.7 أو أحدث (مفضل 8.0)',
    'Laravel Framework 11.x',
    'Apache مع mod_rewrite أو Nginx',
];
foreach ($requirements as $r) {
    $section->addText('✅ ' . $r, ['size' => 11], 'pRTL');
}
$section->addTextBreak(1);
$section->addTitle('إضافات PHP المطلوبة:', 3);
$extensions = ['BCMath', 'Ctype', 'Fileinfo', 'JSON', 'Mbstring', 'OpenSSL', 'PDO', 'Tokenizer', 'XML', 'GD'];
foreach ($extensions as $e) {
    $section->addText('• ' . $e . ' PHP Extension', ['size' => 11], 'pRTL');
}
$section->addTextBreak(2);

addStep($section, 1, 'نسخ ملفات المشروع وفتح المجلد',
    'انسخ ملفات المشروع إلى مجلد XAMPP/htdocs ثم افتح المجلد في الطرفية.', $imagesBase . '/step-1.png');

addStep($section, 2, 'تثبيت الاعتمادات - Composer',
    'شغّل الأمر composer install --no-dev لتثبيت جميع اعتمادات PHP.', $imagesBase . '/step-2.png');

$section->addTitle('🗄️ 3. إعداد قاعدة البيانات', 2);
addStep($section, 3, 'إنشاء قاعدة بيانات - phpMyAdmin',
    'افتح http://localhost/phpmyadmin وانقر على New لإنشاء قاعدة بيانات جديدة.', $imagesBase . '/step-3.png');

addStep($section, 4, 'تسمية قاعدة البيانات',
    'أدخل اسم قاعدة البيانات (مثال: task_management_db) واختر الترميز utf8mb4_unicode_ci.', $imagesBase . '/step-4.png');

$section->addTitle('⚙️ 4. تكوين ملف البيئة (.env)', 2);
addStep($section, 5, 'إعداد ملف .env',
    'انسخ .env.example إلى .env وافتحه في المحرر النصي.', $imagesBase . '/step-5.png');

addStep($section, 6, 'تعديل إعدادات قاعدة البيانات في .env',
    'عدّل DB_DATABASE, DB_USERNAME, DB_PASSWORD بمعلومات قاعدة البيانات الخاصة بك.', $imagesBase . '/step-6.png');

addStep($section, 7, 'تشغيل الترحيلات - Migrations',
    'شغّل php artisan migrate لإنشاء جداول قاعدة البيانات تلقائياً.', $imagesBase . '/step-7.png');

addStep($section, 8, 'توليد مفتاح التطبيق',
    'شغّل php artisan key:generate لتوليد مفتاح التشفير.', $imagesBase . '/step-8.png');

$section->addTitle('🚀 5. تشغيل المنصة', 2);
addStep($section, 9, 'تشغيل المنصة - php artisan serve',
    'شغّل php artisan serve ثم افتح المتصفح على http://localhost:8000', $imagesBase . '/step-9.png');

// -- Image helper --
function addStep($sec, $num, $title, $desc, $pngPath) {
    $sec->addTextBreak(1);
    $sec->addTitle("الخطوة $num: $title", 3);
    $sec->addText($desc, ['size' => 11], 'pRTL');
    $sec->addImage($pngPath, [
        'width' => Converter::cmToEmu(15),
        'height' => Converter::cmToEmu(9.5),
        'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
    ]);
    $sec->addTextBreak(1);
}

$section->addText('📌 احتفظ بنسخة احتياطية من قاعدة البيانات بانتظام.', ['size' => 10, 'color' => '64748b'], 'pRTL');
$section->addTextBreak(2);

$section->addText('جميع الحقوق محفوظة © 2026', ['size' => 10, 'color' => '94a3b8'], 'pCenter');

$writer = IOFactory::createWriter($phpWord);
$writer->save(__DIR__ . '/دليل_تثبيت_نظام_إدارة_المهام.docx');

echo "✅ DOCX created successfully!\n";
