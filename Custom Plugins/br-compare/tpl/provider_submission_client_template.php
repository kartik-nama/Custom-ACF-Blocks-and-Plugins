<?php

$bs_logo = get_site_url() . "/wp-content/plugins/br-compare/assets/bankshopper_logo_dark.png";
$date = $this->get_date($this->db_submission_data['lang']);
$providers_output = '';

for($i=0; $i<3; $i++){

	if( !empty( $this->providers[$i] ) ){

		$logo = explode('wp-content', $this->providers[$i]['provider_logo_url']);
		$logo_path = WP_CONTENT_DIR . $logo[1];

		if( file_exists($logo_path) ){
			$logo_src = $this->thumbnailImg($logo_path, $this->providers[$i]['provider_logo_url']);
			$providers['html'][] = "<td class=\"provider\"><img src=\"{$logo_src}\" alt=\"{$this->providers[$i]['name']}\"></td>";
		}else{
			$providers['html'][] = "<td class=\"provider\" style=\"opacity: 0; border-color: transparent;\"></td>";
		}

	} else{
		$providers['html'][] = "<td class=\"provider\" style=\"opacity: 0; border-color: transparent;\"></td>";
	}

	if( $i === 0 OR  $i === 1 ){
		$providers['html'][] = '<td style="width: 30px"></td>';
	}
}

$providers_output = implode($providers['html']);

$text_title = __('Bevesting Aanbieder', $this->textdomain );

$text_h1 = __('Dag ', $this->textdomain ) . ( !empty($this->db_submission_data['fname']) ? $this->db_submission_data['fname'] : $this->db_submission_data['lname'] );

$text_paragraph_1 = __('Bedankt voor je vrijblijvende aanvraag via Bankshopper.be. Binnen enkele ogenblikken ontvang je aanvullende informatie van de aanbieders van jouw keuze.', $this->textdomain );
$text_paragraph_2_title = __('Over ons', $this->textdomain);
$text_paragraph_2 = __('Bankshopper.be is ruim 10 jaar dé financiële vergelijkingssite van België. Wij zijn er om je te helpen bij je keuze voor de broker die bij je past. Het is belangrijk dat je vertrouwen hebt in de keuzes die je maakt. Bankshopper informeert je onafhankelijk en objectief.', $this->textdomain);
$text_paragraph_3_title = __('Jouw gegevens', $this->textdomain);
$text_paragraph_3 = __('In bijlage vind je een PDF document met de gegevens die we van jou ontvangen hebben. Deze gegevens hebben wij doorgestuurd aan onderstaande aanbieders. Bankshopper wenst je veel succes bij jouw keuze.', $this->textdomain );
$copy = __('Copyright ', $this->textdomain ) . date('Y') . __(' Bankshopper.be. Alle rechten voorbehouden', $this->textdomain );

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
	            background-color: #F1F1F1;
	        }
	
	        table{
	            width: 754px;
	            margin-right: auto;
	            margin-left: auto;
	            border-collapse: collapse;
	            border-spacing: 0;
	        }
	
	        .logo_header td{
	            height: 80px;
	            background-color: #062D66;
	            text-align: left;
	        }
	
	        .logo_header td img{
	            margin-top: 10px;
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
	            width: 634px;
	            margin-right: auto;
	            margin-left: auto;
	            background: #fff;
	            border: 1px solid #CDCDCD;
	        }
	
	        .table_small .title{
	            text-align: center;
	            padding-top: 45px;
	            padding-bottom: 50px;
	            color: #003481;	
	            font-family: 'Open Sans', sans-serif;	
	            font-size: 16px;	
	            font-weight: bold;	
	        }
	
	        .table_small .paragraph{
	            padding-right: 30px;
	            padding-bottom: 30px;
	            padding-left: 30px;
	            color: #000000;	
	            font-family: 'Open Sans', sans-serif;	
	            font-size: 16px;	
	            font-weight: 300;	
	            line-height: 24px;
	        }
	
	        .providers{
	            width: 634px;
	            margin-right: auto;
	            margin-left: auto;
	        }
	
	        .provider{
	            width: 193px;
	            height: 78px;
	            border-radius: 4px;
	            background: #fff;
	            border: 1px solid #CDCDCD;
	            text-align: center;
	            vertical-align: middle;
	        }
	
	        .provider > img{
	            max-width: 70%;
	            max-height: 50%;
	            margin-top: 4px;
	        }
	
	        .footer-text{
	            color: #2F2F2F;
	            font-family: 'Open Sans', sans-serif;
	            font-weight: 400;
	            font-size: 14px;
	            text-align: center;
	            padding-top: 10px;
	            padding-bottom: 10px;
	        }
	
	        .footer-text a{
	            color: #000;
	        }
	
	        .copy{
	            color: #2F2F2F;
	            font-family: 'Open Sans', sans-serif;
	            font-weight: 400;
	            font-size: 14px;
	            font-style: italic;
	            line-height: 17px;
	            text-align: center;
	            padding-top: 10px;
	        }
	    </style>
        <title>{$text_title}</title>
    </head>
       
    <body>
        <table class="logo_header">
            <tr>
                <td style=" padding-left: 60px;">
                    <img src="{$bs_logo}" alt="Bankshopper.logo">
                </td>
                <td style="text-align: right; color: #FFFFFF; font-family: 'Open Sans', sans-serif; font-size: 16px; padding-right: 60px;">
                    {$date}
                </td>
            </tr>
        </table>
        <table>
            <tr style="height: 30px;"></tr>
        </table>
        <table class="table_small">
            <tr>
                <td class="title">{$text_h1},</td>
            </tr>
            <tr>
                <td class="paragraph">{$text_paragraph_1}</td>
            </tr>
            <tr>
								<td class="paragraph">
								<strong>{$text_paragraph_2_title}</strong><br>
								{$text_paragraph_2}
								</td>
						</tr>
						<tr>
								<td class="paragraph">
								<strong>{$text_paragraph_3_title}</strong><br>
								{$text_paragraph_3}
								</td>
            </tr>
        </table>
        <table>
            <tr>
                <td style="height: 32px;"></td>
            </tr>
        </table>
        <table class="providers">
            <tr>
                {$providers_output}
            </tr>
        </table>
        <table>
                <tr>
                    <td style="height: 100px;"></td>
                </tr>
            </table>
        <table class="footer">
            <tr>
                <td class="copy">{$copy}</td>
            </tr>
        </table>
    </body>
</html>
HEREHTML;
