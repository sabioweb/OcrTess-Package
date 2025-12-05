<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

/**
 * کلاس برای نگهداری نتایج OCR
 *
 * @package Sabioweb\OcrTesseract
 */
class SBTOcrResult
{
    /**
     * متن تشخیص داده شده
     *
     * @var string
     */
    private string $text;

    /**
     * Confidence score (در صورت در دسترس بودن)
     *
     * @var float|null
     */
    private ?float $confidence;

    /**
     * OcrResult constructor.
     *
     * @param string $text متن تشخیص داده شده
     * @param float|null $confidence Confidence score
     */
    public function __construct(string $text, ?float $confidence = null)
    {
        $this->text = $text;
        $this->confidence = $confidence;
    }

    /**
     * دریافت متن تشخیص داده شده
     *
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }

    /**
     * دریافت Confidence score
     *
     * @return float|null
     */
    public function getConfidence(): ?float
    {
        return $this->confidence;
    }

    /**
     * بررسی اینکه آیا Confidence score در دسترس است
     *
     * @return bool
     */
    public function hasConfidence(): bool
    {
        return $this->confidence !== null;
    }
}

