# OCR Tesseract Persian

یک پکیج PHP خالص برای یکپارچه‌سازی Tesseract OCR با پشتیبانی از زبان فارسی.

## نصب

```bash
composer require sabioweb/ocrtess-package
```

## پیش‌نیازها

- PHP 7.4 یا بالاتر
- Tesseract OCR (نصب شده در سیستم یا باینری محلی در پکیج)

### روش 1: استفاده از باینری محلی (پیشنهادی برای هاست بدون دسترسی)

برای استفاده در هاست بدون دسترسی نصب، می‌توانید باینری Tesseract را در خود پکیج قرار دهید:

1. **دانلود باینری Tesseract:**
   - Linux: از [GitHub Releases](https://github.com/tesseract-ocr/tesseract/releases)
   - Windows: از [UB-Mannheim](https://github.com/UB-Mannheim/tesseract/wiki)

2. **قرار دادن باینری:**
   - Linux: فایل `tesseract` را در `bin/tesseract` قرار دهید
   - Windows: فایل `tesseract.exe` را در `bin/tesseract.exe` قرار دهید
   - در Linux: `chmod +x bin/tesseract` برای قابل اجرا کردن

3. **دانلود فایل‌های tessdata:**
   - فایل‌های `.traineddata` را از [tessdata](https://github.com/tesseract-ocr/tessdata) دانلود کنید
   - حداقل `fas.traineddata` و `eng.traineddata` را در `tessdata/` قرار دهید

پکیج به صورت خودکار باینری محلی را پیدا می‌کند و استفاده می‌کند.

### روش 2: نصب Tesseract در سیستم

#### Ubuntu/Debian
```bash
sudo apt-get install tesseract-ocr tesseract-ocr-fas
```

#### macOS
```bash
brew install tesseract tesseract-lang
```

#### Windows
دانلود و نصب از [GitHub Tesseract](https://github.com/UB-Mannheim/tesseract/wiki)

## استفاده سریع

### مثال پایه

```php
use Sabioweb\OcrTesseract\SBTOcrEngineFactory;
use Sabioweb\OcrTesseract\SBTOcrConfigBuilder;

// ایجاد Engine
$engine = SBTOcrEngineFactory::createTesseract();

// ساخت پیکربندی فارسی
$config = SBTOcrConfigBuilder::create()
    ->setLanguage('fas')
    ->setDpi(300)
    ->build();

// تشخیص متن
$result = $engine->recognize('path/to/image.png', $config);
echo $result->getText();
```

### استفاده با پیکربندی پیشرفته

```php
use Sabioweb\OcrTesseract\SBTOcrEngineFactory;
use Sabioweb\OcrTesseract\SBTOcrConfigBuilder;

$engine = SBTOcrEngineFactory::createTesseract();

// پیکربندی پیشرفته با PSM و OEM
$config = SBTOcrConfigBuilder::create()
    ->setLanguage('fas')
    ->setDpi(300)
    ->setPsm(6)  // Page Segmentation Mode
    ->setOem(3)  // OCR Engine Mode
    ->setTimeout(60)  // Timeout 60 ثانیه
    ->build();

$result = $engine->recognize('document.png', $config);
echo $result->getText();

// بررسی Confidence Score (در صورت در دسترس بودن)
if ($result->hasConfidence()) {
    echo 'Confidence: ' . $result->getConfidence();
}
```

### استفاده مستقیم از کلاس‌ها

```php
use Sabioweb\OcrTesseract\SBTesseractOcrEngine;
use Sabioweb\OcrTesseract\SBTOcrConfig;

// ایجاد Engine با مسیر سفارشی Tesseract
$engine = new SBTesseractOcrEngine('/usr/local/bin/tesseract');

// ایجاد پیکربندی
$config = new SBTOcrConfig('fas', 300, 6, 3);

$result = $engine->recognize('image.jpg', $config);
echo $result->getText();
```

## زبان‌های پشتیبانی شده

- `fas` - فارسی
- `eng` - انگلیسی
- `ara` - عربی
- `urd` - اردو

## مدیریت خطاها

```php
use Sabioweb\Tesseract\SBTOcrEngineFactory;
use Sabioweb\OcrTesseract\Exceptions\SBTesseractNotFoundException;
use Sabioweb\OcrTesseract\Exceptions\SBTInvalidImageException;
use Sabioweb\OcrTesseract\Exceptions\SBTOcrException;

try {
    $engine = SBTOcrEngineFactory::createTesseract();
    $result = $engine->recognize('image.png', $config);
} catch (SBTesseractNotFoundException $e) {
    echo 'Tesseract نصب نیست: ' . $e->getMessage();
} catch (SBTInvalidImageException $e) {
    echo 'فایل تصویر نامعتبر: ' . $e->getMessage();
} catch (SBTOcrException $e) {
    echo 'خطای OCR: ' . $e->getMessage();
}
```

## تست

```bash
composer install
vendor/bin/phpunit
```

## مستندات API

### SBTOcrEngineInterface

- `recognize(string $imagePath, SBTOcrConfig $config): SBTOcrResult` - تشخیص متن از تصویر
- `isAvailable(): bool` - بررسی در دسترس بودن موتور

### SBTOcrConfig

- `getLanguage(): string` - دریافت زبان OCR
- `getDpi(): ?int` - دریافت DPI
- `getPsm(): ?int` - دریافت Page Segmentation Mode
- `getOem(): ?int` - دریافت OCR Engine Mode
- `getTimeout(): ?int` - دریافت Timeout

### SBTOcrResult

- `getText(): string` - دریافت متن تشخیص داده شده
- `getConfidence(): ?float` - دریافت Confidence Score
- `hasConfidence(): bool` - بررسی وجود Confidence Score

## مجوز

این پروژه تحت مجوز GPL-3.0-or-later منتشر شده است.

