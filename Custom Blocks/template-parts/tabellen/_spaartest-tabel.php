<?php $uitgelicht = isset($uitgelicht) ? $uitgelicht : false; ?>

<div id="<?php echo esc_attr($list_id); ?>">

    <div class="bank-tabel-header uk-block uk-block-primary">
        <div class="uk-grid uk-grid-small">
            <div class="uk-width-medium-1-10">
                <?php _e('Bank', 'bank'); ?>
            </div>
            <div class="uk-width-medium-3-10">
                <?php _e('Naam van de rekening', 'bank'); ?>
            </div>
            <div class="uk-width-medium-1-4">
                <?php _e('Huidige rentestanden', 'bank'); ?>
            </div>
            <div class="uk-width-medium-3-20">
                <?php _e('Bedrag na afloop', 'bank'); ?>
            </div>
            <div class="uk-width-2-10"></div>
        </div>
    </div>

    <ul class="bank-tabel-list uk-list">

        <?php // Foreach rekening ?>
        <?php foreach ($posts as $i => $post_id) { ?>

            <?php 
            // Get original post for bank-lening-bedragen field, to simplify editing
            global $sitepress;
            $original_post_id = icl_object_id( $post_id, 'post', true, $sitepress->get_default_language() );
            ?>

            <?php // Get rekening post meta ?>
            <?php $bank_id = get_post_meta($post_id, 'bank-rekening-bank', true); ?>
            <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
            <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
            <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>

            <?php // Get rekening post meta ?>
            <?php $bank_id = get_post_meta($post_id, 'bank-rekening-bank', true); ?>
            <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
            <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
            <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
            <?php $rekening_titel = get_post_field('post_title', $post_id); ?>
            <?php $rekening_url = get_post_meta($post_id, 'bank-rekening-url', true); ?>
            <?php $rekening_basisrente = get_post_meta($original_post_id, 'bank-rekening-basisrente', true); ?>
            <?php $rekening_getrouwheidspremie = get_post_meta($original_post_id, 'bank-rekening-getrouwheidspremie', true); ?>
            <?php $rekening_totaal = get_post_meta($original_post_id, 'bank-rekening-totaal', true); ?>

            <?php // Meer info ?>
            <?php $rekening_type2_id = get_post_meta($post_id, 'bank-rekening-type-2', true); ?>
            <?php $rekening_type2 = $rekening_type2_id ? get_term_field('name', $rekening_type2_id) : ''; ?>
            <?php $rekening_type2_beschrijving = $rekening_type2 ? term_description($rekening_type2_id, 'bank-rekening-type-2') : ''; ?>
            <?php $bank_groep = get_post_meta($bank_id, 'bank-bank-groep', true); ?>
            <?php $bank_groep_land = get_post_meta($bank_id, 'bank-bank-groep-land', true) ?>
            <?php $bank_groep_land = $bank_groep_land ? get_term_field('name', $bank_groep_land) : ''; ?>
            <?php $bank_waarborgfonds_land = get_post_meta($bank_id, 'bank-bank-waarborgfonds-land', true) ?>
            <?php $bank_waarborgfonds_land = $bank_waarborgfonds_land ? get_term_field('name', $bank_waarborgfonds_land) : ''; ?>
            <?php $bank_deposito = get_post_meta($bank_id, 'bank-waarborg-depositos', true); ?>
            <?php $rekening_minimuminlage = get_post_meta($post_id, 'bank-rekening-minimuminlage', true); ?>
            <?php $rekening_maximuminlage = get_post_meta($post_id, 'bank-rekening-maximuminlage', true); ?>
            <?php $rekening_maximuminlage_per = get_post_meta($post_id, 'bank-rekening-maximum-inlage-per', true); ?>
            <?php $rekening_onlineopenen = get_post_meta($post_id, 'bank-rekening-online-openen', true); ?>
            <?php $rekening_beheerskosten = get_post_meta($post_id, 'bank-rekening-beheerskosten', true); ?>
            <?php $rekening_fiscaliteit = get_post_meta($post_id, 'bank-rekening-fiscaliteit', true); ?>
            <?php $rekening_agentschap = get_post_meta($post_id, 'bank-rekening-openen-in-agentschap', true); ?>
            <?php $rekening_voorwaarden = get_post_meta($post_id, 'bank-rekening-voorwaarden', true); ?>
            <?php $rekening_moodys_id = get_post_meta($bank_id, 'bank-bank-rating-moodys', true); ?>
            <?php $rekening_moodys = $rekening_moodys_id ? get_term_field('name', $rekening_moodys_id) : ''; ?>
            <?php $rekening_moodys_beschrijving = $rekening_moodys_id ? term_description($rekening_moodys_id, 'bank-rating-moodys') : ''; ?>
            <?php $rekening_snp_id = get_post_meta($bank_id, 'bank-bank-rating-snp', true); ?>
            <?php $rekening_snp = $rekening_snp_id ? get_term_field('name', $rekening_snp_id) : ''; ?>
            <?php $rekening_snp_beschrijving = $rekening_snp_id ? term_description($rekening_snp_id, 'bank-rating-snp') : ''; ?>
            <?php $rekening_fitch_id = get_post_meta($bank_id, 'bank-bank-rating-fitch', true); ?>
            <?php $rekening_fitch = $rekening_fitch_id ? get_term_field('name', $rekening_fitch_id) : ''; ?>
            <?php $rekening_fitch_beschrijving = $rekening_fitch_id ? term_description($rekening_fitch_id, 'bank-rating-fitch') : ''; ?>
            <?php $rekening_infourl = get_post_meta($post_id, 'bank-rekening-info-url', true); ?>
            <?php $rekening_rentegarantie = get_post_meta($post_id, 'bank-rekening-rentegarantie', true); ?>

            <?php // If category is spaarrekening-baby ?>
            <?php $bank_rekening_typen = get_the_terms($post_id, 'bank-rekening-type'); ?>
            <?php $bank_rekening_typen = wp_list_pluck($bank_rekening_typen, 'slug'); ?>
            <?php $jongeren = in_array('spaarrekening-baby', $bank_rekening_typen); ?>
            <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

            <li class="bank-tabel-list-item" data-jongeren="<?php echo esc_attr($jongeren); ?>"<?php echo $manualSortOrder ?>>
                <div class="uk-grid uk-grid-small">

                    <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                        <?php if ($bank_logo) { ?>
                            <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                        <?php } ?>
                    </div>

                    <div class="rekening uk-width-medium-3-10 bank-tabel-list-item-title" data-content="<?php echo esc_attr($rekening_titel); ?>">

                        <div class="uk-grid">
                            <div class="uk-width-1-2 uk-width-medium-1-1">
                                <?php echo $rekening_titel; ?>
                            </div>
                            <div class="uk-width-1-2 uk-visible-small">
                                <?php if ($rekening_url) { ?>
                                    <a class="uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer" href="<?php echo esc_attr($rekening_url); ?>">
                                        <?php _e('Open online', 'bank'); ?>
                                        <i class="uk-icon-chevron-right"></i>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>

                    </div>

                    <div class="totaal uk-width-medium-1-4" data-content="<?php echo esc_attr($rekening_totaal); ?>">
                        <div>
                            <span class="uk-hidden-small"><?php _e('Basisrente', 'bank'); ?></span> <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr_e('U ziet hier de basisrente die u op jaarbasis ontvangt. Bij sommige banken wordt de rente per maand of per kwartaal uitgekeerd', 'bank'); ?>"></i>: <?php echo $rekening_basisrente; ?>%
                            <span class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Basisrente', 'bank'); ?></span><br>
                            <span class="uk-hidden-small"><?php _e('Getrouwheidspremie', 'bank'); ?></span> <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr_e('Zoals de naam aangeeft, beloont deze premie enkel het geld dat strikt 12 opeenvolgende maanden op uw spaarrekening blijft. Kortom, uw trouw wordt hiermee beloond', 'bank'); ?>"></i>: <?php echo $rekening_getrouwheidspremie; ?>%
                            <span class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Getrouwheidspremie', 'bank'); ?></span>
                        </div>
                    </div>

                    <?php
                    $saldo = 20000;
                    $maanden = 30;
                    $rente = $rekening_totaal;
                    $result = $saldo + ( ( ( ( $rente * $saldo ) / 12 ) * $maanden ) / 100 );
                    ?>
                    <div class="result bank-spaartest-result uk-width-medium-3-20" data-content="<?php echo esc_attr($result); ?>">
                        <div>
                            <div class="uk-text-large">
                                € <span class="bank-spaartest-result-display">
                                    <?php echo number_format(toFloat($result), 2, ',', '.'); ?>
                                </span>
                            </div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Bedrag na afloop', 'bank'); ?></div>
                        </div>
                    </div>

                    <div class="uk-width-medium-2-10 uk-text-center">
                        <div>

                            <?php // Button ?>
                            <?php if ($rekening_url) { ?>
                                <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer" href="<?php echo esc_attr($rekening_url); ?>">
                                    <?php _e('Open online', 'bank'); ?>
                                    <i class="uk-icon-chevron-right"></i>
                                </a>
                            <?php } ?>

                            <?php // Toon details toggle ?>
                            <?php $class = $uitgelicht ? 'bank-meer-info-uitgelicht-' . $i : 'bank-meer-info-' . $i; ?>
                            <a href="#" data-uk-toggle="{ target: '.<?php echo $class; ?>' }" class="<?php echo $class; ?>">
                                <i class="uk-icon-chevron-circle-down"></i>
                                <?php _e('Toon details', 'bank'); ?>
                            </a>
                            <a href="#" data-uk-toggle="{ target: '.<?php echo $class; ?>' }" class="<?php echo $class; ?> uk-hidden">
                                <i class="uk-icon-chevron-circle-up"></i>
                                <?php _e('Verberg details', 'bank'); ?>
                            </a>

                        </div>
                    </div>

                    <?php // Meer info block ?>
                    <div class="bank-tabel-item-meerinfo-block uk-width-1-1 <?php echo $class; ?> uk-hidden">
                        <div class="uk-grid">

                            <div class="uk-width-medium-1-10"></div>
                            <div class="uk-width-medium-9-10">
                                <div class="uk-grid">

                                    <?php // Value column 1 ?>
                                    <div class="uk-width-medium-1-2">
                                        <div class="uk-grid">
                                            <?php $bank_deposito = strip_tags(bank_prijs_html($bank_deposito)); ?>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Type', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_type2; ?> <?php echo $rekening_type2_beschrijving ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_type2_beschrijving)) . '"></i>' : ''; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Bank', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_titel; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Groep', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_groep; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Land van groep', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_groep_land; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Waarborgfonds', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_waarborgfonds_land; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Waarborg deposito\'s', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_deposito ? bank_prijs_html($bank_deposito) . ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(sprintf(__('De door particulieren en bepaalde rechtspersonen gestorte bedragen vallen onder de Europese depositobeschermingsregeling ten belope van %s per persoon en per bank.', 'bank'), $bank_deposito)) . '"></i>' : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Minimum inlage', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_minimuminlage ? bank_prijs_html($rekening_minimuminlage) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Maximum inlage', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_maximuminlage ? bank_prijs_html($rekening_maximuminlage) . ' ' . $rekening_maximuminlage_per : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Online openen', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_onlineopenen ? __('Ja', 'bank') : __('Neen', 'bank'); ?></div>
                                        </div>
                                    </div>

                                    <?php // Value column 2 ?>
                                    <div class="uk-width-medium-1-2">
                                        <div class="uk-grid">
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Beheerskosten', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_beheerskosten ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_beheerskosten)) . '"></i>' : __('Neen', 'bank'); ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Fiscaliteit', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_fiscaliteit ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_fiscaliteit)) . '"></i>' : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Openen in een agentschap', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_agentschap ? __('Ja', 'bank') : __('Neen', 'bank'); ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Extra voorwaarden', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_voorwaarden ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_voorwaarden)) . '"></i>' : '-'; ?></div>
                                            <?php if ($rekening_infourl) { ?>
                                                <div class="uk-width-1-2 uk-text-bold"><a href="<?php echo esc_attr($rekening_infourl); ?>" target="_blank" rel="noopener noreferrer"><?php _e('Essentiële spaardersinformatie', 'bank'); ?></a></div>
                                                <div class="uk-width-1-2"             ><a href="<?php echo esc_attr($rekening_infourl); ?>" target="_blank" rel="noopener noreferrer"><i class="uk-icon-file-pdf-o"></i></a></div>
                                            <?php } ?>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating Moody\'s', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_moodys ? $rekening_moodys . ( $rekening_moodys_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_moodys_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating S&P', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_snp ? $rekening_snp . ( $rekening_snp_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_snp_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating Fitch', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_fitch ? $rekening_fitch . ( $rekening_fitch_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_fitch_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rentegarantie', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_rentegarantie ? __('Ja', 'bank') : __('Neen', 'bank'); ?></div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </li>

        <?php } // Foreach rekening ?>

    </ul>

</div>
