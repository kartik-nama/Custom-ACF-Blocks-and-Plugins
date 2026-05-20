
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <fieldset style="border: 1px solid black; padding:10px;">
                        <legend>Acties</legend>
                        <button type="button" 
                        onclick="window.location.href='admin.php?page=pl-compare'" 
                        class="button action"
                        style="background:#dddd22; color: #333333;"><< Terug naar Overzicht</button>&nbsp;&nbsp;&nbsp;&nbsp;
                        <button type="button" 
                        class="button action"
                        id="delete" data-id="<?= $provider->id ?>" 
                        style="background:#ff4444; color: #ffdddd;">Verwijderen</button>&nbsp;&nbsp;&nbsp;&nbsp;
                    </fieldset>
                    <br/><br/>
                </div>
            </div>
            <form method="post" action="admin.php?page=pl-compare&provider=<?=(int)$_GET['provider']?>" enctype="multipart/form-data">
            <div class="col-md-6" style="width:700px;">
                    <table class="wp-list-table widefat fixed striped posts">
                        <tr>
                            <td>
                                Naam
                            </td>
                            <td>
                                <input disabled="disabled" type="text" name="name" value="<?= $provider->name ?>"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Omschrijving NL
                            </td>
                            <td>
                                <textarea disabled="disabled" name="description_nl"><?= $provider->description_nl ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Omschrijving FR
                            </td>
                            <td>
                                <textarea disabled="disabled" name="description_fr"><?= $provider->description_fr ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Website url NL
                            </td>
                            <td>
                                <input disabled="disabled" type="text" name="website_url_nl" value="<?= $provider->website_url_nl ?>"/>
                            </td>
                        </tr> 
                        <tr>
                            <td>
                                Website url FR
                            </td>
                            <td>
                                <input disabled="disabled" type="text" name="website_url_fr" value="<?= $provider->website_url_fr ?>"/>
                            </td>
                        </tr> 
                        <tr>
                            <td>
                                Logo
                            </td>
                            <td>
                            <img src="<?= $provider->logo_url ?>" style="max-width:100px; max-height:100px;" /> 
                                <input disabled="disabled" type="file" name="logo_url"/>
                                <input type="hidden" name="logo_url" value="<?= $provider->logo_url ?>"/>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <button type="button" id="edit-provider" class="button action" style="background:#4444ff; color: #ddddff;">
                                    Aanpassen
                                </button>
                                <input id="submit" 
                                class="button action"
                                style="display:none; background:#22bb22; color: #ddffdd;" 
                                type="submit" value="Opslaan" name="save_provider"/>
                                <button id="cancel" type="button" onclick="window.location.href='admin.php?page=pl-compare&provider=<?=$provider->id?>'" 
                                class="button action"
                                style="display:none; background:#ff4444; color: #ffdddd;">Annuleer</button>
                            </td>
                        </tr>
                    </table>
                    <br/>
                </div>
            </form>
            <h2>Producten</h2>
            <button type="button" onclick="window.location.href='admin.php?page=pl-compare&provider=<?= $provider->id ?>&loan=-1'"  
                   class="button action" style="background:#4444ff; color: #ddddff;">Nieuwe Lening Toevoegen</button>
            <div class="loans">
                <table class="wp-list-table widefat fixed striped posts">
                    <thead>
                        <tr>
                            <th>Van &euro;</th>
                            <th>Tot &euro;</th>
                            <th>Rente %</th>
                            <th>Looptijd van</th>
                            <th>Looptijd tot</th>
                            <th>Dossierkosten</th>
                            <th>Boetevrij extra aflossen</th>
                            <th>Nevenproducten vereist</th>
                            <th>Dezelfde rente</th>
                            <th>Online simulatie</th>
                            <th>Accepteer vast</th>
                            <th>Accepteer tijdelijk</th>
                            <th>Accepteer alimentatie</th>
                            <th>Accepteer zelfstandig</th>
                            <th>Online aanvragen</th>
                            <th>Afsluiten op kantoor</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($provider->get_loans() as $loan): ?>
                            <tr>
                                <td>&euro; <?= number_format($loan->amount_start, 2, ',', '.') ?></td>
                                <td>&euro; <?= number_format($loan->amount_end, 2, ',', '.') ?></td>
                                <td><?= number_format($loan->interest_rate, 2) ?></td>
                                <td><?= $loan->duration_start ?> mnd.</td>
                                <td><?= $loan->duration_end ?> mnd.</td>
                                <td><?= $loan->file_costs ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->finefree_redeem ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->byproducts_req ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->same_interest ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->online_sim ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->accept_full_con ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->accept_temp_con ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->accept_aliment ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->accept_selfempl ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->request_online ? 'Ja' : 'Nee' ?></td>
                                <td><?= $loan->order_in_office ? 'Ja' : 'Nee' ?></td>
                                <td>
                                    <button 
                                    class="delete-loan" 
                                    data-id="<?=$loan->id?>" 
                                    style="background:#ff4444; border: 1px solid #ee2222; color: #ffdddd; padding:3px 6px; cursor:pointer; font-weight:bold;">Verwijderen</button>
                                    
                                    <button 
                                    class="edit-loan" 
                                    data-id="<?=$loan->id?>" 
                                    data-provider-id="<?=$provider->id?>"
                                    style="background:#4444ff; border: 1px solid #2222ee; color: #ddddff; padding:3px 6px; cursor:pointer; font-weight:bold;">Wijzigen</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>    
            </div>
            
            <h2>Reviews</h2>
            
            <button type="button" onclick="window.location.href='admin.php?page=pl-compare&provider=<?= $provider->id ?>&review=-1'" 
            class="button action" style="background:#4444ff; color: #ddddff;">Nieuwe Review Toevoegen</button>
            <div class="reviews">
                <table class="wp-list-table widefat fixed striped posts">
                    <thead>
                        <tr>
                            <th>Titel</th>
                            <th>Commentaar</th>
                            <th>Auteur</th>
                            <th>Gemiddelde waardering</th>
                            <th>Klantvriendelijkheid</th>
                            <th>Internetbankieren</th>
                            <th>Tarieven</th>
                            <th>Bereikbaarheid</th>
                            <th>Productvoorwaarden</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($provider->get_reviews() as $review): ?>
                            <tr>
                                <td><?= $review->title ?></td>
                                <td><?= $review->comment ?></td>
                                <td><?= $review->author ?></td>
                                <td><?= number_format(($review->customer_service_sc + $review->internet_banking_sc + $review->rates_sc + $review->accessibility_sc + $review->product_condition_sc) / 5, 1) ?></td>
                                <td><?= number_format($review->customer_service_sc, 1) ?></td>
                                <td><?= number_format($review->internet_banking_sc, 1) ?></td>
                                <td><?= number_format($review->rates_sc, 1) ?></td>
                                <td><?= number_format($review->accessibility_sc, 1) ?></td>
                                <td><?= number_format($review->product_condition_sc, 1) ?></td>
                                <td>
                                    <button 
                                    class="delete-review" 
                                    data-id="<?=$review->id?>" 
                                    style="background:#ff4444; border: 1px solid #ee2222; color: #ffdddd; padding:3px 6px; cursor:pointer; font-weight:bold;">Verwijderen</button>
                                    
                                    <button 
                                    class="edit-review" 
                                    data-id="<?=$review->id?>" 
                                    data-provider-id="<?=$provider->id?>"
                                    style="background:#4444ff; border: 1px solid #2222ee; color: #ddddff; padding:3px 6px; cursor:pointer; font-weight:bold;">Wijzigen</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>    
            </div>
        </div>
    </div>
