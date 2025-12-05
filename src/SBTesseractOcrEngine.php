<?php

declare(strict_types=1);

namespace Sabioweb\OcrTesseract;

use Sabioweb\OcrTesseract\Exceptions\SBTInvalidImageException;
use Sabioweb\OcrTesseract\Exceptions\SBTOcrException;
use Sabioweb\OcrTesseract\Exceptions\SBTesseractNotFoundException;

/**
 * پیاده‌سازی Tesseract OCR Engine
 *
 * @package Sabioweb\OcrTesseract
 */
class SBTesseractOcrEngine implements SBTOcrEngineInterface
{
    /**
     * مسیر باینری Tesseract
     *
     * @var string|null
     */
    private ?string $tesseractPath;

    /**
     * فرمت‌های تصویری پشتیبانی شده
     *
     * @var array<string>
     */
    private const SUPPORTED_IMAGE_FORMATS = ['png', 'jpg', 'jpeg', 'tiff', 'tif', 'bmp', 'gif'];

    /**
     * SBTesseractOcrEngine constructor.
     *
     * @param string|null $tesseractPath مسیر باینری Tesseract (null برای استفاده از PATH)
     * @throws SBTesseractNotFoundException اگر Tesseract یافت نشود
     */
    public function __construct(?string $tesseractPath = null)
    {
        $this->tesseractPath = $tesseractPath ?? $this->findTesseractBinary();
        
        if (!$this->isAvailable()) {
            throw new SBTesseractNotFoundException();
        }
    }

    /**
     * تشخیص متن از تصویر
     *
     * @param string $imagePath مسیر فایل تصویر
     * @param SBTOcrConfig $config پیکربندی OCR
     * @return SBTOcrResult نتیجه OCR
     * @throws SBTInvalidImageException اگر فایل تصویر نامعتبر باشد
     * @throws SBTOcrException در صورت بروز خطای دیگر
     */
    public function recognize(string $imagePath, SBTOcrConfig $config): SBTOcrResult
    {
        $this->validateImageFile($imagePath);

        // ایجاد فایل موقت برای خروجی
        $tempFile = tempnam(sys_get_temp_dir(), 'tesseract_output_');
        if ($tempFile === false) {
            throw new SBTOcrException('نمی‌توان فایل موقت ایجاد کرد');
        }

        try {
            $command = $this->buildCommand($imagePath, $tempFile, $config);
            $errorOutput = $this->executeCommand($command, $config->getTimeout());

            // Tesseract فایل خروجی را با پسوند .txt ایجاد می‌کند
            $outputFile = $tempFile . '.txt';
            
            // بررسی وجود فایل خروجی
            if (!file_exists($outputFile)) {
                $errorMsg = 'فایل خروجی Tesseract ایجاد نشد';
                if (!empty($errorOutput)) {
                    $errorMsg .= ': ' . $errorOutput;
                }
                throw new SBTOcrException($errorMsg);
            }

            // خواندن خروجی از فایل
            $output = file_get_contents($outputFile);
            if ($output === false) {
                throw new SBTOcrException('نمی‌توان خروجی Tesseract را خواند');
            }

            return new SBTOcrResult(trim($output));
        } finally {
            // پاک کردن فایل موقت
            @unlink($tempFile);
            @unlink($tempFile . '.txt');
        }
    }

    /**
     * بررسی اینکه آیا Tesseract در دسترس است
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        if ($this->tesseractPath === null) {
            return false;
        }

        return $this->testTesseractBinary($this->tesseractPath);
    }

    /**
     * یافتن باینری Tesseract در مسیرهای محلی و سیستم
     *
     * @return string|null
     */
    private function findTesseractBinary(): ?string
    {
        // اول: بررسی مسیرهای محلی در پکیج
        $localPaths = $this->getLocalBinaryPaths();
        foreach ($localPaths as $path) {
            if (file_exists($path)) {
                // تلاش برای قابل اجرا کردن در Linux/Mac
                if (PHP_OS_FAMILY !== 'Windows' && !is_executable($path)) {
                    @chmod($path, 0755);
                }
                
                if ($this->testTesseractBinary($path)) {
                    return $path;
                }
            }
        }
        
        // دوم: بررسی متغیر محیطی
        $envPath = getenv('TESSERACT_PATH');
        if ($envPath && file_exists($envPath)) {
            if ($this->testTesseractBinary($envPath)) {
                return $envPath;
            }
        }
        
        // سوم: بررسی مسیرهای سیستم
        $systemPaths = $this->getSystemBinaryPaths();
        foreach ($systemPaths as $path) {
            if ($this->testTesseractBinary($path)) {
                return $path;
            }
        }

        return null;
    }
    
