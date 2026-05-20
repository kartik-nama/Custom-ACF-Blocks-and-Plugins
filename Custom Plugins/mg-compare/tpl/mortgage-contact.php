<?php
$plugin_dir = WP_PLUGIN_DIR . '/mg-compare/';
$plugin_dir_url = plugin_dir_url(__DIR__); ?>

<section class="category-single-banner">
    <div class="container">
        <div class="breadcrumbs">
            breadcrumbs
        </div>
        <h1 class="h2 title"><?php echo _e('Vraag in één keer 3 offertes aan', 'bankshopper'); ?></h1>
    </div>
</section>

<div class="mortgage_form">
<?php
include($plugin_dir . 'template-parts/mortgage_step1.php');
include($plugin_dir . 'template-parts/mortgage_step2.php');
include($plugin_dir . 'template-parts/mortgage_step3.php');
include($plugin_dir . 'template-parts/mortgage_thank_you.php');
?>
</div>