<?php

namespace Webkul\Quote\Services;

use Mpdf\Mpdf;
use Mpdf\QrCode\Output\Png;
use Mpdf\QrCode\QrCode;
use Webkul\Quote\Models\UrgentTaxInvoice;

class UrgentInvoicePdf
{
    public function render(UrgentTaxInvoice $invoice, bool $sample = false): string
    {
        if ($invoice->snapshot_version !== 1) {
            throw new \DomainException('Unsupported invoice snapshot version.');
        }
        $temp = storage_path('app/private/urgent-invoice-render');
        if (! is_dir($temp) && ! mkdir($temp, 0700, true) && ! is_dir($temp)) {
            throw new \RuntimeException('Cannot create private invoice render directory.');
        }
        $pdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4', 'tempDir' => $temp,
            'default_font'      => 'dejavusans', 'margin_left' => 12, 'margin_right' => 12,
            'margin_top'        => 12, 'margin_bottom' => 18, 'autoScriptToLang' => true, 'autoLangToFont' => true]);
        $qr = (new Png)->output(new QrCode($invoice->qr_payload), 600, [255, 255, 255], [0, 0, 0]);
        $art = dirname(__DIR__, 3).'/Admin/src/Resources/assets/invoice';
        $pdf->imageVars['tiaraLogo'] = file_get_contents($art.'/tiara-catering.png');
        $pdf->imageVars['invoiceQr'] = $qr;
        $pdf->SetTitle($invoice->invoice_number.' | Tax Invoice');
        $pdf->SetAuthor($invoice->seller_snapshot['legal_name_en']);
        if ($sample) {
            $pdf->SetWatermarkText('SAMPLE - NOT ISSUED', 0.12);
            $pdf->showWatermarkText = true;
        } else {
            $pdf->SetWatermarkImage(public_path('images/tiara-logo.png'), 0.035, [115, 66], 'P');
            $pdf->showWatermarkImage = true;
        }
        $pdf->WriteHTML(view('admin::quotes.urgent-invoice-pdf', compact('invoice', 'art', 'sample'))->render());

        return $pdf->Output('', 'S');
    }
}
