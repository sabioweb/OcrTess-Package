<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

use Sabioweb\OcrTesseract\Exceptions\SBTesseractNotFoundException;

/**
 * Factory برای ایجاد instanceهای OCR Engine
 *
 * @package Sabioweb\OcrTesseract
 */
class SBTOcrEngineFactory
{
    /**
     * ایجاد Tesseract OCR Engine
     *
     * @param string|null $tesseractPath مسیر باینری Tesseract
     * @return SBTesseractOcrEngine
     * @throws SBTesseractNotFoundException اگر Tesseract یافت نشود
     */
    public static function createTesseract(?string $tesseractPath = null): SBTesseractOcrEngine
    {
        return new SBTesseractOcrEngine($tesseractPath);
    }

    /**
     * ایجاد Tesseract OCR Engine با پیکربندی پیش‌فرض فارسی
     *
     * @param string|null $tesseractPath مسیر باینری Tesseract
     * @return SBTesseractOcrEngine
     * @throws SBTesseractNotFoundException اگر Tesseract یافت نشود
     */
    public static function createTesseractPersian(?string $tesseractPath = null): SBTesseractOcrEngine
    {
        return new SBTesseractOcrEngine($tesseractPath);
    }
}

