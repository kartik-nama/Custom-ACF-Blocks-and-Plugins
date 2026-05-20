<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::BANK_BIC);
$tabel = get_post_meta(get_the_ID(), 'bank-tabel', true);


$check = '<svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 7L6.5 11.5L14 2.5" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>';
$cross =  '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7 8.16634L2.52852 12.2497C2.36122 12.4025 2.14829 12.4788 1.88973 12.4788C1.63118 12.4788 1.41825 12.4025 1.25095 12.2497C1.08365 12.0969 1 11.9025 1 11.6663C1 11.4302 1.08365 11.2358 1.25095 11.083L5.72243 6.99967L1.25095 2.91634C1.08365 2.76356 1 2.56912 1 2.33301C1 2.0969 1.08365 1.90245 1.25095 1.74967C1.41825 1.5969 1.63118 1.52051 1.88973 1.52051C2.14829 1.52051 2.36122 1.5969 2.52852 1.74967L7 5.83301L11.4715 1.74967C11.6388 1.5969 11.8517 1.52051 12.1103 1.52051C12.3688 1.52051 12.5817 1.5969 12.749 1.74967C12.9163 1.90245 13 2.0969 13 2.33301C13 2.56912 12.9163 2.76356 12.749 2.91634L8.27757 6.99967L12.749 11.083C12.9163 11.2358 13 11.4302 13 11.6663C13 11.9025 12.9163 12.0969 12.749 12.2497C12.5817 12.4025 12.3688 12.4788 12.1103 12.4788C11.8517 12.4788 11.6388 12.4025 11.4715 12.2497L7 8.16634Z" fill="#DF2A4A" stroke="#DF2A4A" stroke-width="1.5"></path>
</svg>';
?>
<div class="container ">
    <div class="finalo">
        <div class="finalo_grid ">

            <div class="bank-filter-group">
                <?php get_template_part('template-parts/tabel-filters/' . $tabel); ?>
                <?php // json_encode($posts) ?>
            </div>
            <div class="bank-tabel-list uk-list finalo ">
      
                <?php // Foreach bank 
                ?>
                <?php foreach ($posts as $i => $bank_id) { ?>
                    <?php // Get bank post meta 
                    $bankurl = get_post_meta($bank_id, 'bank-bank-url', true);
                    ?>
                    <?php $bank_titel = get_post_field('post_title', $bank_id); ?>
                    <?php $bank_logo = wp_get_attachment_image_src(get_post_thumbnail_id($bank_id), 'thumbnail-not-cropped'); ?>
                    <?php $bank_logo = is_array($bank_logo) ? $bank_logo[0] : false; ?>
                    <?php $bank_bic = get_post_meta($bank_id, 'bank-bank-bic', true); ?>
                    <?php $manualSortOrder = bs_get_manual_sort_order($bank_id, $manualSortedPosts) ?>
                    <!-- <div class="bank-tabel-list-item finalo1_rates" <?php echo $manualSortOrder ?>>
                        <div class="uk-grid uk-grid-small">

                            <div class="bank uk-width-medium-1-10" data-content="<?php echo esc_attr($bank_titel); ?>">
                                <?php if ($bank_logo) { ?>
                                    <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                                <?php } ?>
                            </div>

                            <div class="uk-width-medium-3-10">
                                <div>
                                    <?php echo $bank_titel; ?>
                                </div>
                            </div>

                            <div class="uk-width-medium-6-10">
                                <div>
                                    <?php echo sprintf(__('BIC : &nbsp; &nbsp; %s', 'bank'), $bank_bic); ?>
                                </div>
                            </div>

                        </div>
                    </div> -->
                    <div class="bank-tabel-list-item finalo1_rates bank_card_list" <?php echo $manualSortOrder ?>>

                        <div class="top-deal-holder">
                            <!-- <div class="top-deal-title">Top deal</div> -->
                            <div class="finalo_boxs credit_card_data_list">
                                <div class="numbering">1</div>
                                <div class="header-row mobile">
                                    <div class="company_logo mobile" data-content="<?= $bank_titel; ?>"><span><?php if ($bank_logo) { ?>
                                                <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                                            <?php } ?>
                                        </span></div>
                                    <div class="company_name"> <?php echo $bank_titel; ?> </div>

                                </div>

                                <div class="toprow bank_detail">

                                    <div class="company_logo bank desktop" data-content="<?php echo esc_attr($bank_titel); ?>"><span>
                                            <?php if ($bank_logo) { ?>
                                                <img src="<?php echo esc_attr($bank_logo); ?>" alt="<?php echo esc_attr($bank_titel); ?>" title="<?php echo esc_attr($bank_titel); ?>">
                                            <?php } ?>
                                        </span>
                                    </div>
                                    <div class="company_name desktop"> <?php echo $bank_titel; ?> </div>

                                    <div class="company_details d-flex  payment  ">

                                        <div class="company_details_inner payment ">
                                            <b><span class="uk-text-nowrap"> <?php echo sprintf(__('BIC : &nbsp; &nbsp; %s', 'bank'), $bank_bic); ?></span></b>
                                        </div>
                                    </div>
                                    <div class="holder">
                                        <div class="company_apply"><a href="<?= $bankurl ?>"> Bekijk bank</a></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                <?php } // Foreach bank 
                ?>


            </div>
        </div>
    </div>

</div>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        jQuery(function() {
            window.list = new List('listjs', {
                listClass: 'uk-list',
                valueNames: [{
                    name: 'bank',
                    attr: 'data-content'
                }]
            });

            <?php bs_list_sort('list', 'bank', 'asc'); ?>
        });
    })
</script>