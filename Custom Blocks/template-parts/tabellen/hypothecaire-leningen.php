<?php
define('SHOW_LENEN_KOST_GELD', true);

$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::LOAN_MORTGAGE);
include( '_result-count.php' );

?>

<div class="bank-tabel-header uk-block uk-block-primary hypot">
    <div class="uk-grid uk-grid-small">
        <div class="uk-width-medium-1-10 sort" data-sort="bank">
            <?php _e('Bank', 'bank'); ?>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-3-10">
            <?php _e('Naam van de rekening', 'bank'); ?>
        </div>
        <div class="uk-width-medium-1-10">
            <?php _e('Kwotiteit', 'bank'); ?>
        </div>
        <div class="uk-width-medium-2-10">
            <?php _e('Maandelijkse aflossing per €25000', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr_e('Iedere maand lost u een stuk lening af en betaald u rente. Dit bedrag samen noemen wij uw maandlasten. De hoogte ervan hangt af van het bedrag dat u leent, hoelang u leent en de rente.', 'bank'); ?>"></i>
        </div>
        <div class="uk-width-medium-1-10 sort" data-sort="rente">
            <?php _e('Rente', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr_e('Het rentepercentage bepaalt hoeveel de lening kost. Hoe lager de rente, hoe goedkoper de lening. Sommige aanbieders baseren de rente op jouw persoonlijke en financiële situatie. De rente die je hier ziet kan hierdoor niet hetzelfde zijn als de rente die je in de offerte ziet.', 'bank'); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div>

<ul class="bank-tabel-list uk-list hypot ">

    <?php
    $mapping = [
        'keytrade bank' => 'keytrade-bank-hl',
        'bpost bank' => 'bpost-bank-hl',
        'axa' => 'axa-bank-hl',
        'nagelmackers' => 'nagelmackers-hl',
        'onesto' => 'onesto-hl',
        'argenta' => 'argenta-hl',
        'elantis-direct' => 'elantis-hl',
        'cph' => 'cph-hl',
        'kbc' => 'kbc-hl',
        'triodos bank' => 'triodos-bank-hl',
        'belfius' => 'belfius-hl',
        'crelan' => 'crelan-hl',
        'bnp paribas fortis' => 'bnp-paribas-fortis-hl',
        'fintro' => 'fintro-hl',
        'federale' => 'federale-hl',
        'ing' => 'ing-hl',
        'hellobank' => 'hellobank-hl'
    ];
    
    ?>

    <?php // Foreach lening ?>
    <?php foreach ($posts as $i => $post_id) { ?>

        <?php // Get lening post meta  ?>
        <?php $bank_id = get_post_meta($post_id, 'bank-lening-bank', true); ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $lening_titel = get_post_field('post_title', $post_id); ?>
        <?php $lening_url = get_post_meta($post_id, 'bank-lening-url', true); ?>
        <?php $lening_kwotiteit = get_post_meta($post_id, 'bank-lening-kwotiteit', true); ?>
        <?php $lening_renteduren = get_field('bank-lening-renteduur', $post_id); ?>
        <?php $rentevoet = get_post_meta($post_id, 'bank-lening-rentevoet', true); ?>
        <?php $rentevoetOrg = get_post_meta($post_id, 'bank-lening-rentevoet', true); ?>
        <?php $rentevoet = $rentevoet ? get_term_field('name', $rentevoet) : ''; ?>
        <?php $rentevoetslug = $rentevoetOrg ? get_term_field('slug', $rentevoetOrg) : ''; ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($post_id, $manualSortedPosts) ?>

        <?php // Foreach bedrag/maand ?>
        <?php foreach ($lening_renteduren as $lening_renteduur) { ?>

            <?php // Get bedrag/maand meta ?>
            <?php $renteduur = $lening_renteduur['rente-duur'] ? get_term_field('name', $lening_renteduur['rente-duur']) : ''; ?>
            <?php $maandaflos = isset($lening_renteduur['maandelijkse-aflossing-25']) ? $lening_renteduur['maandelijkse-aflossing-25'] : ''; ?>
            <?php $rente = isset($lening_renteduur['rente']) ? $lening_renteduur['rente'] : ''; ?>

            <li class="bank-tabel-list-item" data-renteduur="<?php echo esc_attr($renteduur); ?>"<?php echo $manualSortOrder ?>>
                <div class="uk-grid uk-grid-small">

                    <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                        <?php if ($bank_logo) { ?>
                            <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                        <?php } ?>
                    </div>

                    <div class="rentevoet uk-width-medium-3-10 bank-tabel-list-item-title" data-content="<?php echo esc_attr($rentevoetslug); ?>">

                        <div class="uk-grid">
                            <div class="uk-width-1-2 uk-width-medium-1-1">
                                <?php if ($lening_url) { ?>
                                    <a href="<?php echo esc_attr($lening_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo $lening_titel; ?></a><br>
                                <?php } else { ?>
                                    <?php echo $lening_titel; ?><br>
                                <?php } ?>
                                <?php echo $rentevoet; ?>
                            </div>
                            <div class="uk-width-1-2 uk-visible-small ">
                                <?php if ($lening_url) { ?>
                                    <a class="uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer"
                                    onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');" href="<?php echo esc_attr($lening_url); ?>">
                                        <?php _e('Tarieffiche', 'bank'); ?>
                                        <i class="uk-icon-chevron-right"></i>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>

                    </div>

                    <div class="uk-width-medium-1-10 leningdetailsvak">
                        <div>
                            <?php if ($lening_kwotiteit) { ?>
                                <?php echo $lening_kwotiteit; ?>
                                <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Kwotiteit', 'bank'); ?></div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="uk-width-medium-2-10 leningdetailsvak">
                        <div>
                            <?php if ($maandaflos) { ?>
                                <?php echo bank_prijs_html($maandaflos); ?>
                                <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Maandelijkse aflossing per €25000', 'bank'); ?></div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="rente uk-width-medium-1-10 leningdetailsvak" data-content="<?php echo esc_attr($rente * 100); ?>">
                        <div>
                            <?php if ($rente) { ?>
                                <div class="uk-text-large"><?php echo number_format($rente, 2, ',', ''); ?>%</div>
                                <div class="uk-visible-small bank-small-column-caption uk-text-muted"><?php _e('Rente', 'bank'); ?></div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="uk-width-medium-2-10 uk-text-center">
                        <?php if ($lening_url) { ?>
                            <a class="uk-hidden-small uk-button uk-width-1-1" target="_blank" rel="noopener noreferrer"
                            onclick="javascript:handleOutboundLinkClicks('<?=$mapping[strtolower($bank_titel)]?>');" href="<?php echo esc_attr($lening_url); ?>">
                                <?php _e('Tarieffiche', 'bank'); ?>
                                <i class="uk-icon-chevron-right"></i>
                            </a>
                        <?php } ?>
                    </div>

                </div>
            </li>

        <?php } // Foreach bedrag/maand  ?>
    <?php } // Foreach lening  ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {data: ['renteduur']},
            {name: 'rentevoet', attr: 'data-content'},
            {name: 'bank', attr: 'data-content'},
            {name: 'rente', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'rente', 'asc'); ?>
});
</script>
