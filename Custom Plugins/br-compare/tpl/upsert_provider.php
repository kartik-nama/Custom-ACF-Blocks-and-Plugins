<?php
if (isset($_POST['name']))
{   
?>
    <script type="text/javascript">
        window.location = "admin.php?page=br-compare";
    </script>      
<?php
}
?>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <form method="post" action="admin.php?page=br-compare&provider=<?=$_GET['provider']?>" enctype="multipart/form-data">
                <div class="col-md-6" style="width:700px; display:inline-block; vertical-align:top;">
                    <table class="wp-list-table widefat fixed striped posts">
                        <tr>
                            <td>
                                Naam
                            </td>
                            <td>
                                <input type="text" name="name" value="<?= isset($provider) ? $provider->name : '' ?>"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Omschrijving NL
                            </td>
                            <td>
                                <textarea name="description_nl"><?= isset($provider) ? $provider->description_nl : '' ?></textarea>
                            </td>
                        </tr>
                            <td>
                                Omschrijving FR
                            </td>
                            <td>
                                <textarea name="description_fr"><?= isset($provider) ? $provider->description_fr : '' ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Actie NL
                            </td>
                            <td>
                                <input type="text" value="<?= isset($provider) ? $provider->offer_nl : '' ?>" name="offer_nl"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Actie FR
                            </td>
                            <td>
                                <input type="text" value="<?= isset($provider) ? $provider->offer_fr : '' ?>" name="offer_fr"/>
                            </td>
                        </tr>                        
                        <tr>
                            <td>
                                E-mail
                            </td>
                            <td>
                                <input type="email" value="<?= isset($provider) ? $provider->email : '' ?>" name="email"/>
                            </td>
                        </tr> 
                        <tr>
                            <td>
                                Website url NL
                            </td>
                            <td>
                                <input type="text" value="<?= isset($provider) ? $provider->website_url_nl : '' ?>" name="website_url_nl"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Website url FR
                            </td>
                            <td>
                                <input type="text" value="<?= isset($provider) ? $provider->website_url_fr : '' ?>" name="website_url_fr"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Logo
                            </td>
                            <td>
                                <input type="file" name="logo_url"/>
                                <input type="hidden" value="<?= isset($provider) ? $provider->logo_url : '' ?>" name="logo_url"/>
                                <img src="<?= isset($provider) ? $provider->logo_url : '' ?>" style="max-width:300px;"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Prijscategorie
                            </td>
                            <td>
                                <select name="price_category">
                                    <option value="low" <?= isset($provider) && $provider->price_category == 'low' ? 'selected' : '' ?>>Scherp</option>
                                    <option value="middle" <?= isset($provider) && $provider->price_category == 'middle' ? 'selected' : '' ?>>Gemiddeld</option>
                                    <option value="high" <?= isset($provider) && $provider->price_category == 'high' ? 'selected' : '' ?>>Bovengemiddeld</option>
                                </select>
                            </td>
                        </tr>                 
                        <tr>
                            <td>
                                Minimaal startvermogen
                            </td>
                            <td>
                                <input type="number" step="any" name="minimum_starting_assets" value="<?= isset($provider) ? $provider->minimum_starting_assets : '' ?>"/>
                            </td>
                        </tr> 
                                        
                        <tr>
                            <td>
                                Bewaarloon
                            </td>
                            <td>
                                <input type="number" step="any" name="custody_fee" value="<?= isset($provider) ? $provider->custody_fee : '' ?>"/>
                            </td>
                        </tr>        
                        <tr>
                            <td>
                                Inkomende effectentransfer
                            </td>
                            <td>
                                <input type="number" step="any" name="incoming_effects_transfer" value="<?= isset($provider) ? $provider->incoming_effects_transfer : '' ?>"/>
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Uitgaande effectentransfer
                            </td>
                            <td>
                                <input type="number" step="any" name="outgoing_effects_transfer" value="<?= isset($provider) ? $provider->outgoing_effects_transfer : '' ?>"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Transactiekosten v/a
                            </td>
                            <td>
                                <input type="number" step="any"" name="transaction_costs" value="<?= isset($provider) ? $provider->transaction_costs : '' ?>"/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Tarieflijst NL
                            </td>
                            <td>
                                <input type="file" name="prices_pdf_nl"/>
                                <input type="hidden" name="prices_pdf_nl" value="<?= isset($provider) ? $provider->prices_pdf_nl : '' ?>"/>
                                <a href="<?= isset($provider) ? $provider->prices_pdf_nl : '' ?>" target="_blank" ><?= isset($provider) ? $provider->prices_pdf_nl : '' ?></a>
                            </td>
                        </tr>
                        
                        <tr>
                            <td>
                                Tarieflijst FR
                            </td>
                            <td>
                                <input type="file" name="prices_pdf_fr"/>
                                <input type="hidden" name="prices_pdf_fr" value="<?= isset($provider) ? $provider->prices_pdf_fr : '' ?>"/>
                                <a href="<?= isset($provider) ? $provider->prices_pdf_fr : '' ?>" target="_blank" ><?= isset($provider) ? $provider->prices_pdf_fr : '' ?></a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Bullet-items NL
                            </td>
                            <td>
                                <?php
                                    if(isset($provider)){
                                        $bullet_items_nl = json_decode($provider->list_items_nl);
                                    }
                                ?>
                                <input type="text" name="list_items_nl[]" value="<?= $bullet_items_nl && isset($bullet_items_nl[0]) ? $bullet_items_nl[0] : '' ?>" />
                                <input type="text" name="list_items_nl[]" value="<?= $bullet_items_nl && isset($bullet_items_nl[1]) ? $bullet_items_nl[1] : '' ?>" />
                                <input type="text" name="list_items_nl[]" value="<?= $bullet_items_nl && isset($bullet_items_nl[2]) ? $bullet_items_nl[2] : '' ?>" />
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Bullet-items FR
                            </td>
                            <td>
                                <?php
                                    if(isset($provider)){
                                        $bullet_items_fr = json_decode($provider->list_items_fr);
                                    }
                                ?>
                                <input type="text" name="list_items_fr[]" value="<?= $bullet_items_fr && isset($bullet_items_fr[0]) ? $bullet_items_fr[0] : '' ?>" />
                                <input type="text" name="list_items_fr[]" value="<?= $bullet_items_fr && isset($bullet_items_fr[1]) ? $bullet_items_fr[1] : '' ?>" />
                                <input type="text" name="list_items_fr[]" value="<?= $bullet_items_fr && isset($bullet_items_fr[2]) ? $bullet_items_fr[2] : '' ?>" />
                            </td>
                        </tr>
                        
                    </table>
                    <br/>
                    <input class="button action" style="background:#22bb22; color: #ddffdd;" type="submit" value="Opslaan" name="save_provider"/>
                    <button type="button" onclick="window.location.href='admin.php?page=br-compare'" class="button action" style="background:#ff4444; color: #ffdddd;">Annuleer</button>
                </div>
                <div class="col-md-6" style="width:400px; display:inline-block; vertical-align:top;">
                    <table class="wp-list-table widefat fixed striped posts">
                        <tr>
                            <td>
                                Online Broker
                            </td>
                            <td>
                                <input type="checkbox" name="account_type_online_broker" <?= isset($provider) && $provider->account_type_online_broker ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Effectenrekening
                            </td>
                            <td>
                                <input type="checkbox" name="account_type_security_account" <?= isset($provider) && $provider->account_type_security_account ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Beginnende beleggers
                            </td>
                            <td>
                                <input type="checkbox" name="experience_beginner" <?= isset($provider) && $provider->experience_beginner ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Ervaren beleggers
                            </td>
                            <td>
                                <input type="checkbox" name="experience_advanced" <?= isset($provider) && $provider->experience_advanced ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Aandelen
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_shares" <?= isset($provider) && $provider->investment_opportunities_shares ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Obligaties
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_bonds" <?= isset($provider) && $provider->investment_opportunities_bonds ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Beleggingsfondsen
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_mutual_bonds" <?= isset($provider) && $provider->investment_opportunities_mutual_bonds ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Futures
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_futures" <?= isset($provider) && $provider->investment_opportunities_futures ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Opties
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_options" <?= isset($provider) && $provider->investment_opportunities_options ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                ETF's, trackers
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_etfs" <?= isset($provider) && $provider->investment_opportunities_etfs ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Turbo's, sprinters
                            </td>
                            <td>
                                <input type="checkbox" name="investment_opportunities_turbos" <?= isset($provider) && $provider->investment_opportunities_turbos ? 'checked' : '' ?>/>
                            </td>
                        </tr><tr>
                            <td>
                                Vermogensbeheer
                            </td>
                            <td>
                                <input type="checkbox" name="tools_asset_management" <?= isset($provider) && $provider->tools_asset_management ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Online cursussen
                            </td>
                            <td>
                                <input type="checkbox" name="tools_online_courses" <?= isset($provider) && $provider->tools_online_courses ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Technische analyse
                            </td>
                            <td>
                                <input type="checkbox" name="tools_technical_analysis" <?= isset($provider) && $provider->tools_technical_analysis ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Analistenrapporten
                            </td>
                            <td>
                                <input type="checkbox" name="tools_analist_reports" <?= isset($provider) && $provider->tools_analist_reports ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Schaduwportefeuille
                            </td>
                            <td>
                                <input type="checkbox" name="tools_shadow_wallet" <?= isset($provider) && $provider->tools_shadow_wallet ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Autotrading
                            </td>
                            <td>
                                <input type="checkbox" name="tools_autotrading" <?= isset($provider) && $provider->tools_autotrading ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Bankvergunning
                            </td>
                            <td>
                                <input type="checkbox" name="has_banking_license" <?= isset($provider) && $provider->has_banking_license ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Belgische klantenservice
                            </td>
                            <td>
                                <input type="checkbox" name="has_belgian_cs" <?= isset($provider) && $provider->has_belgian_cs ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Zichtrekening verplicht
                            </td>
                            <td>
                                <input type="checkbox" name="current_account_mandatory" <?= isset($provider) && $provider->current_account_mandatory ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Telefonische orders
                            </td>
                            <td>
                                <input type="checkbox" name="orders_by_phone" <?= isset($provider) && $provider->orders_by_phone ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Online handelsplatform
                            </td>
                            <td>
                                <input type="checkbox" name="online_trading_platform" <?= isset($provider) && $provider->online_trading_platform ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        
                        <tr>
                            <td>
                                Mobiele app
                            </td>
                            <td>
                                <input type="checkbox" name="has_mobile_app" <?= isset($provider) && $provider->has_mobile_app ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                    </table>
                </div>           
            </form>   
        </div>
    </div>    
</div>    
