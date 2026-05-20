<div class="container">
    <div class="row">
        <div class="col-12 col-md-7 page-content mortgage-page-content step1">
            <button onClick='window.history.go(-1)' class="mortgage_prev_button mortgage_previous_step1"><?php _e('Vorige stap', 'bankshopper') ?></button>
            <div class="page-content-inner mortgage-tutorial">
                <hr>
                <p>1. <?php _e('Vergelijk meer dan 35 aanbieders', 'bankshopper'); ?></p>
                <p>2. <?php _e('Vraag in één keer drie rentevoorstellen aan', 'bankshopper'); ?></p>
                <p>3. <?php _e('De banken nemen contact met je op', 'bankshopper'); ?></p>
                <p><?php _e('Dit stappenplan duurt ongeveer 3 minuten.', 'bankshopper') ?></p>
            </div>

            <div class="page-content-inner br-wrapper-select br-mortgage-wrapper-select">
                <h2><?php _e('Jouw geselecteerde partijen', 'bankshopper') ?></h2>
                <hr>
                <div id="selections">

                </div>

            </div>
            <div class="page-content-inner tip-block">
                <p>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/lamp.svg" alt="">
                    <span><?php _e('Tip', 'bankshopper') ?>: </span>
                    <?php _e('Zelfs als je meerdere offertes opvraagt, is dit kosteloos en blijft je privacy nog steeds gewaarborgd.', 'bankshopper') ?>
                </p>
            </div>
            <div class="page-content-inner br-wrapper-form mortgage_form">
                <h2>1.&nbsp;&nbsp;<?php _e('Jouw gegevens', 'bankshopper'); ?></h2>
                <span class="mortgage_mobile_step_counter">
                    <span>Stap 1</span>
                    / 3
                </span>
                <span class="br_secure_con">
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/lock_green.svg" alt="">
                    <?php _e('Beveiligde verbinding', 'bankshopper') ?>
                </span>
                <hr>
                <div class="mortgage_step_breadcrumbs">
                    <span class="mortgage_breadcrumb breadcrumb-active">1. <?php _e('Jouw gegevens', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">2. <?php _e('Woning', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">3. <?php _e('Persoonlijke situatie', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">4. <?php _e('Bevestiging', 'bankshoppper'); ?></span>
                </div>
                <form action="">
                    <div class="input-gr mortgage_salutation">
                        <label class="form-label"><?php _e('Aanhef', 'bankshopper') ?> *</label>
                        <div class="wrapper-radios">
                            <span class="br-radios">
                                <input type="radio" id="male_radio" name="title">
                                <label class="radio-label" for="male_radio"><?php _e('Dhr.', 'bankshopper') ?></label>
                            </span>
                            <span class="br-radios">
                                <input type="radio" id="female_radio" name="title">
                                <label class="radio-label" for="female_radio"><?php _e('Mevr.', 'bankshopper') ?></label>
                            </span>
                        </div>
                        <span class="not-valid-msg"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                    </div>
                    <div class="input-gr">
                        <label for="br_form_fname" class="form-label"><?php _e('Voornaam', 'bankshopper') ?> *</label>
                        <input type="text" id="br_form_fname" placeholder="<?php _e('Voornaam', 'bankshopper') ?>">
                        <span class="not-valid-msg"><?php _e('Vul uw voornaam in', 'bankshopper') ?></span>
                    </div>
                    <div class="input-gr">
                        <label for="br_form_lname" class="form-label"><?php _e('Achternaam', 'bankshopper') ?> *</label>
                        <input type="text" id="br_form_lname" placeholder="<?php _e('Achternaam', 'bankshopper') ?>">
                        <span class="not-valid-msg"><?php _e('Vul uw achternaam in', 'bankshopper') ?></span>
                    </div>
                    <div class="input-gr">
                        <label for="br_form_email" class="form-label"><?php _e('E-mailadres', 'bankshopper') ?> *</label>
                        <input type="email" id="br_form_email" placeholder="<?php _e('E-mailadres', 'bankshopper') ?>">
                        <span class="not-valid-msg"><?php _e('Er is geen geldig e-mailadres ingevuld', 'bankshopper') ?></span>
                    </div>
                    <div class="input-gr">
                        <label for="br_form_zipcode" class="form-label"><?php _e('Postcode', 'bankshopper') ?> &amp; <?php _e('Woonplaats', 'bankshopper') ?> *</label>
                        <input type="tel" id="br_form_zipcode" placeholder="<?php _e('Postcode', 'bankshopper') ?>">
                        <input type="text" id="br_form_city" placeholder="<?php _e('Woonplaats', 'bankshopper') ?>">
                        <span class="not-valid-msg"><?php _e('Er is geen geldige postcode ingevuld', 'bankshopper') ?></span>
                    </div>
                    <div class="input-gr">
                        <label for="br_form_street" class="form-label"><?php _e('Straat', 'bankshopper') ?> &amp; <?php _e('Huisnummer', 'bankshopper') ?> *</label>
                        <input type="text" id="br_form_street" placeholder="<?php _e('Straatnaam', 'bankshopper') ?>">
                        <input type="text" id="br_form_housenumber" placeholder="<?php _e('Nr.', 'bankshopper') ?>">
                    </div>
                    <div class="input-gr">
                        <label for="br_form_phone" class="form-label"><?php _e('Telefoonnummer', 'bankshopper') ?> *</label>
                        <input type="tel" id="br_form_phone" placeholder="<?php _e('Telefoonnummer', 'bankshopper') ?>">
                        <span class="not-valid-msg"><?php _e('Er is geen geldig telefoonnnummer ingevuld', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_actions_block">
                        <input type="button" class="mortgage_next_step mortgage_next_step1 bs__continue_btn" value="<?php _e('Verder naar woning', 'bankshopper') ?>">
                        <span class="br_secure_con">
                        <img src="<?php echo $plugin_dir_url; ?>/assets/img/lock_green.svg" alt="">
                            <?php _e('Beveiligde verbinding', 'bankshopper') ?>
                    </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script id="br-selected-template" type="text/template">
    <div class="br-selected">
        <div class="br-selected__number"><span><span class="counter">{count}</span>.</span></div>
        <div class="br-selected__provider">
            <img src="{logo_url}" alt="">
        </div>
        <div class="br-selected__info mortgage_selected__info">
            <span><?php _e('Vanaf', 'bankshopper') ?> {interest_rate}%</span>
        </div>
        <div class="br-selected__delete" data-configuration="{conf}">
            <button type="button"><img src="<?php echo $plugin_dir_url; ?>/assets/img/cross_grey.svg" alt="Delete aanbieder"></button>
        </div>
    </div>
</script>

<script type="text/template" id="select-next">
    <div class="br-select">
        <div class="br-select__text">
            <p><?php _e('Voeg een', 'bankshopper') ?> <span><span class="counter">{count}</span>e</span> <?php _e('hypotheek toe', 'bankshopper') ?></p>
        </div>
        <div class="br-select__input">
            <select name="" id="bank-selector">
                <option selected value="null"><?php _e('Kies hypothecaire lening', 'bankshopper') ?></option>
                {options}
            </select>
        </div>
    </div>
</script>
