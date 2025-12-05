<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

/**
 * کلاس برای مدیریت پیکربندی OCR
 *
 * @package Sabioweb\OcrTesseract
 */
class SBTOcrConfig
{
    /**
     * زبان OCR (کد ISO 639-3)
     *
     * @var string
     */
    private string $language;

    /**
     * DPI تصویر
     *
     * @var int|null
     */
    private ?int $dpi;

    /**
     * Page Segmentation Mode (PSM)
     *
     * @var int|null
     */
    private ?int $psm;

    /**
     * OCR Engine Mode (OEM)
     *
     * @var int|null
     */
    private ?int $oem;

    /**
     * Timeout برای اجرای Tesseract (ثانیه)
     *
     * @var int|null
     */
    private ?int $timeout;

    /**
     * زبان‌های پشتیبانی شده
     *
     * @var array<string>
     */
    private const SUPPORTED_LANGUAGES = [
        'fas', // فارسی
        'eng', // انگلیسی
        'ara', // عربی
        'urd', // اردو
    ];

    /**
     * SBTOcrConfig constructor.
     *
     * @param string $language زبان OCR
     * @param int|null $dpi DPI تصویر
     * @param int|null $psm Page Segmentation Mode
     * @param int|null $oem OCR Engine Mode
     * @param int|null $timeout Timeout برای اجرا
     */
    public function __construct(
        string $language = 'eng',
        ?int $dpi = null,
        ?int $psm = null,
        ?int $oem = null,
        ?int $timeout = null
    ) {
        $this->setLanguage($language);
        $this->dpi = $dpi;
        $this->psm = $psm;
        $this->oem = $oem;
        $this->timeout = $timeout;
    }

    /**
     * تنظیم زبان OCR
     *
     * @param string $language کد زبان (ISO 639-3)
     * @return void
     * @throws \InvalidArgumentException اگر زبان پشتیبانی نشود
     */
    public function setLanguage(string $language): void
    {
        if (!in_array($language, self::SUPPORTED_LANGUAGES, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    'زبان "%s" پشتیبانی نمی‌شود. زبان‌های پشتیبانی شده: %s',
                    $language,
                    implode(', ', self::SUPPORTED_LANGUAGES)
                )
            );
        }
        $this->language = $language;
    }

    /**
     * دریافت زبان OCR
     *
     * @return string
     */
    public function getLanguage(): string
    {
        return $this->language;
    }

    /**
     * تنظیم DPI
     *
     * @param int|null $dpi
     * @return void
     */
    public function setDpi(?int $dpi): void
    {
        $this->dpi = $dpi;
    }

    /**
     * دریافت DPI
     *
     * @return int|null
     */
    public function getDpi(): ?int
    {
        return $this->dpi;
    }

    /**
     * تنظیم Page Segmentation Mode
     *
     * @param int|null $psm
     * @return void
     */
    public function setPsm(?int $psm): void
    {
        $this->psm = $psm;
    }

    /**
     * دریافت Page Segmentation Mode
     *
     * @return int|null
     */
    public function getPsm(): ?int
    {
        return $this->psm;
    }

    /**
     * تنظیم OCR Engine Mode
     *
     * @param int|null $oem
     * @return void
     */
    public function setOem(?int $oem): void
    {
        $this->oem = $oem;
    }

    /**
     * دریافت OCR Engine Mode
     *
     * @return int|null
     */
    public function getOem(): ?int
    {
        return $this->oem;
    }

    /**
     * تنظیم Timeout
     *
     * @param int|null $timeout
     * @return void
     */
    public function setTimeout(?int $timeout): void
    {
        $this->timeout = $timeout;
    }

    /**
     * دریافت Timeout
     *
     * @return int|null
     */
    public function getTimeout(): ?int
    {
        return $this->timeout;
    }

    /**
     * دریافت لیست زبان‌های پشتیبانی شده
     *
     * @return array<string>
     */
    public static function getSupportedLanguages(): array
    {
        return self::SUPPORTED_LANGUAGES;
    }
}

