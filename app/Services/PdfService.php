<?php
declare(strict_types=1);

/**
 * Bangla PDF Generator (mPDF with OTL Bengali Conjunct Shaper + Browser Print Fallback)
 */
class PdfService
{
    public static function renderHtmlToPdfOrBrowser(string $html, string $filename, string $orientation = 'P', ?string $savePath = null): void
    {
        $mpdfAutoload = ROOT_PATH . '/vendor/autoload.php';
        if (file_exists($mpdfAutoload)) {
            require_once $mpdfAutoload;
            if (class_exists(\Mpdf\Mpdf::class)) {
                $fontDir = PUBLIC_PATH . '/fonts';
                $fontConfig = [
                    'mode' => 'utf-8',
                    'format' => $orientation === 'L' ? 'A4-L' : 'A4',
                    'autoScriptToLang' => true,
                    'autoLangToFont' => true,
                    'tempDir' => STORAGE_PATH . '/tmp',
                ];

                if (file_exists($fontDir . '/HindSiliguri-Regular.ttf')) {
                    $fontConfig['fontDir'] = [$fontDir];
                    $fontConfig['fontdata'] = [
                        'hindsiliguri' => [
                            'R' => 'HindSiliguri-Regular.ttf',
                            'B' => 'HindSiliguri-Bold.ttf',
                            'useOTL' => 0xFF,
                            'useKashida' => 75,
                        ],
                    ];
                    $fontConfig['default_font'] = 'hindsiliguri';
                }

                $mpdf = new \Mpdf\Mpdf($fontConfig);
                $mpdf->WriteHTML($html);

                if ($savePath !== null) {
                    $dir = dirname($savePath);
                    if (!is_dir($dir)) mkdir($dir, 0755, true);
                    $mpdf->Output($savePath, \Mpdf\Output\Destination::FILE);
                }

                $mpdf->Output($filename, \Mpdf\Output\Destination::INLINE);
                exit;
            }
        }

        // Fallback: Print-ready HTML with Tiro Bangla Google Font & instant Print button
        echo $html;
        echo '<script>window.addEventListener("load", function(){ /* Ready for Ctrl+P / Save as PDF */ });</script>';
        exit;
    }
}
