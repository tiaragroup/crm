<?php

require getcwd().'/vendor/autoload.php';

$source = 'C:/Users/louai/Downloads/TC-RYD-001-Tax-Invoice-Luxury.pdf';
$pdf = new Mpdf\Mpdf([
    'tempDir'      => __DIR__.'/mpdf',
    'fontDir'      => ['C:/Windows/Fonts'],
    'fontdata'     => ['segoe' => ['R' => 'segoeui.ttf', 'B' => 'segoeuib.ttf', 'useOTL' => 255]],
    'default_font' => 'segoe',
]);
$pdf->SetTitle('TC-RYD-001 | Tax Invoice');
$pdf->setSourceFile($source);
$template = $pdf->importPage(1);
$pdf->AddPage();
$pdf->useTemplate($template, 0, 0, null, null, true);

// Continue the original invoice metadata panel below its date row.
$pdf->SetFillColor(252, 249, 245);
$pdf->SetDrawColor(236, 200, 158);
$pdf->SetLineWidth(0.13);
$pdf->Rect(149.9, 42.16, 47.75, 8.55, 'DF');
function refText($pdf, $x, $y, $w, $html)
{
    $pdf->WriteFixedPosHTML($html, $x, $y, $w, 5, 'visible');
}
refText($pdf, 153, 42.55, 30, '<span style="font-size:6pt;color:#A76422;letter-spacing:0.5pt">PROPOSAL REF.</span>');
refText($pdf, 179, 42.55, 15.5, '<div dir="rtl" style="text-align:right;font-size:6.5pt;color:#A76422">مرجع العرض</div>');
refText($pdf,153,46,42,'<b style="font-size:9pt;color:#203B3E">TC-2612-0005 / 1</b>');
$pdf->Output(__DIR__.'/luxury-checked.pdf','F');
