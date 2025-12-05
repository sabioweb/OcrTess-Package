<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

/**
 * Interface اصلی برای OCR Engine
 *
 * @package Sabioweb\OcrTesseract
 */
interface SBTOcrEngineInterface
{
    /**
     * تشخیص متن از تصویر
     *
     * @param string $imagePath مسیر فایل تصویر
     * @param SBTOcrConfig $config پیکربندی OCR
     * @return SBTOcrResult نتیجه OCR
     * @throws \Sabioweb\OcrTesseract\Exceptions\SBTOcrException در صورت بروز خطا
     */
    public function recognize(string $imagePath, SBTOcrConfig $config): SBTOcrResult;

    /**
     * بررسی اینکه آیا موتور OCR در دسترس است
     *
     * @return bool
     */
    public function isAvailable(): bool;
}

