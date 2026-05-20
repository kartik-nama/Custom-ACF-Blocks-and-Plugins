<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::BANK_RATING);
include( '_result-count.php' );
?>

<div class="bank-tabel-header bank-rating-padding-left uk-block uk-block-primary">
    <!-- <div class="uk-grid"> -->
    <!-- <div class="uk-width-1-1"> -->
    <?php _e('Bank', 'bank'); ?>
    <!-- </div> -->
    <!-- </div> -->
</div>

<ul class="bank-tabel-list uk-list">

    <?php // Foreach bank ?>
    <?php foreach ($posts as $i => $bank_id) { ?>

        <?php // Get bank post meta ?>
        <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
        <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
        <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
        <?php $bank_url = get_post_meta($bank_id, 'bank-bank-url', true); ?>
        <?php $bank_description = get_post_field('post_content', $bank_id); ?>

        <?php $bank_waarborgfonds = get_post_meta($bank_id, 'bank-bank-waarborgfonds-land', true); ?>
        <?php $bank_waarborgfonds = $bank_waarborgfonds ? get_term_field('name', $bank_waarborgfonds) : '-'; ?>
        <?php $bank_depositos = get_post_meta($bank_id, 'bank-waarborg-depositos', true); ?>
        <?php $bank_depositos = $bank_depositos ? bank_prijs_html($bank_depositos) : '-'; ?>
        <?php $bank_effecten = get_post_meta($bank_id, 'bank-waarborg-effecten', true); ?>
        <?php $bank_effecten = $bank_effecten ? bank_prijs_html($bank_effecten) : '-'; ?>
        <?php $bank_groep = get_post_meta($bank_id, 'bank-bank-groep', true); ?>
        <?php $bank_groep = $bank_groep ? $bank_groep : '-'; ?>
        <?php $bank_groep_land_id = get_post_meta($bank_id, 'bank-bank-groep-land', true); ?>
        <?php $bank_groep_land = $bank_groep_land_id ? get_term_field('name', $bank_groep_land_id) : '-'; ?>
        <?php $bank_moodys_id = get_post_meta($bank_id, 'bank-bank-rating-moodys', true); ?>
        <?php $bank_moodys = $bank_moodys_id ? get_term_field('name', $bank_moodys_id) : '-'; ?>
        <?php $bank_snp_id = get_post_meta($bank_id, 'bank-bank-rating-snp', true); ?>
        <?php $bank_snp = $bank_snp_id ? get_term_field('name', $bank_snp_id) : '-'; ?>
        <?php $bank_fitch_id = get_post_meta($bank_id, 'bank-bank-rating-fitch', true); ?>
        <?php $bank_fitch = $bank_fitch_id ? get_term_field('name', $bank_fitch_id) : '-'; ?>

        <?php $moodys_color = get_field('bank-rating-kleur', 'bank-rating-moodys_' . $bank_moodys_id); ?>
        <?php $moodys_order = $bank_moodys_id; //todo ?>
        <?php $moodys_description = $bank_moodys_id ? term_description($bank_moodys_id, 'bank-rating-moodys') : false; ?>
        <?php $snp_color = get_field('bank-rating-kleur', 'bank-rating-snp_' . $bank_snp_id); ?>
        <?php $snp_order = $bank_snp_id; //todo ?>
        <?php $snp_description = $bank_snp_id ? term_description($bank_snp_id, 'bank-rating-snp') : false; ?>
        <?php $fitch_color = get_field('bank-rating-kleur', 'bank-rating-fitch_' . $bank_fitch_id); ?>
        <?php $fitch_order = $bank_fitch_id; //todo ?>
        <?php $fitch_description = $bank_fitch_id ? term_description($bank_fitch_id, 'bank-rating-fitch') : false; ?>
        <?php $manualSortOrder = bs_get_manual_sort_order($bank_id, $manualSortedPosts) ?>
        <li class="bank-tabel-list-item bank-rating-padding-left uk-position-relative" data-moodys="<?php echo esc_attr($moodys_order); ?>" data-snp="<?php echo esc_attr($snp_order); ?>" data-fitch="<?php echo esc_attr($fitch_order); ?>"<?php echo $manualSortOrder ?>>

            <div class="rating-kleur rating-kleur--moodys" style="background-color: <?php echo esc_attr($moodys_color); ?>"></div>
            <div class="rating-kleur rating-kleur--snp" style="background-color: <?php echo esc_attr($snp_color); ?>"></div>
            <div class="rating-kleur rating-kleur--fitch" style="background-color: <?php echo esc_attr($fitch_color); ?>"></div>

            <div class="uk-grid">

                <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                    <?php if ($bank_logo) { ?>
                        <?php if ($bank_url) { ?>
                            <a href="<?php echo esc_attr($bank_url); ?>" target="_blank" rel="noopener noreferrer">
                            <?php } ?>
                            <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                            <?php if ($bank_url) { ?>
                            </a>
                        <?php } ?>
                    <?php } ?>
                </div>

                <div class="uk-width-medium-2-10">
                    <?php if ($bank_url) { ?>
                        <a href="<?php echo esc_attr($bank_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo $bank_titel; ?></a>
                    <?php } else { ?>
                        <div>
                            <?php echo $bank_titel; ?>
                        </div>
                    <?php } ?>
                </div>

                <div class="uk-width-medium-4-10 uk-text-muted">
                    <div>
                        <?php echo apply_filters('the_content', $bank_description); ?>
                    </div>
                </div>

                <div class="uk-width-medium-3-10">
                    <div>

                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Waarborgfonds', 'bank') . ':</strong> ';
                        echo $bank_waarborgfonds; ?></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Waarborg deposito\'s', 'bank') . ':</strong> ';
                        echo $bank_depositos; ?> <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(sprintf(__('De door particulieren en bepaalde rechtspersonen gestorte bedragen vallen onder de Europese depositobeschermingsregeling ten belope van %s per persoon en per bank.', 'bank'), strip_tags($bank_depositos))); ?>"></i></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Waarborg effecten', 'bank') . ':</strong> ';
                        echo $bank_effecten; ?> <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(sprintf(__('Indien een bank of beursvennootschap failliet gaat, dan blijven de effecten die u er op een effectenrekening hebt staan buiten het faillissement. Enkel bij fraude of administratieve fouten kan het gebeuren dat u bepaalde effecten niet recupereert. In dat geval voorziet het beschermingssysteem een tegemoetkoming van maximaal %s per klant.', 'bank'), strip_tags($bank_effecten))); ?>"></i></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Groep', 'bank') . ':</strong> ';
                        echo $bank_groep; ?></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Land van groep', 'bank') . ':</strong> ';
                        echo $bank_groep_land; ?></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Rating Moody\'s', 'bank') . ':</strong> ';
                        echo $bank_moodys; ?> <?php if ($moodys_description) { ?><i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(strip_tags($moodys_description)); ?>"></i><?php } ?></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Rating S&P', 'bank') . ':</strong> ';
                        echo $bank_snp; ?> <?php if ($snp_description) { ?><i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(strip_tags($snp_description)); ?>"></i><?php } ?></span><br>
                        <i class="uk-icon-arrow-right uk-text-primary"></i>
                        <span class="uk-text-muted"><?php echo '<strong>' . __('Rating Fitch', 'bank') . ':</strong> ';
                        echo $bank_fitch; ?> <?php if ($fitch_description) { ?><i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(strip_tags($fitch_description)); ?>"></i><?php } ?></span>

                    </div>
                </div>

            </div>
        </li>

<?php } // Foreach bank  ?>

</ul>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {name: 'bank', attr: 'data-content'},
            {name: 'moodys', data: ['moodys']},
            {name: 'snp', data: ['snp']},
            {name: 'fitch', data: ['fitch']}
        ]
    });
    
    <?php bs_list_sort('list', 'bank', 'asc'); ?>
});
</script>
