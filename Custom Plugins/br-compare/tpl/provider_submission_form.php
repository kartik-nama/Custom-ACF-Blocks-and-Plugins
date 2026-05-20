<!-- Terms & Conditions Modal -->
<div id="my-id" class="uk-modal">
    <div class="uk-modal-dialog uk-modal-dialog-large modal-terms-conditions">
        <a class="uk-modal-close uk-close"></a>
        <?php
            if(ICL_LANGUAGE_CODE == 'nl'):
                $link = '<a href="/">Bankshopper.be</a>';
            else:
                $link = '<a href="/fr/">Comparebanque.fr</a>';
            endif;
        ?>
        <p><?php echo $link ?>, <?php _e('een handelsnaam van Patrimedia VOF, biedt diverse diensten aan waarmee u de dienstverlening van Belgische brokers, vermogensbeheerders, effectenrekeningen, fondsbeheerders, beleggingsinstellingen en/of banken kunt vergelijken.', 'bankshopper') ?></p>
        <p><?php _e('Wij vinden uw privacy erg belangrijk en zorgen er voor dat uw persoonsgegevens zorgvuldig worden behandeld. In deze privacyverklaring lichten we graag toe op welke wijze wij dit doen.', 'bankshopper') ?></p>
        <h3><?php _e('Persoonsgegevens die', 'bankshopper') ?> <?php echo $link ?> <?php _e('verwerkt', 'bankshopper') ?></h3>
        <p><?php _e('Wij verwerken uw persoonsgegevens doordat u gebruik maakt van onze diensten en/of omdat u deze gegevens zelf aan ons verstrekt. Hieronder treft u een overzicht van de persoonsgegevens die wij kunnen verwerken, afhankelijk van het product of de dienst die u afneemt', 'bankshopper') ?></p>
        <ul>
            <li><?php _e('Voor- en achternaam, adres en woonplaats, telefoonnummer, e-mailadres (NAWTE-gegevens)', 'bankshopper') ?></li>
            <li><?php _e('Gegevens over uw activiteiten op onze website', 'bankshopper') ?></li>
            <li><?php _e('Vergelijkingsprofiel (inlegbedrag, risicoprofiel, handelsprofiel, voorkeuren e.d.)', 'bankshopper') ?></li>
            <li><?php _e('Overige persoonsgegevens die u actief verstrek, bijvoorbeeld door een profiel op deze website aan te maken, in correspondentie en telefonisch', 'bankshopper') ?></li>
        </ul>
        <p><?php _e('Wij slaan uw gegevens niet langer op dan nodig is voor onze dienstverlening en verwijderen uw informatie automatisch, uiterlijk 1 jaar na afhandeling van de aanvraag, danwel 3 maanden na uw uitschrijving, tenzij uzelf of de wet, anders van ons vraagt', 'bankshopper') ?></p>
        <h3><?php _e('Met welk doel verwerkt ', 'bankshopper') ?> <?php echo $link ?> <?php _e('persoonsgegevens', 'bankshopper') ?>?</h3>
        <p><?php _e('Wij verwerken persoonsgegevens voor de volgende doelen', 'bankshopper') ?>:</p>
        <ul>
            <li><?php _e('Om, indien nodig, u te kunnen contacteren om de dienst uit te voeren', 'bankshopper') ?>.</li>
            <li><?php _e('Om de diensten die u afneemt te leveren', 'bankshopper') ?>.</li>
            <li><?php _e('Om u te informeren over (wijzigingen van) onze diensten', 'bankshopper') ?>.</li>
            <li><?php _e('Om de nieuwsbrieven waarvoor u zich heeft aangemeld te versturen', 'bankshopper') ?>.</li>
            <li><?php _e('Om een account voor u aan te maken waarvoor u zich heeft geregistreerd', 'bankshopper') ?>.</li>
        </ul>
        <h3><?php _e('Het delen van persoonsgegevens met leveranciers', 'bankshopper'); ?></h3>
        <p><?php _e('Wij delen uw persoonsgegevens enkel met instellingen indien dit noodzakelijk is voor het uitvoeren van de overeenkomst of om te kunnen voldoen aan een eventuele wettelijke verplichting. ', 'bankshopper') ?></p>
        <p><?php _e('Wij zorgen er voor dat de instellingen die uw gegevens verwerken in onze opdracht eenzelfde niveau van beveiliging hanteren. Wij blijven verantwoordelijk voor deze verwerkingen.', 'bankshopper') ?></p>
        <h3><?php _e('Het delen van persoonsgegevens met aanbieders uit de vergelijking', 'bankshopper') ?></h3>
        <p><?php _e('We delen uw NAWTE-gegevens enkel op basis van uw expliciete toestemming met partijen van uw keuze. Van de geselecteerde partij(en) ontvangt Bankshopper een leadvergoeding. Zo kunnen wij u onze diensten kosteloos aanbieden. In GEEN geval delen wij uw gegevens met derden.', 'bankshopper') ?></p>
        <h3><?php _e('Google Analytics', 'bankshopper') ?></h3>
        <p><?php _e('Wij hebben een verwerkersovereenkomst afgesloten met Google. De gegevens die we in Google Analytics verzamelen, worden geanonimiseerd en versleuteld. Het ‘delen van gegevens’ met Google hebben wij uitgezet. Tenslotte gebruiken wij de Analytics-cookies niet in combinatie met of in relatie tot andere diensten van Google.', 'bankshopper') ?></p>
        <h3><?php _e('Cookies', 'bankshopper') ?></h3>
        <p><?php _e('Wij vinden het belangrijk om u te herkennen wanneer u weer op', 'bankshopper'); ?> <?php echo $link ?> <?php _e('komt. Zo kunnen we de inrichting van onze website afstemmen op uw wensen. Wij kunnen u dan gericht informatie verschaffen en aanbiedingen laten zien. Dit gebeurt door het opslaan van cookies op uw computer. Een cookie is een klein bestand waarin gegevens staan die u bij ons op de website invult. Als u dit niet wilt, kunt u in de browser van uw computer alle cookies uitzetten. ', 'bankshopper'); ?></p>
        <h3><?php _e('Hoe', 'bankshopper') ?> <?php echo $link ?> <?php _e('persoonsgegevens beveiligt', 'bankshopper') ?></h3>
        <p><?php _e('De bescherming van uw gegevens nemen wij zeer serieus. Er zijn maatregelen genomen om misbruik, verlies, onbevoegde toegang, ongewenste openbaarmaking en ongeoorloofde wijziging tegen te gaan. De volgende maatregelen zijn genomen om uw gegevens te beveiligen', 'bankshopper') ?>:</p>
        <ul>
            <li><?php _e('Servers en apparaten van onze medewerkers zijn uitgerust met actuele beveiligingssoftware, waaronder een virusscanner en firewall', 'bankshopper'); ?></li>
            <li><?php _e('Uw gegevens worden alleen via beveiligde internetverbindingen verstuurd (TLS, voorheen SSL). Dit kunt u zien aan onze adresbalk ‘https’ en het hangslotje.', 'bankshopper'); ?></li>
            <li><?php _e('Toegang tot persoonsgegevens is beveiligd met 2-factor authenticiteit.', 'bankshopper'); ?></li>
            <li><?php _e('Alle medewerkers van Bankshopper die toegang hebben tot persoonsgegevens zijn geinstrueerd middels trainingen zorgvuldig om te gaan met uw gegevens.', 'bankshopper'); ?></li>
            <li><?php _e('SPF is een internetprotocol welke wij gebruiken om te voorkomen dat u uit onze naam e-mails ontvangt die virussen bevatten, spam zijn of bedoeld zijn om persoonlijke (inlog)gegevens te bemachtigen.', 'bankshopper'); ?></li>
        </ul>
        <p><?php _e('Als u wilt weten welke persoonsgegevens', 'bankshopper') ?> <?php echo $link?> <?php _e('van u verwerkt, kunt u om inzage vragen. Als uw gegevens onjuist of onvolledig zijn kunt u vragen om ze te laten wijzigen of aan te vullen. Bij het uitschrijven als gebruiker van de website kunt u ons vragen uw persoonsgegevens direct te verwijderen, anders gebeurt dit automatisch na ca 3 maanden na uitschrijving. ', 'bankshopper') ?></p>
    </div>
