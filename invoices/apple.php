<?php
date_default_timezone_set('America/Los_Angeles');
include('../invoicr.php');
$invoice = new invoicr("A4","$","en");
$invoice->setNumberFormat('.',',');
$invoice->setLogo("images/apple.png",100,88);
$invoice->setColor("#222222");
$invoice->setType("Invoice");
$invoice->setReference("20140904001");
$invoice->setDate(date('m.d.Y',time()));
$invoice->setDue(date('m.d.Y',strtotime('+3 months')));
$invoice->setFrom(array("Apple Inc","1 Infinite Loop","Cupertino, CA 95014","United States of America","IE9700053D"));
$invoice->setTo(array("EpicBrands Studios","1516 Holt Street","West Palm Beach","FL 33401 - USA","VAT 148 366 032"));
$invoice->addItem("Apple iPhone 5s","Verizon 2 year contract<br>Gold - 32GB",1,"21%",299,'5%',284.05);
$invoice->addItem("Apple iPad mini","Space Gray - 16GB",1,"21%",299,0,299);
$invoice->addTotal("Total",583.05);
$invoice->addTotal("VAT 21%",122.44);
$invoice->addTotal("Total due",705.5,true);
$invoice->addTitle("Payment information");
$invoice->addParagraph("Make all cheques payable to Apple Inc.<br>If you have any questions concerning this invoice, contact our sales department at sales@apple.com.<br><br>Thank you for your business.");
$invoice->setFooternote("http://www.apple.com");
$invoice->render('Apple.pdf','I');
?>