<?php
$manualSortedPosts = get_post_meta(get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::ACCOUNT_SAVINGS_SIMULATOR);
include( '_result-count.php' );
?>
<?php $list_id = ''; ?>
<?php include( '_spaartest-tabel.php' ); ?>
<script> 
    //old code:  Spaarsimulator calculation
    function bank_spaarsimulator() {

        var maanden = parseInt(jQuery('.bank-spaarsim-maanden').val(), 10) || 0;
        var startbedrag = parseInt(jQuery('.bank-spaarsim-startbedrag').val(), 10) || 0;
        var periodiek = parseInt(jQuery('.bank-spaarsim-periodiek').val(), 10) || 0;
        var periode = parseInt(jQuery('.bank-spaarsim-periode').val(), 10) || 0;
        var saldo = startbedrag + (periodiek * (maanden / periode));

        // Calculate "Bedrag na afloop"
        var $results = jQuery('.bank-spaartest-result');
        $results.each(function (i) {
            var $result = jQuery(this);
            var $result_display = $result.find('.bank-spaartest-result-display');
            var rente = parseFloat($result.parents('li').find('.totaal').data('content'));
            var result = saldo + ((((rente * saldo) / 12) * maanden) / 100);
            $result.attr('data-content', result);
            $result_display.text(bank_prijs_html(result));
        });

        // Sort by result desc
        list.reIndex();
        <?php bs_list_sort('list', 'result', 'desc'); ?>
    }

    // Trigger spaarsimulator recalc
    jQuery('.bank-spaarsim-field').on('change keyup', bank_spaarsimulator);

    jQuery(function() {
        window.list = new List('listjs', {
            listClass: 'uk-list',
            valueNames: [
                {name: 'bank', attr: 'data-content'},
                {name: 'rekening', attr: 'data-content'},
                {name: 'totaal', attr: 'data-content'},
                {name: 'result', attr: 'data-content'},
                {data: ['jongeren']}
            ]
        });
        <?php bs_list_sort('list', 'result', 'desc'); ?>
    });
</script>
