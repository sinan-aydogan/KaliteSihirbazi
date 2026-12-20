<?php

namespace App\Support;

use Smalot\PdfParser\Document;
use Smalot\PdfParser\Parser;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Plain text of a text PDF, with its words kept apart.
 *
 * Many PDFs (browser "print to PDF" files, CV sites) place every word with its own position instead of writing
 * space characters, and PHP's PDF parser then returns "Buözgeçmiş,hesapsahibitarafındanindirilmiştir.": text a
 * person cannot search and a language model cannot read. So the poppler program "pdftotext" is used when the server
 * has it (best: it also keeps the reading order of multi-column pages); without it the parser's text is used, and when
 * that has hardly any spaces the words are put back together from where each one sits on the page.
 */
class PdfTextReader
{
    /** Below this share of spaces among the characters the text is taken to be glued together (running text has about 1 in 6). */
    private const MIN_SPACE_SHARE = 0.06;

    /** @param  bool  $poppler  false skips the pdftotext program and always uses the PHP parser (tests, servers without it) */
    public function __construct(private readonly bool $poppler = true) {}

    public function read(string $pdf): string
    {
        $text = $this->poppler ? $this->withPoppler($pdf) : null;

        if ($text !== null && trim($text) !== '') {
            return $text;
        }

        $document = (new Parser)->parseContent($pdf);
        $text = $document->getText();

        return $this->looksGlued($text) ? $this->fromPositions($document) : $text;
    }

    private function withPoppler(string $pdf): ?string
    {
        $binary = (new ExecutableFinder)->find('pdftotext');
        if ($binary === null) {
            return null;
        }

        $path = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($path, $pdf);

        try {
            $process = new Process([$binary, '-enc', 'UTF-8', '-nopgbrk', '-q', $path, '-']);
            $process->setTimeout(60)->run();

            return $process->isSuccessful() ? $process->getOutput() : null;
        } catch (Throwable) {
            return null;
        } finally {
            @unlink($path);
        }
    }

    public function looksGlued(string $text): bool
    {
        $letters = preg_match_all('/\p{L}/u', $text);

        return $letters >= 200 && substr_count($text, ' ') / $letters < self::MIN_SPACE_SHARE;
    }

    /** Words that stand on one line (same height, moving right) are joined with spaces, another line starts a new line. */
    private function fromPositions(Document $document): string
    {
        $pages = [];

        foreach ($document->getPages() as $page) {
            $text = '';
            $previous = null;

            foreach ($page->getDataTm() as [$matrix, $fragment]) {
                $fragment = trim((string) $fragment);
                if ($fragment === '') {
                    continue;
                }

                [$x, $y] = [(float) $matrix[4], (float) $matrix[5]];
                $text .= $previous === null ? '' : (abs($y - $previous[1]) < 1.5 && $x >= $previous[0] ? ' ' : "\n");
                $text .= $fragment;
                $previous = [$x, $y];
            }

            $pages[] = $text;
        }

        return implode("\n\n", $pages);
    }
}
