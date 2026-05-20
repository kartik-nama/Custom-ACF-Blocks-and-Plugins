<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::ACCOUNT_SAVINGS_TERM);
include( '_result-count.php' );
?>

<div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10 sort" data-sort="bank">
            <?php _e('Bank', 'bank'); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-1-4">
            <?php _e('Naam van de rekening', 'bank'); ?>
        </div>
        <div class="uk-width-medium-3-20 sort" data-sort="minimum">
            <?php _e('Minimuminlage', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('Dit is het minimumtarief dat u dient in te leggen. De minimum inlage verschilt per bank.', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-3-20 sort" data-sort="bruto">
            <?php _e('Bruto rente', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('Het rendement van een kasbon wordt vaak aangeduid met de bruto interestvoet. Uw bank moet hiervan nog wel 27% roerende voorheffing van afhouden', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-3-20 sort" data-sort="netto">
            <?php _e('Netto rendement', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('Het netto rendement is de bruto interestvoet minus 27% roerende voorheffing die uw bank hiervan moet afhouden', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div>

<?php $uitgelicht = false; ?>
<ul class="bank-tabel-list uk-list">
    <?php
        $mapping = [
            'medirect bank' => 'medirect-tr',
            'rabobank.be' => 'rabo-tr',
                   
        ];
    ?>
    <?php // Foreach lening ?>
    <?php $index = 0; foreach ($posts as $i => $post_id) { ?>

        <?php // Get lening post meta ?>
        <?php $bank_id = get_post_meta($post_id, 'bank-rekening-bank', true); ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $rekening_titel = get_post_field('post_title', $post_id); ?>
        <?php $rekening_url = get_post_meta($post_id, 'bank-rekening-url', true); ?>

        <?php // Meer info ?>
        <?php $kapitalisatie = get_post_meta($post_id, 'bank-rekening-kapitalisatie', true); ?>
        <?php $rekening_type2_id = get_post_meta($post_id, 'bank-rekening-type', true); ?>
        <?php $rekening_type2 = $rekening_type2_id ? get_term_field('name', $rekening_type2_id) : ''; ?>
        <?php $rekening_type2_beschrijving = $rekening_type2 ? term_description($rekening_type2_id, 'bank-rekening-type') : ''; ?>
        <?php $bank_groep = get_post_meta($bank_id, 'bank-bank-groep', true); ?>
        <?php $bank_groep_land = get_post_meta($bank_id, 'bank-bank-groep-land', true) ?>
        <?php $bank_groep_land = $bank_groep_land ? get_term_field('name', $bank_groep_land) : ''; ?>
        <?php $bank_waarborgfonds_land = get_post_meta($bank_id, 'bank-bank-waarborgfonds-land', true) ?>
        <?php $bank_waarborgfonds_land = $bank_waarborgfonds_land ? get_term_field('name', $bank_waarborgfonds_land) : ''; ?>
        <?php $bank_deposito = get_post_meta($bank_id, 'bank-waarborg-depositos', true); ?>
        <?php $rekening_minimuminlage = get_post_meta($post_id, 'bank-rekening-minimuminlage', true); ?>
        <?php $rekening_fiscaliteit = get_post_meta($post_id, 'bank-rekening-fiscaliteit', true); ?>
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

        <?php $rekening_termijnen = get_field('bank-rekening-langetermijn', $post_id); ?>
        <?php $rekening_termijnen = is_array($rekening_termijnen) ? $rekening_termijnen : array(); ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

        <?php foreach ($rekening_termijnen as $rekening_termijn) { ?>

            <?php $duur = $rekening_termijn['termijn-duur']; ?>
            <?php $duur = $duur ? get_term_field('name', $duur) : ''; ?>
            <li class="bank-tabel-list-item" data-termijn-duur="<?php echo esc_attr($duur); ?>"<?php echo $manualSortOrder ?>>
                <div class="uk-grid uk-grid-small">

                    <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                        <?php if ($bank_logo) { ?>
                            <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                        <?php } ?>
                    </div>

                    <div class="uk-width-medium-1-4 bank-tabel-list-item-title">
                        <?php if ($rekening_url) { ?>
                            <a target="_blank" rel="noopener noreferrer"
                            onclick="<?php echo $rekening_url ? "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $bank_titel . "','position': 'Mid " . ($index + 1) ."'}, '" . $rekening_url . "');" : 'javascript:void(0)' ?>">
                                <?php echo $rekening_titel; ?>
                            </a>
                        <?php } else { ?>
                            <div>
                                <?php echo $rekening_titel; ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="minimum uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_minimuminlage); ?>">
                        <?php if ($rekening_minimuminlage) { ?>
                            <div class="mw-70px"><?php echo bank_prijs_html($rekening_minimuminlage); ?></div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted css-fix-1"><?php _e('Minimuminlage', 'bank'); ?></div>
                        <?php } ?>
                    </div>

                    <div class="bruto uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_termijn['bruto']); ?>">
                        <?php if ($rekening_termijn['bruto']) { ?>
                            <div class="mw-70px"><?php echo $rekening_termijn['bruto']; ?>%</div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted css-fix-1"><?php _e('Bruto rente', 'bank'); ?></div>
                        <?php } ?>
                    </div>

                    <div class="netto uk-width-medium-3-20" data-content="<?php echo esc_attr($rekening_termijn['netto']); ?>">
                        <?php if ($rekening_termijn['netto']) { ?>
                            <div class="uk-text-large mw-70px" style="display:inline-block;"><?php echo $rekening_termijn['netto']; ?>%</div>
                            <div class="uk-visible-small bank-small-column-caption uk-text-muted css-fix-1"><?php _e('Netto rendement', 'bank'); ?></div>
                        <?php } ?>
                    </div>

                    <div class="uk-width-medium-2-10 uk-text-center mark-display-table">

                        <?php if ($rekening_url) { ?>
                            <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer"
                            onclick="<?php echo $rekening_url ? "javascript:dataLayerOutbound({'event': 'track_outbound click to advertiser', 'advertiser': '" . $bank_titel . "','position': 'Mid " . ($index + 1) ."'}, '" . $rekening_url . "');" : 'javascript:void(0)' ?>">
                            <?php _e('Ga verder', 'bank'); ?></a>
                        <?php }


                        // Toon details toggle 
                        ?>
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

        <?php // Meer info block  ?>
                    <div class="bank-tabel-item-meerinfo-block uk-width-1-1 <?php echo $class; ?> uk-hidden">
                        <div class="uk-grid">

                            <div class="uk-width-medium-1-10"></div>
                            <div class="uk-width-medium-8-10 homepage-mobile">
                                <div class="uk-grid">

        <?php // Value column 1  ?>
                                    <div class="uk-width-medium-1-2 homepage-mobile">
                                        <div class="uk-grid">
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Type', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_type2; ?> <?php echo $rekening_type2_beschrijving ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_type2_beschrijving)) . '"></i>' : ''; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Kapitalisatie', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $kapitalisatie ? __('Ja', 'bank') : __('Neen', 'bank'); ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Bank', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_titel; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Groep', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_groep; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Land van groep', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_groep_land; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Minimum inlage', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_minimuminlage ? bank_prijs_html($rekening_minimuminlage) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Fiscaliteit', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_fiscaliteit ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_fiscaliteit)) . '"></i>' : '-'; ?></div>
                                        </div>
                                    </div>

        <?php // Value column 2  ?>
                                    <div class="uk-width-medium-1-2 homepage-mobile">
                                        <div class="uk-grid">
                                            <?php $bank_depositos = strip_tags( bank_prijs_html( $bank_deposito ) ); ?>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Waarborgfonds', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_waarborgfonds_land; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Waarborg deposito\'s', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $bank_deposito ? bank_prijs_html($bank_deposito) . ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(sprintf(__('De door particulieren en bepaalde rechtspersonen gestorte bedragen vallen onder de Europese depositobeschermingsregeling ten belope van %s per persoon en per bank.', 'bank'), $bank_depositos)) . '"></i>' : '-'; ?></div>
                                            <?php /* if ( $rekening_infourl ) { ?>
                                              <div class="uk-width-1-2 uk-text-bold"><a href="<?php echo esc_attr( $rekening_infourl ); ?>" target="_blank" rel="noopener noreferrer"><?php _e( 'Essentiële spaardersinformatie', 'bankshopper' ); ?></a></div>
                                              <div class="uk-width-1-2"             ><a href="<?php echo esc_attr( $rekening_infourl ); ?>" target="_blank" rel="noopener noreferrer"><i class="uk-icon-file-pdf-o"></i></a></div>
                                              <?php } */ ?>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating Moody\'s', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_moodys ? $rekening_moodys . ( $rekening_moodys_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_moodys_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating S&P', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_snp ? $rekening_snp . ( $rekening_snp_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_snp_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Rating Fitch', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_fitch ? $rekening_fitch . ( $rekening_fitch_beschrijving ? ' <i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_fitch_beschrijving)) . '"></i>' : '' ) : '-'; ?></div>
                                            <div class="uk-width-1-2 uk-text-bold"><?php _e('Extra voorwaarden', 'bank'); ?></div>
                                            <div class="uk-width-1-2"             ><?php echo $rekening_voorwaarden ? '<i class="uk-icon-question-circle bs_tooltip" data-content="' . esc_attr(strip_tags($rekening_voorwaarden)) . '"></i>' : '-'; ?></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="uk-width-medium-1-10"></div>

                        </div>
                    </div>

                </div>
            </li>

        <?php } // Foreach termijn  ?>

<?php $index++; } // Foreach rekening  ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {data: ['termijn-duur']},
            {name: 'bank', attr: 'data-content'},
            {name: 'minimum', attr: 'data-content'},
            {name: 'bruto', attr: 'data-content'},
            {name: 'netto', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'netto', 'desc'); ?>
});
</script>