</div>

<script>
    jQuery(document).ready(function($){
        $('#delete').click(function(){
            if(confirm("Weet je het zeker?") == false){
                return;
            }
            let id = $(this).attr('data-id');
            $.ajax({
                url: 'admin.php?page=pl-compare',
                type: 'POST',
                data: {'delete_provider': id},
                success: function (response) {
                    window.location.href='admin.php?page=pl-compare';
                }
            });
        });
        
        $('.delete-loan').click(function(){
            if(confirm("Weet je het zeker?") == false){
                return;
            }
            let id = $(this).attr('data-id');
            $.ajax({
                url: 'admin.php?page=pl-compare',
                type: 'POST',
                data: {'delete_loan': id},
                success: function (response) {
                    window.location.reload();
                }
            });
        });
        
        $('.delete-review').click(function(){
            if(confirm("Weet je het zeker?") == false){
                return;
            }
            let id = $(this).attr('data-id');
            $.ajax({
                url: 'admin.php?page=pl-compare',
                type: 'POST',
                data: {'delete_review': id},
                success: function (response) {
                    window.location.reload();
                }
            });
        });
        
        $('.edit-loan').click(function(){
            let id = $(this).attr('data-id');
            let provider_id = $(this).attr('data-provider-id');
            window.location.href="admin.php?page=pl-compare&provider=" + provider_id + "&loan=" + id;
        });
        
        $('.edit-review').click(function(){
            let id = $(this).attr('data-id');
            let provider_id = $(this).attr('data-provider-id');
            window.location.href="admin.php?page=pl-compare&provider=" + provider_id + "&review=" + id;
        });
        
        $('#edit-provider').click(function(){
            $('input').removeAttr('disabled');
            $('textarea').removeAttr('disabled');
            $(this).hide();
            $('#cancel').show();
            $('#submit').show();
        });
    });
</script>
