<?php

namespace App\Services\Ai\Rag;

use App\Support\PdfTextReader;
use Illuminate\Http\UploadedFile;
use Throwable;
use ZipArchive;

/**
 * Plain text of an uploaded document: text PDFs, .docx, and text files (.txt, .md, .csv). A scanned PDF or an
 * image has no text to read without OCR and yields null.
 */
class DocumentTextExtractor
{
    public const EXTENSIONS = ['pdf', 'docx', 'txt', 'md', 'csv'];

    /** The longest text taken from one document, in characters. */
    public const MAX_CHARS = 500000;

    public function extract(UploadedFile $file): ?string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        try {
            $text = match ($extension) {
                'pdf' => (new PdfTextReader)->read((string) file_get_contents($file->getRealPath())),
                'docx' => $this->fromDocx($file->getRealPath()),
                'txt', 'md', 'csv' => $this->fromText((string) file_get_contents($file->getRealPath())),
                default => null,
            };
        } catch (Throwable) {
            return null;
        }

        $text = trim((string) preg_replace(["/[ \t]+/u", "/\n{3,}/"], [' ', "\n\n"], str_replace("\r", '', (string) $text)));

        return $text === '' ? null : mb_substr($text, 0, self::MAX_CHARS);
    }

    private function fromDocx(string $path): ?string
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            return null;
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            return null;
        }

        // a heading style becomes a markdown heading so the chunker can use it as a section title
        $xml = preg_replace('#<w:p[ >](?:(?!</w:p>).)*?<w:pStyle w:val="(?:Heading|Balk|Title)[^"]*"/?>(?:(?!</w:p>).)*?</w:p>#s', "\n# $0", $xml) ?? $xml;
        $xml = preg_replace(['#</w:p>#', '#<w:(?:br|tab)\s*/>#'], ["\n", ' '], $xml) ?? $xml;

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function fromText(string $raw): string
    {
        if (! mb_check_encoding($raw, 'UTF-8')) {
            $raw = mb_convert_encoding($raw, 'UTF-8', 'Windows-1254');
        }

        return $raw;
    }
}
