<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Table;

use JoDeveloper\LaravelPdf\Renderers\Prepared\BloodDeflate;
use JoDeveloper\LaravelPdf\Renderers\RenderLimits;
use JoDeveloper\LaravelPdf\RenderException;

/** @internal Emit the classic Type 1 object order used by engine/core/src/pdf.blood. */
final class TablePdf
{
    private string $bytes = "%PDF-1.7\n%\xe2\xe3\xcf\xd3\n";

    private array $offsets = [];

    private array $pages = [];

    private array $empty = [];

    /** @var list<string> */
    private array $queued = [];

    public function __construct(private readonly int $deadline, private readonly bool $regular = false) {}

    public function page(string $commands): void
    {
        $this->check();
        if ($this->regular) {
            $this->queued[] = $commands;

            return;
        }
        $id = 7 + 4 * count($this->pages);
        $content = $id + 2;
        $packed = BloodDeflate::compress($commands);
        $this->object($content, '<< /Filter /FlateDecode /Length '.strlen($packed)." >>\nstream\n".$packed."\nendstream");
        $refs = "$content 0 R";

        $this->empty[] = $id + 1;
        $this->empty[] = $id + 3;
        $refs = '['.($id + 1).' 0 R '.$refs.' '.($id + 3).' 0 R]';
        $this->object($id, "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 594.96 841.92] /Contents $refs /Resources 6 0 R >>");
        $this->pages[] = "$id 0 R";
    }

    public function finish(string $title, string $heading, string $destination): string
    {
        if ($this->regular) {
            return $this->finishRegular($title, $heading, $destination);
        }
        foreach ($this->empty as $id) {
            $this->object($id, "<< /Length 0 >>\nstream\n\nendstream");
        }
        $this->fonts(7 + 4 * count($this->pages));
        $this->object(3, '<< /Title ('.self::escape($title).') /Creator (bloodpdf 1.8.2) /Producer (bloodpdf 1.8.2 \(Pure Blood\)) >>');
        $this->object(2, '<< /Type /Pages /Kids ['.implode(' ', $this->pages).'] /Count '.count($this->pages).' >>');
        $outlines = '';
        if ($heading !== '') {
            $root = count($this->offsets) + 2;
            $item = $root + 1;
            $this->object($item, '<< /Title ('.self::escape($heading).") /Parent $root 0 R /Dest [".$this->pages[0]." /XYZ null $destination null] >>");
            $this->object($root, "<< /Type /Outlines /First $item 0 R /Last $item 0 R /Count 1 >>");
            $outlines = " /Outlines $root 0 R";
        }
        $this->object(1, "<< /Type /Catalog /Pages 2 0 R$outlines >>");

        return $this->trailer();
    }

    private function finishRegular(string $title, string $heading, string $destination): string
    {
        // The engine's regular layout writes fonts first, then one stream per page.
        $this->fonts(7);
        $count = count($this->queued);
        $kids = [];
        foreach ($this->queued as $i => $commands) {
            $page = 9 + $i;
            $content = 9 + $count + $i;
            $packed = BloodDeflate::compress($commands);
            $this->check();
            $this->object($content, '<< /Filter /FlateDecode /Length '.strlen($packed)." >>\nstream\n".$packed."\nendstream");
            $this->object($page, "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 594.96 841.92] /Contents $content 0 R /Resources 6 0 R >>");
            $kids[] = "$page 0 R";
        }
        $this->object(3, '<< /Title ('.self::escape($title).') /Creator (bloodpdf 1.8.2) /Producer (bloodpdf 1.8.2 \(Pure Blood\)) >>');
        $this->object(2, '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$count.' >>');
        $outlines = '';
        if ($heading !== '') {
            $root = 9 + 2 * $count;
            $item = $root + 1;
            $this->object($item, '<< /Title ('.self::escape($heading).") /Parent $root 0 R /Dest [9 0 R /XYZ null $destination null] >>");
            $this->object($root, "<< /Type /Outlines /First $item 0 R /Last $item 0 R /Count 1 >>");
            $outlines = " /Outlines $root 0 R";
        }
        $this->object(1, "<< /Type /Catalog /Pages 2 0 R$outlines >>");

        return $this->trailer();
    }

    private function trailer(): string
    {
        $count = count($this->offsets) + 1;
        $xref = strlen($this->bytes);
        $this->bytes .= "xref\n0 $count\n0000000000 65535 f \n";
        for ($id = 1; $id < $count; $id++) {
            $this->bytes .= sprintf("%010d 00000 n \n", $this->offsets[$id]);
        }
        $this->bytes .= "trailer\n<< /Size $count /Root 1 0 R /Info 3 0 R >>\nstartxref\n$xref\n%%EOF\n";
        $this->check();

        return $this->bytes;
    }

    private function check(): void
    {
        if (hrtime(true) > $this->deadline) {
            throw new RenderException('PHP rendering timed out.');
        }
        if (strlen($this->bytes) > RenderLimits::MAX_PDF_BYTES) {
            throw new RenderException('BloodPDF returned empty or oversized output.');
        }
    }

    public static function escape(string $text): string
    {
        return strtr($text, ['\\' => '\\\\', '(' => '\(', ')' => '\)']);
    }

    private function object(int $id, string $body): void
    {
        $this->offsets[$id] = strlen($this->bytes);
        $this->bytes .= "$id 0 obj\n$body\nendobj\n";
    }

    private function fonts(int $id): void
    {
        foreach (['Helvetica', 'Helvetica-Bold'] as $i => $name) {
            $this->object($id + $i, "<< /Type /Font /Subtype /Type1 /BaseFont /$name /Encoding /WinAnsiEncoding >>");
        }
        $this->object(4, "<< /F0 $id 0 R /F1 ".($id + 1).' 0 R >>');
        $this->object(5, '<< >>');
        $this->object(6, '<< /Font 4 0 R >>');
    }
}
