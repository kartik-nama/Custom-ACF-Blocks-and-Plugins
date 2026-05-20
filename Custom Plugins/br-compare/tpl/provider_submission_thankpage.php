<?php
if( isset($_GET['uid']) AND preg_match('/^[0-9a-f]{8}$/', $_GET['uid'] ) ){
    global $wpdb;

	$uid = $result = $mailed = '';

	$query = "SELECT * FROM `{$wpdb->prefix}broker_providers_submissions` WHERE `hash`='{$_GET['uid']}' LIMIT 1";
	$result = $wpdb->get_results($query, ARRAY_A)[0];

	$uid = $result['hash'];
	$mailed = $result['mailed'];
	$lang = $result['lang'];

	//$tip = $mailed==='1' ? '<h1 style="color:darkred; background: rgba(139,0,0,.3); border: rgba(139,0,0,.6) 1px solid; font-size: 1.5rem; text-align: center; ">You have already submitted this form!</h1>' : null;
	$tip = null;

}
?>
<div class="wrapper-page-content">
	<div class="uk-container uk-container-center container-page-content">
		<div class="uk-grid">
			<div class="uk-width-medium-7-10 page-content">
				<div class="page-content-inner br-wrapper-ty"><?=$tip?>
					<h2><?php _e('Bedankt voor je aanvraag!', 'bankshopper') ?></h2>
					<hr>
					<p><?php _e('Wij hebben je vrijblijvende aanvraag ontvangen. Onze bevestigingsmail is onderweg naar', 'bankshopper') ?>
                        <a href="mailto:<?=$result['email']?>"><?=$result['email']?></a>
                    </p>
					<hr>
					<h2><?php _e('Wat gebeurt er nu?', 'bankshopper') ?></h2>
					<ol>
						<li><?php _e('Binnen enkele ogenblikken ontvang je de aangevraagde brochures per e-mail.', 'bankshopper'); ?></li>
						<br>
						<li><?php _e('Het aanvragen van brochures is kosteloos en geheel vrijblijvend.', 'bankshopper'); ?></li>
						<br>
						<li><?php _e('Je kan zelf kiezen bij welke aanbieder je een rekening wilt openen. Dit kan bij één of meerdere aanbieders, of geen enkele aanbieder.', 'bankshopper'); ?></li>
						<br>
						<li><?php _e('Nadat je een keuze hebt gemaakt, kun je direct online een rekening openen.', 'bankshopper'); ?></li>
					</ol>
					<p><?php _e('Veel succes met de broker van je keuze!', 'bankshopper') ?></p>
					<hr>
					<h3><?php _e('Heb je vragen over deze informatie?', 'bankshopper') ?></h3>
					<p><?php _e('Bankshopper helpt je graag persoonlijk verder. Stel je vraag door deze mail te beantwoorden.', 'bankshopper') ?></p>
					<div class="follow-block">
						<span><?php _e('Volg Bankshopper', 'bankshopper') ?></span>
						<a class="follow_twitter" href="https://twitter.com/bankshopperbe" target="_blank">
							<img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/twitter.svg" alt="Twitter Logo">
							Twitter
						</a>
						<a class="follow_facebook" href="https://www.facebook.com/Bankshopper.be/" target="_blank">
							<img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/facebook.svg" alt="Facebook Logo">
							Facebook
						</a>
					</div>
				</div>
			</div>
			<div class="uk-width-medium-3-10 page-sidebar">
				<!-- <div class="sidebar-advantages">
                    <h2><?php _e('Voordelen', 'bankshopper'); ?>
                        <span><?php _e('Bankshopper', 'bankshopper'); ?></span></h2>
                    <hr>
                    <ul>
                        <li><?php _e('Volledig onafhankelijk', 'bankshopper'); ?></li>
                        <li><?php _e('Maandelijks', 'bankshopper'); ?>
                            87.933 <?php _e('bezoekers', 'bankshopper'); ?></li>
                        <li><?php _e('Beoordeeld met een', 'bankshopper'); ?> <strong>9.5/10</strong></li>
                        <li><?php _e('Dagelijkse update rentestanden', 'bankshopper'); ?></li>
                        <li><?php _e('Compleet overzicht van alle aanbieders', 'bankshopper'); ?></li>
                    </ul>
                </div> -->
				<div class="sidebar-reviews" style="margin-top: 0px;">
					<img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/kiyoh.png" alt="">
					<span>
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/full.svg" alt="">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/half.svg" alt="">
                    </span>
					<p class="sidebar-review-text"><?php _e('Wij scoren een', 'bankshopper'); ?> <span>9.5</span>/10</p>
					<hr>
					<p class="sidebar-quote">"<?php _e('Bankshopper geeft de mogelijkheid om verschillende brokers te vergelijken, zodat ik de beste keuze kon maken', 'bankshopper'); ?>..."</p>
					<p class="sidebar-quote-author">- Niels <?php _e('uit', 'bankshopper') ?> Brugge</p>
				</div>
				<?php get_template_part('template-parts/components/sidebar-help'); ?>
				<!-- <div class="sidebar-links">
                    <h3><?php _e('Autoleningen', 'bankshopper'); ?></h3>
                    <ul>

                    </ul>
                    <h3><?php _e('Producten', 'bankshopper'); ?></h3>
                    <ul>

                    </ul>
                </div> -->
			</div>
		</div>
	</div>
</div>

<?php
if( $mailed !== '1' AND $uid !== ''){?>
<script id="send_execution">
    jQuery(document).ready(function($) {
        $.post(
            '<?=admin_url( 'admin-ajax.php' )?>',
            { action: 'br_action', uid: '<?=$uid?>', lang: '<?=$lang?>',method: 'send', hash: '<?php echo wp_create_nonce(NONCE_SPECIAL_STRING); ?>' },
            function(resp) {
                if (resp === "error") console.log("The action couldn't be performed");
            },
            "text"
        )
            .done(function() {
                $("#send_execution").remove();
            })
            .fail(function() {
                console.log("Unknown error occurred");
            });
    });
</script>
<?php } ?>