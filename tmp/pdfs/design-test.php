<?php
require 'vendor/autoload.php';
$p=new Mpdf\Mpdf(['tempDir'=>__DIR__.'/mpdf','fontDir'=>['C:/Windows/Fonts'],'fontdata'=>['segoe'=>['R'=>'segoeui.ttf','B'=>'segoeuib.ttf','useOTL'=>255]],'default_font'=>'segoe','margin_top'=>0,'margin_bottom'=>0]);
$p->SetTitle('TI-0000000003 | Test layout');$p->AddPage();
function box($x,$y,$w,$h,$html){global $p;$p->WriteFixedPosHTML($html,$x,$y,$w,$h,'visible');}
function label($x,$y,$w,$value,$size=11,$color='#20383A',$bold=false,$align='left',$rtl=false){box($x,$y,$w,16,'<div style="font-family:segoe;line-height:1.28;font-size:'.$size.'pt;color:'.$color.';font-weight:'.($bold?'bold':'normal').';text-align:'.$align.';direction:'.($rtl?'rtl':'ltr').'">'.$value.'</div>');}
function rule($y,$x=15,$w=180){global $p;$p->SetDrawColor(208,221,219);$p->SetLineWidth(.23);$p->Line($x,$y,$x+$w,$y);}
function fill($x,$y,$w,$h,$r,$g,$b){global $p;$p->SetFillColor($r,$g,$b);$p->Rect($x,$y,$w,$h,'F');}
$p->Image('C:/Users/louai/Downloads/LOGOS 1/LOGOS/Tiara-Catering/tiara-catering.png',15,13,32);
label(85,11,110,'فاتورة ضريبية',23,'#234F51',true,'right',true);
label(85,23,110,'Tax Invoice',19,'#234F51',true,'right');
rule(46);fill(15,48,180,22,243,247,246);
label(19,51,93,'Issue date  /  تاريخ الإصدار',9,'#456360',true);
label(19,58,88,'30 Nov 2026',11);
label(118,51,70,'Invoice number  /  رقم الفاتورة',9,'#456360',true);
label(118,58,70,'TI-0000000003',11);
label(15,74,85,'Tiara Catering Company',13,'#20383A',true);
label(15,82,85,'شركة تيارا لخدمات الإعاشة',12);
label(109,74,86,'شركة مورد العربية للتجارة',14,'#20383A',true,'right',true);
label(15,93,84,'2744 Abdullah Al Ahwani Street, Al Qirawan District, Riyadh 13531, Additional No. 6432, Saudi Arabia',10);
label(109,93,86,'الدمام، حي السوق، المملكة العربية السعودية، 32242',11,'#20383A',false,'right',true);
label(15,114,87,'VAT   312232881400003',10,'#20383A',true);
label(15,121,87,'CR     1009032248',10);
label(109,114,86,'VAT   310469733200003',10,'#20383A',true,'right');
rule(133);
label(15,139,125,'Invoice items   /   بنود الفاتورة',14,'#234F51',true);
label(145,141,50,'ريال سعودي',10,'#456360',false,'right');
fill(15,152,180,17,39,85,87);
$cols=[[19,65,'Description','الوصف','left'],[85,15,'Qty','الكمية','right'],[102,30,'Unit price','سعر الوحدة','right'],[133,24,'VAT rate','نسبة الضريبة','right'],[160,31,'Subtotal','المجموع الفرعي','right']];
foreach($cols as [$x,$w,$en,$ar,$a]) {label($x,154,$w,$en,10,'#FFFFFF',true,$a);label($x,160,$w,$ar,9,'#FFFFFF',false,$a,true);}
label(19,174,65,'Chocolate Tray',12,'#20383A',true);
label(19,182,65,'صينية شوكولاتة',11);
foreach([[85,15,'2'],[102,30,'300.00'],[133,24,'15%'],[160,31,'600.00']] as [$x,$w,$v]){label($x,175,$w,$v,12,'#20383A',false,'right');}
rule(192);
$im=imagecreatefrompng(__DIR__.'/source-tiara.png');$crop=imagecrop($im,['x'=>68,'y'=>666,'width'=>231,'height'=>231]);ob_start();imagepng($crop);$p->imageVars['qr']=ob_get_clean();$p->Image('var:qr',15,200,34,34);
label(53,203,55,'Payment pending',12,'#234F51',true);
label(53,211,55,'بانتظار الدفع',11);
label(53,221,55,'Bank transfer',10);
label(53,228,55,'تحويل بنكي',10);
label(112,202,59,'Subtotal / المجموع الفرعي',10);label(169,202,23,'600.00',11,'#20383A',false,'right');
rule(211,112,83);
label(112,215,59,'VAT (15%) / الضريبة',10);label(169,215,23,'90.00',11,'#20383A',false,'right');
fill(109,227,86,18,39,85,87);
label(113,232,37,'Total / الإجمالي',11,'#FFFFFF',true);label(149,231,42,'690.00',15,'#FFFFFF',true,'right');

$symbol=file_get_contents(__DIR__.'/riyal.svg');
foreach (['dark'=>'#456360','light'=>'#ffffff'] as $tone=>$ink) {
    $asset=__DIR__.'/riyal-'.$tone.'.svg';
    file_put_contents($asset,str_replace('class="cls-1"','fill="'.$ink.'"',$symbol));
    $p->Image($asset,$tone==='dark'?170:168,$tone==='dark'?142:233,3.6,4);
}
fill(15,249,180,23,243,247,246);
label(19,251,60,'Bank details / البيانات البنكية',10,'#234F51',true);
label(19,259,75,'Al Rajhi Bank   ·   Tiara Catering',11);
label(103,251,86,'IBAN / رقم الآيبان',10,'#234F51',true);
label(103,259,88,'SA83 8000 0355 6080 1323 5354',12,'#20383A',true);
rule(274);
label(15,278,135,'Test copy  /  نسخة تجريبية',10,'#456360');
label(157,278,38,'1 / 1',10,'#456360',false,'right');
$p->Output(getcwd().'/output/pdf/TI-0000000003-design-test.pdf','F');
