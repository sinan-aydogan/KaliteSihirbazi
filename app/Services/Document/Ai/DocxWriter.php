<?php

namespace App\Services\Document\Ai;

use RuntimeException;
use ZipArchive;

/**
 * Writes plain text (with simple "# heading" lines) as a real .docx file, so that what an agent drafts or revises
 * becomes the file of a document revision like any uploaded one. No external library: a .docx is a small zip.
 */
class DocxWriter
{
    /** Returns the path of a temporary .docx file; the caller moves or deletes it. */
    public function write(string $text, ?string $title = null): string
    {
        $paragraphs = [];
        if (filled($title)) {
            $paragraphs[] = $this->paragraph((string) $title, 'Title');
        }
        foreach (preg_split('/\R/u', trim($text)) ?: [] as $line) {
            $line = rtrim($line);
            if ($line === '') {
                continue;
            }
            if (preg_match('/^(#{1,3})\s+(.*)$/u', $line, $match)) {
                $paragraphs[] = $this->paragraph($match[2], 'Heading'.strlen($match[1]));
            } elseif (preg_match('/^\s*[-*•]\s+(.*)$/u', $line, $match)) {
                $paragraphs[] = $this->paragraph('• '.$match[1]);
            } else {
                $paragraphs[] = $this->paragraph($line);
            }
        }

        $path = tempnam(sys_get_temp_dir(), 'docx').'.docx';
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('DOCX dosyası oluşturulamadı.');
        }
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/><Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
        $zip->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('word/styles.xml', $this->styles());
        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'.implode('', $paragraphs).'<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1417" w:right="1417" w:bottom="1417" w:left="1417" w:header="708" w:footer="708" w:gutter="0"/></w:sectPr></w:body></w:document>');
        $zip->close();

        return $path;
    }

    private function paragraph(string $text, ?string $style = null): string
    {
        $properties = $style ? '<w:pPr><w:pStyle w:val="'.$style.'"/></w:pPr>' : '';

        return '<w:p>'.$properties.'<w:r><w:t xml:space="preserve">'.htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</w:t></w:r></w:p>';
    }

    private function styles(): string
    {
        $style = fn (string $id, string $name, int $size) => '<w:style w:type="paragraph" w:styleId="'.$id.'"><w:name w:val="'.$name.'"/><w:basedOn w:val="Normal"/><w:pPr><w:spacing w:before="240" w:after="120"/></w:pPr><w:rPr><w:b/><w:sz w:val="'.$size.'"/></w:rPr></w:style>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:rPr><w:sz w:val="22"/></w:rPr><w:pPr><w:spacing w:after="120"/></w:pPr></w:style>'
            .$style('Title', 'Title', 36).$style('Heading1', 'heading 1', 30).$style('Heading2', 'heading 2', 26).$style('Heading3', 'heading 3', 24).'</w:styles>';
    }
}
