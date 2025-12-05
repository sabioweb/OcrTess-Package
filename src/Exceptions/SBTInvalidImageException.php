<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract\Exceptions;

/**
 * Exception برای زمانی که فایل تصویر نامعتبر است یا وجود ندارد
 *
 * @package Sabioweb\OcrTesseract\Exceptions
 */
class SBTInvalidImageException extends SBTOcrException
{
    /**
     * InvalidImageException constructor.
     *
     * @param string $imagePath مسیر فایل تصویر
     * @param int $code کد خطا
     * @param \Throwable|null $previous Exception قبلی
     */
    public function __construct(
        string $imagePath,
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        $message = sprintf(
            'فایل تصویر نامعتبر است یا وجود ندارد: %s',
            $imagePath
        );
        parent::__construct($message, $code, $previous);
    }
}

