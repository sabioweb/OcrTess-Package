# پوشه مدل‌های زبان Tesseract (tessdata)

این پوشه برای قرار دادن فایل‌های مدل زبان Tesseract استفاده می‌شود.

## فایل‌های مورد نیاز

### حداقل:
- `fas.traineddata` - مدل زبان فارسی
- `eng.traineddata` - مدل زبان انگلیسی

### سایر زبان‌ها (اختیاری):
- `ara.traineddata` - عربی
- `urd.traineddata` - اردو
- و سایر زبان‌های مورد نیاز

## دانلود

فایل‌های tessdata را از یکی از منابع زیر دانلود کنید:

1. **توصیه شده**: [tessdata_fast](https://github.com/tesseract-ocr/tessdata_fast) - سریع‌تر
2. **دقیق‌تر**: [tessdata_best](https://github.com/tesseract-ocr/tessdata_best) - دقت بالاتر
3. **استاندارد**: [tessdata](https://github.com/tesseract-ocr/tessdata) - تعادل بین سرعت و دقت

## نحوه استفاده

1. فایل‌های `.traineddata` را در این پوشه قرار دهید
2. پکیج به صورت خودکار از این پوشه استفاده می‌کند
3. یا می‌توانید متغیر محیطی `TESSDATA_PREFIX` را تنظیم کنید

## حجم فایل‌ها

- هر فایل زبان حدود 2-5 MB است
- `fas.traineddata` (فارسی): حدود 3-4 MB
- `eng.traineddata` (انگلیسی): حدود 2-3 MB

## نکات

- فایل‌ها باید با نسخه Tesseract سازگار باشند
- برای Tesseract 5.x از tessdata 5.x استفاده کنید
- برای Tesseract 4.x از tessdata 4.x استفاده کنید