</div>
<!-- /Terms & Conditions Modal -->

<div class="wrapper-page-content">
	<div class="uk-container uk-container-center container-page-content">
		<div class="uk-grid">
			<div class="uk-width-medium-7-10 page-content">
				<form id="broker_providers_submission" method="post">
					<input type="hidden" name="bs[lang]" value="<?=ICL_LANGUAGE_CODE?>">
					<?php
					$broker_providers_selected = $broker_providers_list = null;

					foreach( BRProvider::all() as $i => $provider ){
					if( $provider->id == $_GET['submission_broker_id'] ){

                        $isHiddenOption = true; ?>

                        <div class="page-content-inner br-wrapper-select">
                            <h2><?php _e('Ontvang gratis informatiepakket', 'bankshopper'); ?></h2>
                            <hr>
                            <h3><?php _e('Jouw geselecteerde partijen', 'bankshopper'); ?></h3>
                            <div id="broker_providers_selected">
                                <div class="br-selected">
                                    <div class="br-selected__number"><span>1.</span></div>
                                    <div class="br-selected__broker">
                                        <?php if ($i < 3): ?>
                                          <img loading="lazy" src="<?php echo $provider->logo_url?>" alt="Logo: <?=$provider->name?>">
                                        <?php else: ?>
                                          <img loading="lazy" src="<?php echo $provider->logo_url?>" alt="Logo: <?=$provider->name?>">
                                        <?php endif; ?>
                                        <input type="hidden" name="bs[broker_provider_ids][]" value="<?=$provider->id?>">
                                    </div>
                                    <div class="br-selected__info">
                                        <span><?php _e('Gratis informatiepakket ontvangen', 'bankshopper'); ?></span>
                                    </div>
                                    <div class="br-selected__delete" style="display: none">
                                        <button type="button"><img src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/cross_grey.svg" alt="<?php _e('Delete aanbieder', 'bankshopper'); ?>" title="<?php _e('Delete aanbieder', 'bankshopper'); ?>"></button>
                                    </div>
                                </div>
                            </div>
                    <?php } else $isHiddenOption = false;
                            if( (ICL_LANGUAGE_CODE == 'nl' && $provider->website_url_nl != '') || (ICL_LANGUAGE_CODE == 'fr' && $provider->website_url_fr != '') ){
                                $broker_providers_list .= '<option data-id="' . $provider->id . '" class="' . ($isHiddenOption ? 'initHide' : '') . '" data-logo_url="'. $provider->logo_url .'">' . $provider->name .'</option>' . PHP_EOL;
                            }
						}
						?>
						<div id="br-select-block" class="br-select">
							<div class="br-select__text">
								<p><?php _e('Voeg een', 'bankshopper') ?> <span id="provider_count"></span>e <?php _e('aanbieder toe', 'bankshopper') ?></p>
							</div>
							<div class="br-select__input">
								<select id="broker_providers_list">
                                    <option value="null" disabled selected><?php _e('Kies aanbieder', 'bankshopper') ?></option>
									<?=$broker_providers_list?>
								</select>
							</div>
						</div>
                        <div id="honorific_type" class="br-select input-gr">
                        <div id="" class="br-select__text">
							<p><label class=""><?php _e('Beleggingsvorm', 'bankshopper') ?></label></p>
                        </div>
                        <div class="honorific-options br-select__input">
                            <span class="br-radios">
                                <input data-x="1" type="radio" id="self_radio" name="bs[honorific_type]" value="<?php _e('Zelf beleggen', 'bankshopper') ?>" required>
                                <label class="radio-label" for="self_radio">
                                    <span><?php _e('Zelf beleggen', 'bankshopper') ?></span>
                                    <button type="button" data-title="<?php _e('Zelf beleggen', 'bankshopper'); ?>" data-content="<?php _e('Ik hou graag zelf de touwtjes in handen en bepaal liever zelf hoe en waarin ik beleg. Ik ben steeds als eerste op de hoogte van het laatste beursnieuws.', 'bankshopper'); ?>" class="bs-info-button bs_tooltip">
                                        <img loading="lazy" src="http://www.bankshopper.localhost/wp-content/themes/bankshopper/assets/img/info_icon_grey.svg" alt="">
                                    </button>
                                </label>
                            </span>
                            <span class="br-radios">
                                <input data-x="2" type="radio" id="fund_radio" name="bs[honorific_type]" value="<?php _e('Laten beleggen', 'bankshopper') ?>" required>
                                <label class="radio-label" for="fund_radio">
                                    <span><?php _e('Laten beleggen', 'bankshopper') ?></span>
                                    <button type="button" data-title="<?php _e('Laten beleggen', 'bankshopper'); ?>" data-content="<?php _e('Ik laat het werk liever over aan een team van experten. Zij stemmen mijn portefeuille af op mijn beleggersprofiel en volgen voor mij de markt op de voet.', 'bankshopper'); ?>" class="bs-info-button bs_tooltip">
                                        <img loading="lazy" src="http://www.bankshopper.localhost/wp-content/themes/bankshopper/assets/img/info_icon_grey.svg" alt="">
                                    </button>
                                </label>
                            </span>
                        </div>
						</div>
					</div>

					<div class="page-content-inner tip-block">
						<p>
							<!-- <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/lamp.svg" alt="Icon"> -->
							<span><?php _e('Tip', 'bankshopper') ?>: </span>
							<?php _e('Zelfs als je meedere informatiepakketten aanvraagt, blijft het gratis en volledig vrijblijvend', 'bankshopper') ?>.
						</p>
					</div>
					<div class="page-content-inner br-wrapper-form">
						<h2><?php _e('Jouw gegevens', 'bankshopper') ?></h2>
						<span class="br_secure_con br_secure_con_first">
                                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/lock_green.svg" alt="">
							<?php _e('Beveiligde verbinding', 'bankshopper') ?>
                            </span>
						<hr>
						<div id="honorific" class="input-gr">
							<label class="form-label"><?php _e('Aanhef', 'bankshopper') ?></label>
                            <div class="honorific-options">
                                <span class="br-radios">
                                    <input data-x="1" type="radio" id="male_radio" name="bs[honorific]" value="<?php _e('Dhr.', 'bankshopper') ?>" required>
                                    <label class="radio-label" for="male_radio"><?php _e('Dhr.', 'bankshopper') ?></label>
                                </span>
                                <span class="br-radios">
                                    <input data-x="2" type="radio" id="female_radio" name="bs[honorific]" value="<?php _e('Mevr.', 'bankshopper') ?>" required>
                                    <label class="radio-label" for="female_radio"><?php _e('Mevr.', 'bankshopper') ?></label>
                                </span>
                            </div>
						</div>
						<div class="input-gr">
							<label for="br_form_fname" class="form-label"><?php _e('Voornaam', 'bankshopper') ?> *</label>
							<input type="text" id="br_form_fname" name="bs[fname]" data-type="text" data-length="127" placeholder="<?php _e('Voornaam', 'bankshopper') ?>" required>
						</div>
						<div class="input-gr">
							<label for="br_form_lname" class="form-label"><?php _e('Achternaam', 'bankshopper') ?> *</label>
							<input type="text" id="br_form_lname" name="bs[lname]" data-type="text" data-length="127" placeholder="<?php _e('Achternaam', 'bankshopper') ?>" required>
						</div>
						<div class="input-gr">
							<label for="br_form_email" class="form-label"><?php _e('E-mailadres', 'bankshopper') ?> *</label>
							<input type="email" id="br_form_email" name="bs[email]" data-type="email" data-length="254" placeholder="<?php _e('E-mailadres', 'bankshopper') ?>" required>
							<span class="not-valid-msg" style="display: none"><?php _e('Er is geen geldig e-mailadres ingevuld', 'bankshopper') ?></span>
						</div>
						<div class="input-gr">
							<label for="br_form_phone" class="form-label"><?php _e('Telefoonnummer', 'bankshopper') ?> *</label>
							<input type="tel" id="br_form_phone" name="bs[tel]" data-type="tel" data-length="20" placeholder="<?php _e('Telefoonnummer', 'bankshopper') ?>" required>
						</div>
						<!-- 
						<div class="input-gr">
							<label for="br_form_street" class="form-label"><?php _e('Straat &amp; Huisnummer', 'bankshopper') ?> *</label>
							<input type="text" id="br_form_street" name="bs[street]" data-type="text" data-length="127" placeholder="<?php _e('Straatnaam', 'bankshopper') ?>" required>
							<input type="text" id="br_form_housenumber" name="bs[building_number]" data-type="code" data-length="5" placeholder="<?php _e('Nr.', 'bankshopper') ?>" required>
						</div>
						<div class="input-gr">
							<label for="br_form_zipcode" class="form-label"><?php _e('Postcode &amp; Woonplaats', 'bankshopper'); ?> *</label>
							<input type="text" id="br_form_zipcode" name="bs[zipcode]" data-type="zip" data-length="7" placeholder="<?php _e('Postcode', 'bankshopper'); ?>" required>
							<input type="text" id="br_form_city" name="bs[city]" data-type="text" data-length="25" placeholder="<?php _e('Woonplaats', 'bankshopper'); ?>" required>
						</div>
						<div class="input-gr" style="margin-bottom: 25px;">
							<label for="br_form_reach" class="form-label"><?php _e('Het beste bereikbaar op', 'bankshopper'); ?></label>
							<input type="text" id="br_form_reach" name="bs[accessibility]" data-type="textarea" data-length="255" placeholder="<?php _e("Bijvoorbeeld: 'In de avond na 19:00...'", 'bankshopper'); ?>">
						</div> -->
						<div class="input-gr">
							<label for="br_form_text" class="form-label form-label--fw"><?php _e('Overige opmerkingen', 'bankshopper'); ?></label>
							<textarea id="br_form_text" name="bs[comments]" cols="30" rows="10" data-type="textarea" data-length="4096" placeholder="<?php _e('Ruimte voor eventuele opmerkingen', 'bankshopper'); ?>"></textarea>
                        </div>
                        <div class="br-compare-privacy-check">
                            <label for="br_check_privacy"><input id="br_check_privacy" type="checkbox" required><?php _e('Ja, ik ga akkoord met de', 'bankshopper') ?> <a href="#my-id" data-uk-modal><?php _e('voorwaarden', 'bankshopper'); ?></a> <?php _e('van Bankshopper', 'bankshopper') ?></label>
                        </div>
                        <input type="button" id="submit_br_form" form="broker_providers_submission" name="doBrokerSubmit" value="<?php _e('Aanvragen', 'bankshopper'); ?>">
                        <span class="br_secure_con">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/lock_green.svg" alt="">
                            <?php _e('Beveiligde verbinding', 'bankshopper'); ?>
                        </span>
				</form>
			</div>
		</div>
		<div class="uk-width-medium-3-10 page-sidebar">
			<div class="sidebar-advantages">
				<h2><?php _e('Voordelen', 'bankshopper'); ?>
					<span><?php _e('Bankshopper', 'bankshopper'); ?></span></h2>
				<hr>
				<ul>
					<li><?php _e('Volledig onafhankelijk', 'bankshopper'); ?></li>
					<li><?php _e('Maandelijks', 'bankshopper'); ?>
						87.933 <?php _e('bezoekers', 'bankshopper'); ?></li>
					<li><?php _e('Beoordeeld met een', 'bankshopper'); ?> <strong>9.5/10</strong></li>
					<li><?php _e('Dagelijkse update rentestanden', 'bankshopper'); ?></li>
					<li><?php _e('Compleet overzicht van alle aanbieders', 'bankshopper'); ?></li>
				</ul>
			</div>
			<div class="sidebar-reviews" style="margin-top: 23px;">
                    <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/kiyoh.png" alt="">
                    <span>
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/half.svg" alt="">
                    </span>
                    <p class="sidebar-review-text"><?php _e('Wij scoren een', 'bankshopper') ?> <span>9.5</span>/10</p>
                    <hr>
                    <p class="sidebar-quote">"<?php _e('Bankshopper geeft de mogelijkheid om verschillende brokers te vergelijken, zodat ik de beste keuze kon maken...', 'bankshopper') ?>"</p>
                    <p class="sidebar-quote-author">- Niels <?php _e('uit', 'bankshopper') ?> Brugge</p>
                </div>
                <?php get_template_part('template-parts/components/sidebar-help'); ?>
		    </div>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($) {


        let broker_providers_list = $('#broker_providers_list'),
            broker_providers_selected = $('#broker_providers_selected'),
            broker_providers_select_block = $('#br-select-block'),
            honorific = $('#honorific'),
            honor_labels = honorific.find('.radio-label'),
            honorific_type = $('#honorific_type'),
            honor_type_labels = honorific_type.find('.radio-label'),
            submitBtn = $('#submit_br_form'),
            isHonorific = false;
            isHonorific_type = false;

        $('#broker_providers_submission').on("submit", function(e){

            e.preventDefault();
            let data = $(this).serialize()+'&action=br_action&method=submit&hash=<?php echo wp_create_nonce( NONCE_SPECIAL_STRING ); ?>';

            $.ajax({
                url: '<?php echo site_url('wp-admin/admin-ajax.php') ?>',
                type: 'POST',
                data: data,
                success: function(resp){

                    if(resp !== 'error' && /^[0-9a-f]{8}$/.test(resp)){

                        let location = window.location.origin + window.location.pathname + '?submission_broker_id=<?php echo (int)$_GET['submission_broker_id']; ?>&uid=' + resp;
                        window.location.replace(location);
                    }
                },
                dataType: 'text'
            });
        });

        $(honorific).on("change", ':radio', function(){

            isHonorific = $(this).prop('checked');
            $(honorific).find(':radio').removeAttr('required');
            honor_labels.removeClass("not-valid");

        });

        $(honorific_type).on("change", ':radio', function(){

            isHonorific_type = $(this).prop('checked');
            $(honorific_type).find(':radio').removeAttr('required');
            honor_type_labels.removeClass("not-valid");

        });

        $('#br_check_privacy').on('change', function(){
            if($(this).prop("checked")){
                $(this).parent().removeClass('not-valid');
            }
        });

        $('[data-type]').on('keyup', function(evt) {

            let input = $(this),
                value =  input.val(),
                maxlength = input.data('length');

            //if(input.attr('type') === 'tel' &&  evt.which !== 8  && /^\d{3}$/.test(value) ) input.val( value+'-' );
            if(input.val().length > maxlength ) input.val( value.substr(0, maxlength) );

            validateInput(input);
        });

        submitBtn.on("mouseenter", function(){

            let input = $('[data-type]');

            $(input).trigger('focusout');

            $.each( input, function() {
                validateInput( $(this) );
                if( $(this).attr('required') ){
                    if( $(this).val() === '' ) $(this).removeClass("valid-input").addClass("not-valid");
                }
            });

            if( isHonorific ){
                honor_labels.removeClass("not-valid");
            } else {
                honor_labels.addClass("not-valid");
            }

            if( isHonorific_type ){
                honor_type_labels.removeClass("not-valid");
            } else {
                honor_type_labels.addClass("not-valid");
            }

            if( $('#br_check_privacy').prop('checked')){
                $('#br_check_privacy').parent().removeClass("not-valid");
            } else $('#br_check_privacy').parent().addClass("not-valid");
        });

        /**
         * Brokers manipulation process
         */
        let count = 2;
        $('#provider_count').text(count);
        $(broker_providers_list).on('change', function () {
           
            count++;
            $('#provider_count').text(count);
            
            let provider = $("option:selected", this),
                provider_form_node = broker_providers_selected.find('div:eq(0)').clone();

            provider_form_node.find('.br-selected__broker > img').attr({
                'src': provider.attr('data-logo_url'),
                'alt': 'Logo: ' + provider.text()
            });
            provider_form_node.find('input').val(provider.data('id'));
            $(broker_providers_selected).append(provider_form_node);
            rearrange();
            $(provider).wrap('<span>');
            if(broker_providers_selected.children().length > 2) $(broker_providers_select_block).hide();
        });
        
        $('.initHide').wrap('<span>');

        /**
         * Remove broker from the list
         */
        $(broker_providers_selected).on('click', '.br-selected__delete', function () {

            if(broker_providers_selected.children().length > 1){
                count--;
                $('#provider_count').text(count);
                $(this).closest('.br-selected').remove();
                broker_providers_list.find('option[data-id="' + $(this).closest('.br-selected').find('input').val() + '"]').unwrap();
            }

            broker_providers_select_block.show();
            rearrange();
        });

        /**
         * Re-arrange brokers list's view
         */
        function rearrange() {

            let idx = 0;

            $.each( $('.br-selected__number > span'), function () {
                $(this).html(++idx + '.');
            });

            broker_providers_list.prop('selectedIndex', 0);
            broker_providers_selected.children().length == 1 ? $('.br-selected__delete').hide() : $('.br-selected__delete').show();
        }

        /**
         * Validation form fields
         */
        let mask = {
            text: /^([0-9A-Za-z\u00C0-\u00D6\u00D8-\u00f6\u00f8-\u00ff\s-'׳٬՚՛՝`\.,]{2,})$/,
            email: /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/,
            //email: /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/,
            //tel: /^[0-9]{2}-[0-9]{8}$/,
            tel: /^[0-9\.\-\+\s\(\)]+$/,
            zip: /^(B-)?([0-9]{4})([\sA-Z]{2,3})?$/i,
            number: /^[0-9]+$/,
            code: /^[0-9A-Z-\/]+$/,
            textarea: /^[0-9A-Za-z\u00C0-\u00D6\u00D8-\u00f6\u00f8-\u00ff\32-\151]+$/im
        };

        function validateInput(input){

            let type = input.data('type'),
                value = $.trim(input.val()),
                length = value.length,
                maxlength = input.data('length');

            let is_valid = mask[type].test(value);

            if( length > maxlength ) is_valid = false;

            if(is_valid){
                input.removeClass("not-valid").addClass("valid-input");
            } else input.removeClass("valid-input").addClass("not-valid");

            if( length === 0) input.val('').removeClass("valid-input not-valid");
            if( input.is("[required]") === true && length === 0) input.addClass("not-valid");

            if( $('.not-valid').length > 0  ){
                submitBtn.attr('type', 'button').css({"background-color":"#FE7056", "box-shadow":"0 4px 0 0 #B34500", "cursor":"auto"});
            } else submitBtn.attr('type', 'submit').css({"background-color":"#28AE23", "box-shadow":"0 4px 0 0 #288023", "cursor":"pointer"});
        }
    });
</script>
