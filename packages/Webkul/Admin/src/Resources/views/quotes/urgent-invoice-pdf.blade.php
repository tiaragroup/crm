<!DOCTYPE html>
<html><head><meta charset="UTF-8"><style>
@page {background-image:url('{{ $art }}/border.svg'); background-position:center; background-repeat:no-repeat; margin-footer:9mm; footer:html_invoiceFooter;}
body {font-family:dejavusans;color:#203d42;font-size:9pt;}
table {width:100%;border-collapse:collapse;} td, th {vertical-align:middle;}
.header td {padding:1.6mm;} .meta td {padding:1.6mm 2mm;border:0.2mm solid #dfc49c;background:#fcf9f5;font-size:9pt;}
.caption {font-size:6.7pt;color:#986127;} .title {font-size:21pt;color:#203d42;} .english {font-family:dejavuserif;font-size:12pt;letter-spacing:1pt;color:#976123;}
.parties td {border:0.15mm solid #dbcdb7;padding:1.25mm;font-size:8pt;text-align:center;}
.parties .key {color:#5b7376;background:#faf8f3;font-size:7pt;text-align:left;}
.parties .ar {text-align:right;} .parties .gold {background:#b27d3b;color:#fff;font-weight:bold;font-size:9pt;text-align:left;padding:1.8mm;}
.parties .gap {width:3mm;background:white;border:0;}
.items th {background:#203d42;color:white;font-weight:normal;font-size:8pt;padding:2.1mm 2mm;border-bottom:0.3mm solid #d6a15d;}
.items td {border-bottom:0.2mm solid #e1d7c5;padding:2.6mm 2mm;}
.num {text-align:right;white-space:nowrap;} .summary td {padding:2mm;border-bottom:0.2mm solid #e1d7c5;}
.final td {background:#203d42;color:white;border:0.3mm solid #c79757;font-weight:bold;}
.bank {background:#fcf9f5;border:0.2mm solid #e1d7c5;border-left:0.8mm solid #d6a15d;}
.bank td {font-size:8pt;padding:1.1mm 3mm;} .bank .heading {font-weight:bold;color:#805728;padding-top:2mm;}
</style></head><body>
<htmlpagefooter name="invoiceFooter">
<table style="border-top:0.2mm solid #d6ab75;font-size:7pt;color:#627174"><tr>
<td width="33%">{{ $sample ? 'Test copy / نسخة تجريبية' : '' }}</td>
<td align="center" style="color:#926339">Tiara Catering</td><td width="33%" align="right">{PAGENO} / {nbpg}</td>
</tr></table>
</htmlpagefooter>
@php
    $s = $invoice->seller_snapshot;
    $b = $invoice->buyer_snapshot;
    $t = $invoice->totals_snapshot;
    $issued = \Carbon\CarbonImmutable::parse($invoice->getAttributes()['issued_at'], 'UTC')->setTimezone('Asia/Riyadh');
    $simple = $invoice->invoice_type === 'simplified';
    $money = fn ($cents) => intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    $cents = fn ($value) => (int) explode('.', $value)[0] * 100 + (int) str_pad(substr(explode('.', $value)[1] ?? '', 0, 2), 2, '0');
    $rate = rtrim(rtrim($t['vat_rate'] ?? '15.00', '0'), '.');
    $parties = [
        ['Name','الاسم',[$s['legal_name_en'], $s['legal_name_ar']],[$b['buyer_name'], $b['buyer_name_ar']]],
        ['Address','العنوان',[trim(($s['building'] ?? '').' '.($s['street'] ?? '')) ?: ($s['address_en'] ?? ''), $s['address_ar'] ?? ''],[$b['buyer_address'] ?? '', $b['buyer_address_ar'] ?? '']],
        ['District','الحي',[$s['district'] ?? ''],[$b['buyer_district'] ?? '']],
        ['City','المدينة',[$s['city'] ?? ''],[$b['buyer_city'] ?? '']],
        ['Country','الدولة',[($s['country_code'] ?? '') === 'SA' ? 'Saudi Arabia / السعودية' : ($s['country_code'] ?? '')],[$b['buyer_country'] ?? '']],
        ['Postal code','الرمز البريدي',[$s['postal_code'] ?? ''],[$b['buyer_postal_code'] ?? '']],
        ['Additional no.','الرقم الإضافي',[$s['additional_number'] ?? ''],[$b['buyer_additional_number'] ?? '']],
        ['VAT number','الرقم الضريبي',[$s['vat_number']],[$b['buyer_vat_number'] ?? '']],
        ['Other ID','معرّف آخر',['CR '.$s['cr_number']],[filled($b['buyer_cr_number'] ?? '') ? 'CR '.$b['buyer_cr_number'] : '']],
    ];
    $bank = $s['bank'] ?? [];
@endphp
<table class="header"><tr>
<td width="28%"><img src="var:tiaraLogo" width="43mm"></td>
<td width="43%" style="text-align:center"><b class="title">{{ $simple ? 'فاتورة ضريبية مبسطة' : 'فاتورة ضريبية' }}</b><br><span class="english">{{ $simple ? 'SIMPLIFIED TAX INVOICE' : 'TAX INVOICE' }}</span><br><span style="color:#d6a15d">─ ◆ ─</span></td>
<td><table class="meta">
<tr><td><span class="caption">INVOICE NO. / رقم الفاتورة</span><br><b>{{ $invoice->invoice_number }}</b></td></tr>
<tr><td><span class="caption">ISSUE DATE / تاريخ الإصدار</span><br><b>{{ $issued->format('d M Y') }}</b></td></tr>
<tr><td><span class="caption">PROPOSAL REF. / مرجع العرض</span><br><b>{{ $invoice->source_quote_reference ?: $invoice->source_quote_id }}@if($invoice->source_quote_revision !== null) / {{ $invoice->source_quote_revision }}@endif</b></td></tr>
</table></td></tr></table>
<hr style="color:#d3a363;margin:4mm 0">
<table class="parties">
<tr><td class="gold" colspan="3">SELLER / المورد</td><td class="gap"></td><td class="gold" colspan="3">BUYER / العميل</td></tr>
@foreach($parties as [$en, $ar, $sellerValues, $buyerValues])
<tr>
@foreach([$sellerValues, $buyerValues] as $values)
@if(!$loop->first)<td class="gap"></td>@endif
<td class="key" width="10%">{{ $en }}</td>
<td width="27%">@forelse(array_unique(array_filter($values, 'strlen')) as $value)@if(!$loop->first)<br>@endif{{ $value }}@empty — @endforelse</td>
<td width="11%" class="key ar">{{ $ar }}</td>
@endforeach
</tr>
@endforeach
</table>
<table class="items" style="margin-top:6mm"><thead><tr>
<th style="text-align:left" width="40%">Description<br>الوصف</th><th>Qty<br>الكمية</th><th class="num">Unit price<br>سعر الوحدة</th><th class="num">VAT %<br>الضريبة</th><th class="num">Taxable amount<br>المبلغ الخاضع للضريبة</th>
</tr></thead><tbody>
@foreach($invoice->items_snapshot as $item)
<tr><td><b>{{ $item['name'] }}</b><br>{{ $item['name_ar'] }}</td><td align="center">{{ $item['quantity'] }}</td><td class="num">{{ $money($cents($item['unit_price'])) }}</td><td class="num">{{ $rate }}%</td><td class="num">{{ $money($cents($item['line_total']) - $cents($item['discount_amount'] ?: '0')) }}</td></tr>
@endforeach
</tbody></table>
<table style="margin-top:4mm"><tr><td width="51%"><img src="var:invoiceQr" width="43mm"></td><td>
<table class="summary"><tr><td>Total taxable amount excluding VAT<br>إجمالي المبلغ الخاضع للضريبة قبل احتسابها</td><td class="num">{{ $t['taxable_amount'] }}</td></tr>
<tr><td>VAT ({{ $rate }}%) / الضريبة</td><td class="num">{{ $t['vat_amount'] }}</td></tr>
<tr class="final"><td>TOTAL / الإجمالي</td><td class="num" style="color:#edb566;font-size:14pt"><img src="{{ $art }}/riyal.svg" width="3.5mm"> {{ $t['grand_total'] }}</td></tr></table>
</td></tr></table>
@if(filled($bank['iban'] ?? null))
<table class="bank" style="margin-top:5mm"><tr><td class="heading" colspan="2">◆ BANK DETAILS / البيانات البنكية</td></tr>
<tr><td width="33%">Bank name / اسم البنك</td><td>{{ implode(' · ', array_filter([$bank['name'] ?? '', $bank['beneficiary'] ?? ''])) }}</td></tr>
<tr><td>IBAN / رقم الآيبان</td><td>{{ implode(' ', str_split(preg_replace('/\s+/', '', $bank['iban']), 4)) }}</td></tr>
@if(filled($bank['account_number'] ?? null))<tr><td>Account number / رقم الحساب</td><td>{{ $bank['account_number'] }}</td></tr>@endif
</table>
@endif
</body></html>
