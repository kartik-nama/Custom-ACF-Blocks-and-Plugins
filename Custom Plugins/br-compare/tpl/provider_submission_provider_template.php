<?php
$bs_logo = get_site_url() . "/wp-content/plugins/br-compare/assets/bankshopper_logo_dark.png";
$text_title = __('Bevestiging Aanbieder', $this->textdomain );
$title_big = __('Beste', $this->textdomain ) . ' ' . $provider['provider_name'];
$title_small = __('Wij hebben een potentiele klant voor jullie', $this->textdomain );
$info_title = __('Algemene Informatie', $this->textdomain );
$copy = __('Copyright ', $this->textdomain ) . date('Y') . __(' Bankshopper.be. Alle rechten voorbehouden', $this->textdomain );

$table_rows = '';

foreach ($this->client_data_sanitized as $row){
	$table_rows .= "<tr class=\"content_row\"><td class=\"content_cell_small\">{$row['title']}</td><td class=\"content_cell_big\">{$row['value']}</td></tr>" .PHP_EOL;
}

$message = <<<HEREHTML
<!doctype html>
<html lang="{$this->db_submission_data['lang']}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
        <style>
	        *{
	            -webkit-box-sizing: border-box;
	            -moz-box-sizing: border-box;
	            box-sizing: border-box;
	        }
	
	        body{
	            margin: 0;
	        }
	
	        table{
	            width: 754px;
	            margin-right: auto;
	            margin-left: auto;
	        }
	
	        .logo_header td{
	            height: 80px;
	            background-color: #062D66;
	            text-align: center;
	        }
	
	        .title_big{
	            color: #003481;
	            font-family: "Open Sans", sans-serif;
	            font-size: 16px;
	            line-height: 41px;
	            text-align: center;
	            height: 119px;
	            font-weight: 700;
	        }
	
	        .title_small{
	            color: #000000;
	            font-family: 'Open Sans', sans-serif;
	            font-size: 16px;
	            line-height: 24px;
	            text-align: center;
	            font-weight: 300;
	            height: 85px;
	            vertical-align: text-bottom;
	        }
	
	        .general-info{
	            font-family: 'Open Sans', sans-serif;
	            font-size: 16px;
	            color: #4D4D4D;
	            line-height: 24px;
	            font-weight: 700;
	        }
	
	        .table_small{
	            width: 500px;
	            margin-right: auto;
	            margin-left: auto;
	        }
	
	        .content_row{
	            height: 34px;
	        }
	
	        .content_cell_small{
	            font-family: 'Open Sans', sans-serif;
	            width: 200px;
	            font-size: 14px;
	            color: #000;
	            line-height: 24px;
	            margin: 0 0 10px 0;
	            font-weight: 300;
	        }
	
	        .content_cell_big{
	            font-family: 'Open Sans', sans-serif;
	            width: 300px;
	            font-size: 14px;
	            color: #000;
	            line-height: 24px;
	            margin: 0 0 10px 0;
	            font-weight: 300;
	        }
	
	        .copy{
	            color: #2F2F2F;
	            font-family: 'Open Sans', sans-serif;
	            font-weight: 400;
	            font-size: 14px;
	            font-style: italic;
	            line-height: 17px;
	            text-align: center;
	            height: 100px;
	            vertical-align: bottom;
	        }
	    </style>
        <title>{$text_title}</title>
    </head>    
    <body>
        <table class="logo_header">
            <tr>
                <td>
                    <img src="{$bs_logo}" alt="Bankshopper.logo">
                </td>
            </tr>
        </table>
        <table class="title">
            <tr>
                <td class="title_big">
                    {$title_big},
                </td>
            </tr>
            <tr>
                <td class="title_small">
                    {$title_small}.
                </td>
            </tr>
        </table>
        <table class="table_small">
            <tr class="content_row">
                <td colspan="2" class="general-info">{$info_title}</td>
            </tr>
          	{$table_rows}
        </table>
        <table>
            <tr>
                <td class="copy">{$copy}</td>
            </tr>
        </table>
    </body>
</html>
HEREHTML;
