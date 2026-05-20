<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::ACCOUNT_SAVINGS_SUBSCRIPTION);
$type = 'ACCOUNT_SAVINGS_SUBSCRIPTION';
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
        <div class="uk-width-medium-3-20 sort" data-sort="basisrente">
            <?php _e('Basisrente', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('U ziet hier de basisrente die u op jaarbasis ontvangt. Bij sommige banken wordt de rente per maand of per kwartaal uitgekeerd', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10 sort" data-sort="getrouwheidspremie">
            <?php _e('Getrouwheidspremie', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('Zoals de naam aangeeft, beloont deze premie enkel het geld dat strikt 12 opeenvolgende maanden op uw spaarrekening blijft. Kortom, uw trouw wordt hiermee beloond', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-1-10 sort" data-sort="totaal">
            <?php _e('Totaal', 'bank'); ?>
            <i class="uk-icon-question-circle bs_tooltip" data-content="<?php echo esc_attr(__('U ziet hier de basisrente opgeteld met de getrouwheidspremie. Dit is het totale rentepercentage dat u op jaarbasis ontvangt.', 'bank')); ?>"></i>
            <i class="uk-icon-sort"></i>
        </div>
        <div class="uk-width-medium-2-10"></div>
    </div>
</div>

<?php $uitgelicht = false; ?>
<?php include( '_rekening-tabel.php' ); ?>

<script>
jQuery(function() {
    window.list = new List('listjs', {
        listClass: 'uk-list',
        valueNames: [
            {name: 'bank', attr: 'data-content'},
            {name: 'basisrente', attr: 'data-content'},
            {name: 'getrouwheidspremie', attr: 'data-content'},
            {name: 'totaal', attr: 'data-content'}
        ]
    });
    
    <?php bs_list_sort('list', 'totaal', 'desc'); ?>
});
</script>
