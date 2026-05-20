<?php

$header = __('Algemene informatie', $this->textdomain);
$table = [];

foreach ($this->client_data_sanitized as $row){
	$table .= "<tr><td valign=\"top\" nowrap>{$row['title']}</td><td valign=\"top\">{$row['value']}</td></tr>";
}

$pdfTpl = <<<HEREHTML
<!doctype html>
<html lang="{$this->db_submission_data['lang']}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PDF Aanvrager</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
<style>
    tr{
	    display: table-row;
    }
    td{
        font-family: 'Open Sans', sans-serif;
        font-size: 14px;
        color: #000;
        line-height: 24px;
        font-weight: 300;
    }
</style>	
</head>
<body style="margin: 0;">
    <div class="mail-wrapper" style="max-width: 595px; width: 100%; margin: 0 auto;">
        <div class="mail-header-small" style="height: 23px; background-color: #062D66;"></div>
        <div class="mail-content" style="padding: 50px;">
            <div class="mail-logo" style="height: 47px; width: 191px; border: 0.6px solid #CDCDCD; border-radius: 2.4px; background-color: #FFFFFF; position: relative; margin-bottom: 60px;">
                <img src="{$this->bankshooper_logo}" alt="Bankshopper.logo" style="width: 170px; padding-top: 10px; padding-left: 10px; ">
            </div>
            <h1 style="font-family: 'Open Sans', sans-serif; font-weight: 400; sans-serif; font-size: 16px; color: #4D4D4D; line-height: 24px;">{$header}</h1>
            <div class="mail-data" style="width: 100%;  height: 605px;">
            
            <table border="0" width="100%" cellpadding="0" cellspacing="0">
	            {$table}
			</table>
            </div>
        </div>
        <div class="mail-footer-small" style="height: 23px; background-color: #062D66;"></div>
    </div>
</body>
</html>
HEREHTML;
