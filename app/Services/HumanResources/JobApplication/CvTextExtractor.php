<?php

namespace App\Services\HumanResources\JobApplication;

use Smalot\PdfParser\Parser;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;
use ZipArchive;

/**
 * Plain text of an uploaded CV, for the job application analysis agent.
 * Reads text PDFs and .docx; anything else (scanned PDFs, images, legacy
 * .doc) has no text to read without OCR and yields null, so the analysis
 * falls back to the application record alone.
 */
class CvTextExtractor
{
    public function extract(Media $media): ?string
    {
        $extension = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));

        try {
            $text = match ($extension) {
                'pdf' => $this->fromPdf($media),
                'docx' => $this->fromDocx($media),
                default => null,
            };
        } catch (Throwable) {
            return null;
        }

        $text = trim((string) preg_replace(["/[ \t]+/u", "/\n{3,}/"], [' ', "\n\n"], str_replace("\r", '', (string) $text)));

        return $text === '' ? null : $text;
    }

    private function fromPdf(Media $media): string
    {
        return (new Parser)->parseContent($this->contents($media))->getText();
    }

    private function fromDocx(Media $media): ?string
    {
        $path = tempnam(sys_get_temp_dir(), 'cv');
        file_put_contents($path, $this->contents($media));

        try {
            $zip = new ZipArchive;
            if ($zip->open($path) !== true) {
                return null;
            }
            $xml = $zip->getFromName('word/document.xml');
            $zip->close();
        } finally {
            @unlink($path);
        }

        if ($xml === false) {
            return null;
        }

        $xml = preg_replace(['#</w:p>#', '#<w:(?:br|tab)\s*/>#'], ["\n", ' '], $xml) ?? $xml;

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function contents(Media $media): string
    {
        $stream = $media->stream();

        return (string) stream_get_contents($stream);
    }
}
