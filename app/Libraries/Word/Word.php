<?php

namespace App\Libraries\Word;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Writer\Word2007;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use App\Libraries\Word\CustomMPDFWriter;

class Word
{
    protected PhpWord $document;

    /**
     * @throws Exception
     */
    public function __construct()
    {
        $this->document = new PhpWord();
        Settings::setOutputEscapingEnabled(true);
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function save(string $filename): void
    {
        $writer = new Word2007($this->document);
        $writer->save($filename . '.docx');
    }

    /**
     * Save document as PDF
     *
     * @param string $filename
     * @return string Path to the generated PDF file
     * @throws \Exception
     */
    public function saveAsPdf(string $filename): string
    {
        // Set PDF renderer to MPDF (using misterspelik/mpdf)
        Settings::setPdfRendererName(Settings::PDF_RENDERER_MPDF);
        Settings::setPdfRendererPath(base_path('vendor/misterspelik/mpdf'));

        // Use custom MPDF writer that properly handles page numbers
        $writer = new CustomMPDFWriter($this->document);

        // Save PDF file
        $pdfPath = $filename . '.pdf';
        $writer->save($pdfPath);

        return $pdfPath;
    }
}