    /**
     * دریافت مسیرهای محلی باینری Tesseract در پکیج
     *
     * @return array<string>
     */
    private function getLocalBinaryPaths(): array
    {
        // پیدا کردن root پکیج (از src/ به بالا)
        $packageRoot = dirname(__DIR__, 1);
        $paths = [];
        
        if (PHP_OS_FAMILY === 'Windows') {
            $paths = [
                $packageRoot . '\\bin\\tesseract.exe',
                $packageRoot . '\\bin\\tesseract',
            ];
        } else {
            $paths = [
                $packageRoot . '/bin/tesseract',
            ];
        }
        
        return $paths;
    }
    
    /**
     * دریافت مسیرهای سیستم باینری Tesseract
     *
     * @return array<string>
     */
    private function getSystemBinaryPaths(): array
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return [
                'C:\\Program Files\\Tesseract-OCR\\tesseract.exe',
                'C:\\Program Files (x86)\\Tesseract-OCR\\tesseract.exe',
                'C:\\Tesseract-OCR\\tesseract.exe',
                'tesseract', // در PATH
            ];
        } else {
            return [
                'tesseract',
                '/usr/bin/tesseract',
                '/usr/local/bin/tesseract',
                '/opt/homebrew/bin/tesseract', // macOS Apple Silicon
            ];
        }
    }
    
    /**
     * تست اجرای باینری Tesseract
     *
     * @param string $path مسیر باینری
     * @return bool
     */
    private function testTesseractBinary(string $path): bool
    {
        if (PHP_OS_FAMILY === 'Windows') {
            if (strpos($path, '\\') !== false || strpos($path, '.exe') !== false) {
                // مسیر کامل Windows
                if (!file_exists($path)) {
                    return false;
                }
                $command = '"' . $path . '" --version 2>&1';
            } else {
                // فقط نام دستور - تست مستقیم اجرا
                $command = $path . ' --version 2>&1';
            }
        } else {
            $command = escapeshellarg($path) . ' --version 2>&1';
        }
        
        $output = @shell_exec($command);
        
        // بررسی اینکه آیا واقعاً اجرا شد یا خطا داد
        if ($output === null) {
            return false;
        }
        
        // اگر خطای "not recognized" داشت، false برگردان
        if (stripos($output, 'not recognized') !== false || 
            stripos($output, 'is not recognized') !== false) {
            return false;
        }
        
        return stripos($output, 'tesseract') !== false;
    }

    /**
     * اعتبارسنجی فایل تصویر
     *
     * @param string $imagePath مسیر فایل
     * @return void
     * @throws SBTInvalidImageException اگر فایل نامعتبر باشد
     */
    private function validateImageFile(string $imagePath): void
    {
        if (!file_exists($imagePath)) {
            throw new SBTInvalidImageException($imagePath);
        }

        if (!is_readable($imagePath)) {
            throw new SBTInvalidImageException($imagePath);
        }

        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        if (!in_array($extension, self::SUPPORTED_IMAGE_FORMATS, true)) {
            throw new SBTInvalidImageException(
                $imagePath . ' (فرمت تصویر پشتیبانی نمی‌شود)'
            );
        }

        // بررسی نوع MIME
        $mimeType = mime_content_type($imagePath);
        if ($mimeType === false || strpos($mimeType, 'image/') !== 0) {
            throw new SBTInvalidImageException(
                $imagePath . ' (نوع فایل تصویر نیست)'
            );
        }
    }

    /**
     * ساخت دستور Tesseract
     *
     * @param string $imagePath مسیر تصویر
     * @param string $outputPath مسیر فایل خروجی (بدون پسوند)
     * @param SBTOcrConfig $config پیکربندی
     * @return string دستور کامل
     */
    private function buildCommand(string $imagePath, string $outputPath, SBTOcrConfig $config): string
    {
        $tesseractCmd = $this->tesseractPath ?? 'tesseract';
        
        // در Windows، اگر مسیر کامل باشد، از quotes استفاده می‌کنیم
        if (PHP_OS_FAMILY === 'Windows') {
            if (strpos($tesseractCmd, '\\') !== false || strpos($tesseractCmd, '.exe') !== false || file_exists($tesseractCmd)) {
                // مسیر کامل Windows یا فایل موجود
                $command = '"' . $tesseractCmd . '"';
            } else {
                // فقط نام دستور - استفاده مستقیم (PATH باید تنظیم شده باشد)
                $command = $tesseractCmd;
            }
        } else {
            $command = escapeshellarg($tesseractCmd);
        }
        
        // تنظیم TESSDATA_PREFIX برای استفاده از tessdata محلی
        $tessdataPrefix = $this->getTessdataPath();
        if ($tessdataPrefix !== null) {
            if (PHP_OS_FAMILY === 'Windows') {
                $command = 'set TESSDATA_PREFIX=' . escapeshellarg($tessdataPrefix) . ' && ' . $command;
            } else {
                $command = 'TESSDATA_PREFIX=' . escapeshellarg($tessdataPrefix) . ' ' . $command;
            }
        }
        
        $command .= ' ' . escapeshellarg($imagePath);
        $command .= ' ' . escapeshellarg($outputPath);

        // زبان
        if ($config->getLanguage() !== 'eng') {
            $command .= ' -l ' . escapeshellarg($config->getLanguage());
        }

        // DPI
        if ($config->getDpi() !== null) {
            $command .= ' --dpi ' . escapeshellarg((string)$config->getDpi());
        }

        // PSM
        if ($config->getPsm() !== null) {
            $command .= ' --psm ' . escapeshellarg((string)$config->getPsm());
        }

        // OEM
        if ($config->getOem() !== null) {
            $command .= ' --oem ' . escapeshellarg((string)$config->getOem());
        }

        $command .= ' 2>&1'; // خطاها را هم بگیر

        return $command;
    }
    
    /**
     * دریافت مسیر tessdata محلی
     *
     * @return string|null
     */
    private function getTessdataPath(): ?string
    {
        // بررسی متغیر محیطی
        $envTessdata = getenv('TESSDATA_PREFIX');
        if ($envTessdata && file_exists($envTessdata) && is_dir($envTessdata)) {
            return $envTessdata;
        }
        
        // بررسی مسیر محلی در پکیج
        $packageRoot = dirname(__DIR__, 1);
        $tessdataPath = $packageRoot . '/tessdata';
        
        if (file_exists($tessdataPath) && is_dir($tessdataPath)) {
            return $tessdataPath;
        }
        
        return null;
    }

    /**
     * اجرای دستور Tesseract
     *
     * @param string $command دستور
     * @param int|null $timeout Timeout (ثانیه)
     * @return string خروجی خطا (در صورت وجود)
     * @throws SBTOcrException در صورت بروز خطا
     */
    private function executeCommand(string $command, ?int $timeout = null): string
    {
        // در Windows از timeout استفاده نمی‌کنیم چون مشکل ایجاد می‌کند
        // می‌توانیم در آینده از proc_open استفاده کنیم برای timeout واقعی
        
        $output = shell_exec($command);
        $errorOutput = '';

        // بررسی خطاهای Tesseract
        if ($output !== null) {
            // اگر خروجی شامل خطا باشد
            if (stripos($output, 'Error') !== false || stripos($output, 'error') !== false) {
                // بررسی اینکه آیا واقعاً خطا است یا فقط یک پیام عادی
                if (stripos($output, 'Tesseract') === false && stripos($output, 'version') === false) {
                    throw new SBTOcrException('خطا در پردازش OCR: ' . $output);
                }
            }
            $errorOutput = $output;
        }

        return $errorOutput;
    }
}

