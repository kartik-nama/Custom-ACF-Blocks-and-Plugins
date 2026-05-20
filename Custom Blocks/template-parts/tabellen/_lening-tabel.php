<?php
define('SHOW_LENEN_KOST_GELD', true);

// Result count

//  $tabel = get_post_meta($post_id, 'bank-tabel', true);
?>

<!-- <div class="bank-tabel-header uk-block uk-block-primary">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10 sort" data-sort="bank">
            <?php _e('Bank', 'bank'); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-1-4">
            <?php _e('Naam van rekening', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10">
            <?php _e('Maandelijkse aflossing', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip"
                data-content="<?php echo esc_attr_e('Iedere maand lost u een stuk lening af en betaald u rente. Dit bedrag samen noemen wij uw maandlasten. De hoogte ervan hangt af van het bedrag dat u leent, hoelang u leent en de rente.', 'bank'); ?>"></i>
        </div>
        <div class="uk-width-medium-3-20 totinterest">
            <?php _e('Totale interest', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip"
                data-content="<?php echo esc_attr_e('Het bedrag dat u hier ziet staan is het totale bedrag dat u aan rente betaald over de lening die u afsluit. Daarbij zijn we ervan uitgegaan dat u elke maand hetzelfde bedrag aflos', 'bank'); ?>"></i>
        </div>
        <div class="uk-width-medium-3-20 sort" data-sort="rente">
            <?php _e('Rente (JKP)', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip"
                data-content="<?php echo esc_attr_e('Het rentepercentage bepaalt hoeveel de lening kost. Hoe lager de rente, hoe goedkoper de lening. Sommige aanbieders baseren de rente op jouw persoonlijke en financiële situatie. De rente die je hier ziet kan hierdoor niet hetzelfde zijn als de rente die je in de offerte ziet.', 'bank'); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-3-20"></div>
    </div>
</div> -->


<?php
if (isset($type) && $type == 'PERSONAL_LOAN') {
    $mapping = [
        'kbc' => 'kbc-pl',
        'cetelem' => 'cetelem-pl',
        'dhb bank' => 'dhb-bank-pl',
        'buy way' => 'buyway-pl',
        'mozzeno' => 'mozzeno-pl',
        'Beobank' => 'beobank-pl',
        'bpost bank' => 'bpost-bank-pl',
        'astuce crédit' => 'astuce-crédit-pl',
        'cofidis' => 'cofidis-pl',
        'credafin' => 'credafin-pl',
        'finday' => 'finday-pl',
        'creditpolis.be' => 'creditpolis-pl'
    ];
}

if (isset($type) && $type == 'LOAN_COMBINE') {
    $mapping = [
        'dhb bank' => 'dhb-bank-svl',
        'astuce crédit' => 'astuce-crédit-svl',
        'credafin' => 'credafin-svl',
        'creditpolis.be' => 'creditpolis-svl',
        'auxifina.be' => 'auxifina-svl',
        'beobank' => 'beobank-svl',
        'mozzeno' => 'mozzeno-svl'
    ];
}

if (isset($type) && $type == 'LOAN_RENOVATION') {
    $mapping = [
        'astuce crédit' => 'astuce-crédit-rl',
        'credafin' => 'credafin-rl',
        'kbc' => 'kbc-rl',
        'mozzeno' => 'mozzeno-rl',
        'bpost bank' => 'bpost-bank-rl',
        'argenta' => 'argenta-rl',
        'cetelem' => 'cetelem-rl',
        'ing' => 'ing-rl',
    ];
}

if (isset($type) && $type == 'LOAN_CAR') {
    $mapping = [
        'astuce crédit' => 'astuce-crédit-al',
        'kbc' => 'kbc-al',
        'mozzeno' => 'mozzeno-al',
        'bpost bank' => 'bpost-bank-al',
        'cetelem' => 'cetelem-al',
        'ing' => 'ing-al',
        'creditpolis.be' => 'creditpolis-al',
        'beobank' => 'beobank-al',
        'cofidis' => 'cofidis-al',
    ];
}

if (isset($type) && $type == 'LOAN_GREEN') {
    $mapping = [
        'kbc' => 'kbc-gl',
        'bpost bank' => 'bpost-bank-gl',
        'cetelem' => 'cetelem-gl',
        'ing' => 'ing-gl',
        'beobank' => 'beobank-gl',
        'argenta' => 'argenta-gl',
    ];
}

?>
<div class="container ">
    <div class="finalo">
        <div class="finalo_grid ">
            <div class="bank-filter-group">
                    
                <?php
               
                 get_template_part('template-parts/tabel-filters/' . $tabel,NULL,array(
                    'tabel'=>$tabel,
                    'post_id'=>$post_id,
                    'defalut'=>$defalut
                    
                )); ?>


            </div>
            <div class="bank-tabel-list uk-list finalo ">
                <?php
                //die(json_encode($posts));
                ?>
                <?php foreach ($posts as $i => $post_id) { ?>
                <?php
                    // Get original post for bank-lening-bedragen field, to simplify editing

                    $original_post_id = $post_id;
                    // 
                    ?>

                <?php // Get lening post meta 
                    ?>
                <?php $bank_id = get_post_meta($post_id, 'bank-lening-bank', true); ?>
                <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
                <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
                <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
                <?php $lening_titel = get_post_field('post_title', $post_id); ?>
                <?php $lening_url = get_post_meta($post_id, 'bank-lening-url', true); ?>
                <?php $lening_bedragen = get_field('bank-lening-bedragen', $original_post_id); ?>
                <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

                <?php // Foreach bedrag/maand    
                    ?>
                <?php foreach ($lening_bedragen as $i => $lening_bedrag) { ?>

                <?php // Get bedrag/maand meta    
                        ?>
                <?php $bedragmaand = $lening_bedrag['bedrag-maand'] ? get_term_field('name', $lening_bedrag['bedrag-maand']) : ''; ?>
                <?php $maandaflos = isset($lening_bedrag['maandelijkse-aflossing']) ? $lening_bedrag['maandelijkse-aflossing'] : ''; ?>
                <?php $totaleint = isset($lening_bedrag['totale-interest']) ? $lening_bedrag['totale-interest'] : ''; ?>
                <?php $rente = isset($lening_bedrag['rente']) ? $lening_bedrag['rente'] : ''; ?>

                <div class="bank-tabel-list-item finalo1_rates bank-tabel-list-item<?= $post_id ?> opacity-0"
                    data-bedragmaand="<?php echo esc_attr($bedragmaand); ?>" <?php echo $manualSortOrder ?>>
                    <div class=" top-deal-holder uk-grid uk-grid-small">
                        <div class="finalo_boxs credit_card_data_list">
                            <div class="numbering">0</div>
                            <div class="header-row">
                                <div class="company_logo mobile" data-content="<?php echo esc_attr($bank_titel); ?>">
                                    <span>
                                        <?php if ($bank_logo) : ?>
                                        <?php if ($i < 3) : ?>
                                        <img src="<?php echo esc_attr($bank_logo); ?>"
                                            alt="<?php echo esc_attr($bank_titel); ?>"
                                            title="<?php echo esc_attr($bank_titel); ?>">
                                        <?php else : ?>
                                        <img loading="lazy" src="<?php echo esc_attr($bank_logo); ?>"
                                            alt="<?php echo esc_attr($bank_titel); ?>"
                                            title="<?php echo esc_attr($bank_titel); ?>">
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="company_name"> 
                                    <?= $bank_titel ?>
                                </div>

                            </div>

                            <div class="toprow desktop">
                                <div class="company_logo bank desktop"
                                    data-content="<?php echo esc_attr($bank_titel); ?>"><span>
                                        <?php if ($bank_logo) : ?>
                                        <?php if ($i < 3) : ?>
                                        <img src="<?php echo esc_attr($bank_logo); ?>"
                                            alt="<?php echo esc_attr($bank_titel); ?>"
                                            title="<?php echo esc_attr($bank_titel); ?>">
                                        <?php else : ?>
                                        <img loading="lazy" src="<?php echo esc_attr($bank_logo); ?>"
                                            alt="<?php echo esc_attr($bank_titel); ?>"
                                            title="<?php echo esc_attr($bank_titel); ?>">
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </span></div>
                                <div class="company_details d-flex  payment desktop ">
                                    <div class="company_details_inner payment desktop">Maandelijkse aflossing<br><b>
                                            <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">
                                                <div class="uk-text-large">
                                                    <?php if ($maandaflos) { ?>
                                                    <?php echo bank_prijs_html($maandaflos); ?>
                                                    <?php } ?>
                                                </div>
                                                <div class="uk-visible-small bank-small-column-caption uk-text-muted">
                                                </div>
                                            </div>
                                        </b></div>

                                    <div class="company_details_inner payment desktop">
                                        Totale interest<br><b><span class="uk-text-nowrap">
                                                <?php if ($totaleint) { ?>
                                                <?php echo bank_prijs_html($totaleint); ?>
                                                <?php } ?>
                                            </span></b>
                                    </div>

                                    <div class="company_details_inner payment desktop">Rente (JKP)<br><b>
                                            <div class="uk-width-medium-3-20 uk-text-center uk-text-left-small">

                                                <div class="rente uk-width-medium-3-20 uk-text-large"
                                                    data-content="<?php echo esc_attr($rente * 100); ?>">
                                                    <?php if ($rente) { ?>
                                                    <div class="uk-text-large">
                                                        <?php echo number_format($rente, 2, ',', ''); ?>%</div>
                                                    <?php } ?>
                                                </div>
                                                <div class="uk-visible-small bank-small-column-caption uk-text-muted">
                                                </div>
                                            </div>
                                        </b>
                                    </div>

                                </div>
                                <div class="holder">
                                    <div class="company_apply">
                                        <div class="uk-width-medium-3-20 uk-text-center offerte-btn">
                                            <?php if ($lening_url) { ?>
                                            <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank"
                                                rel="noopener noreferrer"
                                                onclick="javascript:handleOutboundLinkClicks('<?= $mapping[strtolower($bank_titel)] ?>');"
                                                href="<?php echo esc_attr($lening_url); ?>">
                                                <?php _e('Gratis offerte', 'bank'); ?>
                                                <i class="uk-icon-chevron-right"></i>
                                            </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php } // Foreach bedrag/maand     
                    ?>
                <?php } // Foreach lening  
                ?>
            </div>
        </div>
    </div>
</div>




<script>
window.addEventListener('load', function(event) {
    jQuery(function() {

        window.list = new List('listjs', {
            listClass: 'uk-list',
            valueNames: [{
                    data: ['bedragmaand']
                },
                {
                    name: 'bank',
                    attr: 'data-content'
                },
                {
                    name: 'rente',
                    attr: 'data-content'
                }
            ]
        });
        $(".bank-tabel-list-item").removeClass("opacity-0");
        
        <?php bs_list_sort('list', 'rente', 'asc'); ?>
    });
})
</script>