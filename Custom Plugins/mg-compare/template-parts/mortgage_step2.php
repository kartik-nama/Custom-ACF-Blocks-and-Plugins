<div class="container">
    <div class="row">
        <div class="col-12 col-md-7 page-content mortgage-page-content mortgage_form step2" style="display:none;">
            <input type="button" class="mortgage_prev_button mortgage_previous_step1" value="<?php _e('Vorige stap', 'bankshopper') ?>">
            <div class="page-content-inner mortgage_house_step">
                <h2>2.&nbsp;&nbsp;<?php _e('Woning', 'bankshopper'); ?></h2>
                <span class="mortgage_mobile_step_counter">
                    <span><?php _e('Stap', 'bankshopper') ?> 2</span>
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
                    <span class="mortgage_breadcrumb breadcrumb-active">2. <?php _e('Woning', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">3. <?php _e('Persoonlijke situatie', 'bankshoppper'); ?></span>
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/chevron_down_grey_small.png" alt="">
                    <span class="mortgage_breadcrumb">4. <?php _e('Bevestiging', 'bankshoppper'); ?></span>
                </div>
                <p class="form-label"><?php _e('Wat is je situatie', 'bankshoppper'); ?></p>
                <div class="mortgage-situation-selector">
                    <div class="mortgage-situation-selection" id="search-house" data-options="search-house">
                        <div class="mortgage-situation-selection-radio">
                            <div class="mortgage-situation-selection-radio-inner"></div>
                        </div>
                        <img class="mortgage-situation-selection--regular-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/search_house_icon.svg" alt="">
                        <img class="mortgage-situation-selection--active-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/search_house_active_icon.svg" alt="">
                        <p><?php _e('Op zoek naar een woning', 'bankshopper'); ?></p>
                    </div>
                    <div class="mortgage-situation-selection" id="found-house" data-options="found-house">
                        <div class="mortgage-situation-selection-radio">
                            <div class="mortgage-situation-selection-radio-inner"></div>
                        </div>
                        <img class="mortgage-situation-selection--regular-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/found_house_icon.svg" alt="">
                        <img class="mortgage-situation-selection--active-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/house_found_active.svg" alt="">
                        <p><?php _e('Woning gevonden', 'bankshopper'); ?></p>
                    </div>
                    <div class="mortgage-situation-selection" id="refinance-house" data-options="refinance-house">
                        <div class="mortgage-situation-selection-radio">
                            <div class="mortgage-situation-selection-radio-inner"></div>
                        </div>
                        <img class="mortgage-situation-selection--regular-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/refinance_house_icon.svg" alt="">
                        <img class="mortgage-situation-selection--active-img" src="<?php echo $plugin_dir_url; ?>/assets/img/mortgage_icons/refinance_house_active_icon.svg" alt="">
                        <p><?php _e('Herfinanciering woonlening', 'bankshopper'); ?></p>
                    </div>
                </div>
                
                <span class="not-valid-msg mortgage-situation-selector-make-a-choice" style="margin-left:0;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                <div class="mortgage_house_step_options" id="mortgage_scroll_to_options">
                    <div class="search-house-options" style="display:none;">
                        <hr>
                        <span class="br-radios">
                            <input type="radio" id="search-radio1" name="search-option">
                            <label for="search-radio1" class="radio-label"><?php _e('Ik wil weten wat ik maximaal kan lenen', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" id="search-radio2" name="search-option">
                            <label for="search-radio2" class="radio-label"><?php _e('Ik wil weten welke hypotheek het beste bij mij past', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" id="search-radio3" name="search-option">
                            <label for="search-radio3" class="radio-label"><?php _e('Beide vragen zijn van toepassing', 'bankshopper'); ?></label>
                        </span>
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                    </div>
                    <div class="found-house-options" style="display:none;">
                        <hr>
                        <span class="br-radios">
                            <input type="radio" data-show="option-1-fields" id="found-radio1" name="found-option">
                            <label for="found-radio1" class="radio-label"><?php _e('Ik overweeg een bod uit te brengen op een woning', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" data-show="option-2-fields" id="found-radio2" name="found-option">
                            <label for="found-radio2" class="radio-label"><?php _e('Ik heb een bod uitgebracht dat is aanvaard', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" data-show="option-3-fields" id="found-radio3" name="found-option">
                            <label for="found-radio3" class="radio-label"><?php _e('Ik ben op zoek naar een beter rentevoorstel', 'bankshopper'); ?></label>
                        </span>
                        <span class="br-radios">
                            <input type="radio" data-show="option-4-fields" id="found-radio4" name="found-option">
                            <label for="found-radio4" class="radio-label"><?php _e('Ik krijg mijn financiering niet rond', 'bankshopper'); ?></label>
                        </span>
                        <span class="not-valid-msg make-a-choice" style="margin-left:0px;"><?php _e('Maak een keuze', 'bankshopper') ?></span>
                        <div class="option-1-fields option-fields" style="display:none;">
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Wat wil je bieden?', 'bankshopper') ?></label>
                                <input class="loan_input_bg" type="text" id="house-found-loan-amount-to-offer" placeholder="<?php _e('Vul hier het bedrag in', 'bankshopper') ?>">
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                            </div>
                        </div>
                        <div class="option-2-fields option-fields" style="display:none;">
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Hoeveel heb je geboden?', 'bankshopper') ?></label>
                                <input class="loan_input_bg" type="text" id="house-found-loan-amount-offered" placeholder="<?php _e('Vul hier het bedrag in', 'bankshopper') ?>">
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                            </div>
                        </div>
                        <div class="option-3-fields option-fields" style="display:none;">
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Wat is de leensom?', 'bankshopper') ?></label>
                                <input class="loan_input_bg" type="text" id="house-found-loan-amount" placeholder="<?php _e('Vul hier het bedrag in', 'bankshopper') ?>">
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                            </div>
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Welke beste rentevoet wordt je geboden?', 'bankshopper') ?></label>
                                <input class="interest_input_bg" type="text" id="house-found-interest-offered" placeholder="<?php _e('Vul hier de rentevoet in', 'bankshopper') ?>">
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldige rentevoet in.', 'bankshopper') ?></span>
                            </div>
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Met welke renteformule?', 'bankshopper') ?></label>
                                <select name="" id="house-found-formula-offered">
                                    <option selected value="-1"><?php _e('Selecteer formule', 'bankshopper') ?></option>
                                    <?php foreach(json_decode(FORMULAS) as $d): ?>
                                        <option value="<?=$d?>"><?=($d == 'fixed' ? __('Vaste rentevoet', 'bankshopper') : $d)?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Selecteer een renteformule.', 'bankshopper') ?></span>
                            </div>
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Met welke looptijd? ', 'bankshopper') ?></label>
                                <select name="" id="house-found-duration-offered">
                                    <option selected value="-1"><?php _e('Selecteer Looptijd', 'bankshopper') ?></option>
                                    <?php foreach(json_decode(DURATIONS) as $d): ?>
                                        <option value="<?=$d?>"><?=$d?> <?php _e('jaar', 'bankshopper'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Selecteer een looptijd.', 'bankshopper') ?></span>
                            </div>
                        </div>
                        <div class="option-4-fields option-fields" style="display:none;">
                            <div class="mortgage_step_options_input">
                                <label class="form-label" for=""><?php _e('Wat is je aankoopprijs?', 'bankshopper') ?></label>
                                <input class="loan_input_bg" type="text" id="house-found-loan-purchase-amount" placeholder="<?php _e('Vul hier het bedrag in', 'bankshopper') ?>">
                                <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="refinance-house-options" style="display:none;">
                        <hr>
                        <div class="mortgage_step_options_input">
                            <label class="form-label" for=""><?php _e('Wat is de waarde van uw pand of grond?', 'bankshopper') ?></label>
                            <input type="text" id="refinance-property-value" placeholder="€&nbsp;<?php _e('bedrag', 'bankshopper') ?>">
                            <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                        </div>
                        <div class="mortgage_step_options_input">
                            <label class="form-label" for=""><?php _e('Wat is het openstaand saldo van het krediet?', 'bankshopper') ?></label>
                            <input type="text" id="refinance-remaining-debt" placeholder="€&nbsp;<?php _e(' bedrag', 'bankshopper') ?>">
                            <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldig bedrag in.', 'bankshopper') ?></span>
                        </div>
                        <div class="mortgage_step_options_input">
                            <label class="form-label" for=""><?php _e('Wat is de huidige rentevoet van dit krediet?', 'bankshopper') ?></label>
                            <input type="text" id="refinance-current-interest" placeholder="%">
                            <span class="not-valid-msg" style="margin-left:0px;"><?php _e('Vul een geldige rente in.', 'bankshopper') ?></span>
                        </div>
                    </div>
                </div>
                <div class="mortgage_actions_block">
                    <input type="button" class="mortgage_next_step mortgage_next_step2 bs__continue_btn" value="<?php _e('Verder naar persoonlijke situatie', 'bankshopper') ?>">
                    <span class="br_secure_con">
                    <img src="<?php echo $plugin_dir_url; ?>/assets/img/lock_green.svg" alt="">
                        <?php _e('Beveiligde verbinding', 'bankshopper') ?>
                </span>
                </div>
            </div>
        </div>
    </div>
</div>
