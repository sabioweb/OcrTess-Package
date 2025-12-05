<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

/**
 * Builder برای ساخت پیکربندی OCR به صورت fluent
 *
 * @package Sabioweb\OcrTesseract
 */
class SBTOcrConfigBuilder
{
    /**
     * زبان OCR
     *
     * @var string
     */
    private string $language = 'eng';

    /**
     * DPI تصویر
     *
     * @var int|null
     */
    private ?int $dpi = null;

    /**
     * Page Segmentation Mode
     *
     * @var int|null
     */
    private ?int $psm = null;

    /**
     * OCR Engine Mode
     *
     * @var int|null
     */
    private ?int $oem = null;

    /**
     * Timeout
     *
     * @var int|null
     */
    private ?int $timeout = null;

    /**
     * ایجاد یک instance جدید از Builder
     *
     * @return self
     */
    public static function create(): self
    {
        return new self();
    }

    /**
     * تنظیم زبان OCR
     *
     * @param string $language کد زبان (ISO 639-3)
     * @return self
     */
    public function setLanguage(string $language): self
    {
        $this->language = $language;
        return $this;
    }

    /**
     * تنظیم DPI
     *
     * @param int $dpi
     * @return self
     */
    public function setDpi(int $dpi): self
    {
        $this->dpi = $dpi;
        return $this;
    }

    /**
     * تنظیم Page Segmentation Mode
     *
     * @param int $psm
     * @return self
     */
    public function setPsm(int $psm): self
    {
        $this->psm = $psm;
        return $this;
    }

    /**
     * تنظیم OCR Engine Mode
     *
     * @param int $oem
     * @return self
     */
    public function setOem(int $oem): self
    {
        $this->oem = $oem;
        return $this;
    }

    /**
     * تنظیم Timeout
     *
     * @param int $timeout
     * @return self
     */
    public function setTimeout(int $timeout): self
    {
        $this->timeout = $timeout;
        return $this;
    }

    /**
     * ساخت SBTOcrConfig نهایی
     *
     * @return SBTOcrConfig
     */
    public function build(): SBTOcrConfig
    {
        return new SBTOcrConfig(
            $this->language,
            $this->dpi,
            $this->psm,
            $this->oem,
            $this->timeout
        );
    }
}

