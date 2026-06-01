<?php

ini_set('error_reporting', E_ALL);

define('DATABASE_HOST', '127.0.0.1:3307');
define('DATABASE_NAME', 'invoicemgsys');
define('DATABASE_USER', 'root');
define('DATABASE_PASS', '');


define('COMPANY_LOGO', 'images/logo.png');
define('COMPANY_LOGO_WIDTH', '300');
define('COMPANY_LOGO_HEIGHT', '90');
define('COMPANY_NAME','Invoice Mg System');
define('COMPANY_ADDRESS_1','123 Something Street');
define('COMPANY_ADDRESS_2','Collierville, 3590 Lords Way');
define('COMPANY_ADDRESS_3','Paekinta');
define('COMPANY_COUNTY','US');
define('COMPANY_POSTCODE','10100');

define('COMPANY_NUMBER','Company No: 699400000'); 
define('COMPANY_VAT', 'Company VAT: 690000007'); 




define('INVOICE_PREFIX', 'MD'); 
define('INVOICE_INITIAL_VALUE', '1'); 
define('INVOICE_THEME', '#222222'); 
define('TIMEZONE', 'America/Los_Angeles'); 
define('DATE_FORMAT', 'DD/MM/YYYY'); 
define('CURRENCY', '$'); 
define('ENABLE_VAT', true); 
define('VAT_INCLUDED', false);
define('VAT_RATE', '10'); 

define('PAYMENT_DETAILS', 'Invoice Mg System.<br>Sort Code: 00-00-00<br>Account Number: 12345678'); 
define('FOOTER_NOTE', 'Invoice Management System');

$mysqli = new mysqli(DATABASE_HOST, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);

?>