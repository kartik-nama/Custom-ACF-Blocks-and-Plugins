<div class="container">
    <div class="row">
        <div class="col-12 col-md-7 mortgage-page-content mortgage_form step3" style="display:none;">
            <input type="button" class="mortgage_prev_button mortgage_previous_step2" value="<?php _e('Vorige stap', 'bankshopper') ?>">
            <div class="page-content-inner mortgage_personal_situation">
                <h2>3.&nbsp;&nbsp;<?php _e('Persoonlijke situatie', 'bankshopper'); ?></h2>
                <span class="mortgage_mobile_step_counter">
                    <span><?php _e('Stap', 'bankshopper') ?> 3</span>
                    / 3
                </span>
                <span class="br_secure_con br_secure_con_first">
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/lock_green.svg" alt="">
                    <?php _e('Beveiligde verbinding', 'bankshopper') ?>
                </span>
                <hr>
                <div class="mortgage_step_breadcrumbs">
                    <span class="mortgage_breadcrumb">1. <?php _e('Jouw gegevens', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">2. <?php _e('Woning', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb breadcrumb-active">3. <?php _e('Persoonlijke Situatie', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">4. <?php _e('Bevestiging', 'bankshoppper'); ?></span>
                </div>
                <div class="mortgage_step_options_input" style="margin-bottom: 34px;">
                    <label class="form-label" for="">
                        <?php _e('Jouw huisbank?', 'bankshopper') ?>
                    </label>
                    <select name="" id="home-bank">
                        <option selected value="-1"><?php _e('Selecteer huisbank', 'bankshopper') ?></option>
                        <?php foreach(MGProvider::all() as $bank): ?>
                            <option value="<?=$bank->id?>"><?=$bank->name?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Selecteer een bank.', 'bankshopper') ?></span>
                </div>
                <div class="mortgage_step_options_input" style="margin-bottom: 34px;">
                    <label class="form-label" for="">
                        <?php _e('Hoeveel is je eigen inbreng?', 'bankshopper') ?>
                    </label>
                    <input type="text" id="amount-own-money" placeholder="<?php _e('Eigen inbreng in €', 'bankshopper') ?>">
                    <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                </div>

                <div class="mortgage_custom_select_input" style="margin-bottom: 23px;">
                    <label class="form-label" for="">
                        <?php _e('Heb je nog lopende kredieten?', 'bankshopper') ?>
                    </label>
                    <span class="mortgage_custom_select mortgage_custom_select-yes mortgage_custom_select--active has-current-debt"><?php _e('Ja', 'bankshopper') ?></span>
                    <span class="mortgage_custom_select mortgage_custom_select-no has-current-debt"><?php _e('Nee', 'bankshopper') ?></span>
                    
                    <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                    <input type="text" id="amount-current-debt" placeholder="<?php _e('Maandelijkse afbetaling in €', 'bankshopper') ?>">
                    <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                </div>
                <div class="mortgage_custom_select_input">
                    <label class="form-label" for="">
                        <?php _e('Koop je samen met je partner?', 'bankshopper') ?>
                    </label>
                    <span class="mortgage_custom_select mortgage_about_partner_select mortgage_custom_select-yes mortgage_custom_select--active has-partner"><?php _e('Ja', 'bankshopper') ?></span>
                    <span class="mortgage_custom_select mortgage_about_partner_select mortgage_custom_select-no has-partner"><?php _e('Nee', 'bankshopper') ?></span>
                    
                    <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                </div>

                <div class="mortgage_about_you">
                    <hr>
                    <h3><?php _e('Over jou', 'bankshopper') ?></h3>
                    <label class="form-label" for="">
                        <?php _e('Wat voor inkomen heb je?', 'bankshopper') ?>
                    </label>
                    <div class="mortgage_about_you_radios">
                        <span class="br-radios">
                            <input type="radio" id="about-you-radio1" name="about-you-option">
                            <label for="about-you-radio1" class="radio-label"><?php _e('Ik werk in loondienst', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" id="about-you-radio2" name="about-you-option">
                            <label for="about-you-radio2" class="radio-label"><?php _e('Ik werk zelfstandig', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" id="about-you-radio3" name="about-you-option">
                            <label for="about-you-radio3" class="radio-label"><?php _e('Ik heb een ander inkomen (uitkering of pensioen)', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" id="about-you-radio4" name="about-you-option">
                            <label for="about-you-radio4" class="radio-label"><?php _e('Ik heb geen inkomen', 'bankshopper'); ?></label>
                        </span>
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_step_options_input" style="margin-bottom: 33px;">
                        <label class="form-label" for="">
                            <?php _e('Wat is je netto maandinkomen?', 'bankshopper') ?>
                        </label>
                        <input type="text" id="monthly-income" placeholder="<?php _e('Jouw inkomsten in €', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_custom_select_input" style="margin-bottom: 23px;">
                        <label class="form-label" for="">
                            <?php _e('Ontvang je nog andere maandinkomsten?', 'bankshopper') ?>
                        </label>
                        <span class="mortgage_custom_select mortgage_custom_select-yes mortgage_custom_select--active has-extra-income"><?php _e('Ja', 'bankshopper') ?></span>
                        <span class="mortgage_custom_select mortgage_custom_select-no has-extra-income"><?php _e('Nee', 'bankshopper') ?></span>
                        
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                        <input type="text" id="extra-income" placeholder="<?php _e('Andere maandelijkse inkomsten', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_custom_select_input">
                        <label class="form-label" for="">
                            <?php _e('Betaal je alimentatie?', 'bankshopper') ?>
                        </label>
                        <span class="mortgage_custom_select mortgage_custom_select-yes mortgage_custom_select--active pay-aliment"><?php _e('Ja', 'bankshopper') ?></span>
                        <span class="mortgage_custom_select mortgage_custom_select-no pay-aliment"><?php _e('Nee', 'bankshopper') ?></span>
                        
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                        <input type="text" id="amount-aliment" placeholder="<?php _e('Maandelijkse alimentatie in €', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                </div>

                <div class="mortgage_about_partner">
                    <hr>
                    <h3><?php _e('Over je partner', 'bankshopper') ?></h3>
                    <div class="mortgage_step_options_input" style="margin-bottom: 33px;">
                        <label class="form-label" for="">
                            <?php _e('Wat is het netto maandinkomen van je partner?', 'bankshopper') ?>
                        </label>
                        <input type="text" id="partner-monthly-income" placeholder="<?php _e('Je partners inkomsten in €', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_custom_select_input" style="margin-bottom: 23px;">
                        <label class="form-label" for="">
                            <?php _e('Ontvangt je partner nog andere maandinkomsten?', 'bankshopper') ?>
                        </label>
                        <span class="mortgage_custom_select mortgage_custom_select-yes mortgage_custom_select--active partner-has-extra-income"><?php _e('Ja', 'bankshopper') ?></span>
                        <span class="mortgage_custom_select mortgage_custom_select-no partner-has-extra-income"><?php _e('Nee', 'bankshopper') ?></span>
                        
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                        <input type="text" id="partner-amount-extra-income" placeholder="<?php _e('Andere maandelijkse inkomsten', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                    <div class="mortgage_custom_select_input" style="margin-bottom: 23px;">
                        <label class="form-label" for="">
                            <?php _e('Heeft je partner nog lopende kredieten?', 'bankshopper') ?>
                        </label>
                        <span class="mortgage_custom_select mortgage_custom_select-yes mortgage_custom_select--active partner-has-debt"><?php _e('Ja', 'bankshopper') ?></span>
                        <span class="mortgage_custom_select mortgage_custom_select-no partner-has-debt"><?php _e('Nee', 'bankshopper') ?></span>
                        
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        
                        <input type="text" id="partner-monthly-redeem" placeholder="<?php _e('Maandelijkse afbetaling in €', 'bankshopper') ?>">
                        <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                    </div>
                </div>

                <div class="mortgage_actions_block">
                    <input type="button" class="mortgage_next_step mortgage-next-step3 bs__continue_btn" value="<?php _e('Vraag offertes direct aan') ?>">
                    <button id="button-loader" class="btn-loader" style="display:none;">
                        <img src="<?php echo $plugin_dir_url; ?>/assets/img/loading_mg.svg"/>
                    </button>
                    <span class="br_secure_con">
                        <img src="<?php echo $plugin_dir_url; ?>/assets/img/lock_green.svg" alt="">
                        <?php _e('Beveiligde verbinding', 'bankshopper') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>