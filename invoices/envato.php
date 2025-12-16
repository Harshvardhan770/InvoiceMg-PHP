<?php

date_default_timezone_set('America/Los_Angeles');

include('../invoicr.php');

$invoice = new invoicr("A4","$","en");

$invoice->setNumberFormat('.',',');

$invoice->setLogo("images/envato.png");

$invoice->setColor("#82b541");

$invoice->setType("Invoice");

$invoice->setReference("20140904001");

$invoice->setDate(date('m.d.Y',time()));

$invoice->setDue(date('m.d.Y',strtotime('+3 months')));

$invoice->setFrom(array("Envato Inc","4146 Golden Hickory Woods","Glass Hill, Sydney","Australia","VAT 377 855 846"));

$invoice->setTo(array("EpicBrands Studios","1516 Holt Street","West Palm Beach","FL 33401 - USA","VAT 148 366 032"));

$invoice->addItem("Wordpress theme",false,2,"21%",9.99,false,19.98);
$invoice->addItem("Php invoice class","Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br>Duis sodales, lorem quis aliquam sollicitudin, metus risus dignissim lorem.",1,"21%",4.95,false,4.95);

$invoice->addTotal("Total",24.93);
$invoice->addTotal("VAT 21%",5.23);
$invoice->addTotal("Total due",30.16,true);

$invoice->addBadge("paid");

$invoice->addTitle("Payment information");

$invoice->addParagraph("Make all cheques payable to Envato Inc.<br>If you have any questions concerning this invoice, contact our sales department at sales@envato.com.<br><br>Thank you for your business.");

$invoice->setFooternote("http://www.envato.com");

$invoice->render('Envato.pdf','I');
?>