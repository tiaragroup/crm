<?php

require 'vendor/autoload.php';
$p = new Mpdf\Mpdf(['tempDir'=>__DIR__.'/mpdf', 'fontDir'=>['C:/Windows/Fonts'], 'fontdata'=>['segoe'=>['R'=>'segoeui.ttf', 'B'=>'segoeuib.ttf', 'useOTL'=>255]], 'default_font'=>'segoe', 'margin_top'=>0, 'margin_bottom'=>0]);
$p->SetTitle('TC-RYD-001 | Test layout');
$p->AddPage();
function box($x, $y, $w, $h, $html)
{
    global $p;
    $p->WriteFixedPosHTML($html, $x, $y, $w, $h, 'visible');
}
function label($x, $y, $w, $value, $size = 11, $color = '#20383A', $bold = false, $align = 'left', $rtl = false)
{
    box($x, $y, $w, 16, '<div style="font-family:segoe;line-height:1.28;font-size:'.$size.'pt;color:'.$color.';font-weight:'.($bold ? 'bold' : 'normal').';text-align:'.$align.';direction:'.($rtl ? 'rtl' : 'ltr').'">'.$value.'</div>');
}
function rule($y, $x = 15, $w = 180)
{
    global $p;
    $p->SetDrawColor(208, 221, 219);
    $p->SetLineWidth(.23);
    $p->Line($x, $y, $x + $w, $y);
}
function fill($x, $y, $w, $h, $r, $g, $b)
{
    global $p;
    $p->SetFillColor($r, $g, $b);
    $p->Rect($x, $y, $w, $h, 'F');
}
$p->Image('C:/Users/louai/Downloads/LOGOS 1/LOGOS/Tiara-Catering/tiara-catering.png', 15, 13, 32);
label(85, 11, 110, 'فاتورة ضريبية', 23, '#234F51', true, 'right', true);
label(85, 23, 110, 'Tax Invoice', 19, '#234F51', true, 'right');
rule(42);
fill(15, 44, 180, 22, 243, 247, 246);
label(19, 47, 93, 'Issue date  /  تاريخ الإصدار', 9, '#456360', true);
label(19, 54, 88, '30 Nov 2026', 11);
label(118, 47, 70, 'Invoice number  /  رقم الفاتورة', 9, '#456360', true);
label(118, 54, 70, 'TC-RYD-001', 11);
label(15, 69, 85, 'Tiara Catering Company', 13, '#20383A', true);
label(15, 77, 85, 'شركة تيارا لخدمات الإعاشة', 12);
label(109, 69, 86, 'شركة مورد العربية للتجارة', 14, '#20383A', true, 'right', true);
label(15, 88, 84, '2744 Abdullah Al Ahwani Street, Al Qirawan District, Riyadh 13531, Additional No. 6432, Saudi Arabia', 10);
label(109, 88, 86, 'الدمام، حي السوق، المملكة العربية السعودية، 32242', 11, '#20383A', false, 'right', true);
label(15, 103, 87, 'VAT   312232881400003', 10, '#20383A', true);
label(15, 110, 87, 'CR     1009032248', 10, '#20383A', true);
label(109, 103, 86, 'VAT   310469733200003', 10, '#20383A', true, 'right');
label(109, 110, 86, 'CR     2050117976', 10, '#20383A', true, 'right');
fill(15, 125, 180, 17, 39, 85, 87);
$cols = [[19, 60, 'Description', 'الوصف', 'left'], [80, 15, 'Qty', 'الكمية', 'right'], [98, 30, 'Unit price', 'سعر الوحدة', 'right'], [130, 23, 'VAT %', 'الضريبة', 'right'], [155, 36, 'Taxable amount', 'المبلغ الخاضع للضريبة', 'right']];
foreach ($cols as [$x,$w,$en,$ar,$a]) {
    label($x, 127, $w, $en, 10, '#FFFFFF', true, $a);
    label($x, 133, $w, $ar, 9, '#FFFFFF', false, $a, true);
}
label(19, 149, 60, 'Chocolate Tray', 12, '#20383A', true);
label(19, 157, 60, 'صينية شوكولاتة', 11);
foreach ([[80, 15, '2'], [98, 30, '300.00'], [130, 23, '15%'], [155, 36, '600.00']] as [$x,$w,$v]) {
    label($x, 150, $w, $v, 12, '#20383A', false, 'right');
}
rule(169);
$im = imagecreatefrompng(__DIR__.'/source-tiara.png');
$crop = imagecrop($im, ['x'=>68, 'y'=>666, 'width'=>231, 'height'=>231]);
ob_start();
imagepng($crop);
$p->imageVars['qr'] = ob_get_clean();
$p->Image('var:qr', 15, 177, 43, 43);
label(110, 175, 64, 'Total taxable amount excluding VAT', 10);
label(110, 181, 64, 'إجمالي المبلغ الخاضع للضريبة قبل احتسابها', 10);
label(169, 178, 23, '600.00', 11, '#20383A', false, 'right');
rule(189, 112, 83);
label(112, 193, 59, 'VAT (15%) / الضريبة', 10);
label(169, 193, 23, '90.00', 11, '#20383A', false, 'right');
fill(109, 205, 86, 18, 39, 85, 87);
label(113, 210, 37, 'Total / الإجمالي', 11, '#FFFFFF', true);
label(149, 209, 42, '690.00', 15, '#FFFFFF', true, 'right');

$symbol = file_get_contents(__DIR__.'/riyal.svg');
$asset = __DIR__.'/riyal-light.svg';
file_put_contents($asset,str_replace('class="cls-1"','fill="#ffffff"',$symbol));
$p->Image($asset,168,211,3.6,4);
fill(15,233,180,36,243,247,246);
label(21,237,120,'البيانات البنكية / Bank details',11,'#234F51',true);
foreach ([
    [245, 'Bank name / اسم البنك', 'Al Rajhi Bank · Tiara Catering'],
    [253, 'رقم الآيبان / IBAN', 'SA83 8000 0355 6080 1323 5354'],
    [261, 'Account Number / رقم الحساب', '000000608010167519'],
] as [$y, $field, $value]) {
    label(21,$y,70,$field,10,'#234F51',true);
    label(90,$y,4,':',10);
    label(95,$y,96,$value,11);
}
rule(272);
label(15,274,135,'Test copy  /  نسخة تجريبية',10,'#456360');
label(157,274,38,'1 / 1',10,'#456360',false,'right');
$p->Output(getcwd().'/output/pdf/TC-RYD-001-design-test.pdf','F');
