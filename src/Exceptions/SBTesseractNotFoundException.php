<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract\Exceptions;

/**
 * Exception برای زمانی که Tesseract در سیستم نصب نیست
 *
 * @package Sabioweb\OcrTesseract\Exceptions
 */
class SBTesseractNotFoundException extends SBTOcrException
{
    /**
     * TesseractNotFoundException constructor.
     *
     * @param string $message پیام خطا
     * @param int $code کد خطا
     * @param \Throwable|null $previous Exception قبلی
     */
    public function __construct(
        string $message = 'Tesseract OCR در سیستم یافت نشد. لطفاً Tesseract را نصب کنید.',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

