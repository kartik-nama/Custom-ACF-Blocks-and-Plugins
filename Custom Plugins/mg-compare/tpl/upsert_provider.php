<?php
if (isset($_POST['name']))
{
    ?>
    <script type="text/javascript">
        window.location = "admin.php?page=mg-compare";
    </script>
    <?php
}
?>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <form method="post" action="admin.php?page=mg-compare&provider=<?php echo (int) $_GET['provider']?>" enctype="multipart/form-data">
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
                                Website url
                            </td>
                            <td>
                                <input type="text" value="<?= isset($provider) ? $provider->website_url : '' ?>" name="website_url"/>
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
                                Bullet-items NL
                            </td>
                            <td>
                                <?php
                                if(isset($provider)){
                                    $bullet_items_nl = json_decode($provider->list_items_nl);
                                }
                                ?>
                                <input type="text" name="list_items_nl[]" value="<?= isset($bullet_items_nl) && isset($bullet_items_nl[0]) ? $bullet_items_nl[0] : '' ?>" />
                                <input type="text" name="list_items_nl[]" value="<?= isset($bullet_items_nl) && isset($bullet_items_nl[1]) ? $bullet_items_nl[1] : '' ?>" />
                                <input type="text" name="list_items_nl[]" value="<?= isset($bullet_items_nl) && isset($bullet_items_nl[2]) ? $bullet_items_nl[2] : '' ?>" />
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
                                <input type="text" name="list_items_fr[]" value="<?= isset($bullet_items_fr) && isset($bullet_items_fr[0]) ? $bullet_items_fr[0] : '' ?>" />
                                <input type="text" name="list_items_fr[]" value="<?= isset($bullet_items_fr) && isset($bullet_items_fr[1]) ? $bullet_items_fr[1] : '' ?>" />
                                <input type="text" name="list_items_fr[]" value="<?= isset($bullet_items_fr) && isset($bullet_items_fr[2]) ? $bullet_items_fr[2] : '' ?>" />
                            </td>
                        </tr>

                    </table>
                    <br/>
                    <input class="button action" style="background:#22bb22; color: #ddffdd;" type="submit" value="Opslaan" name="save_provider"/>
                    <button type="button" onclick="window.location.href='admin.php?page=mg-compare'" class="button action" style="background:#ff4444; color: #ffdddd;">Annuleer</button>
                </div>
                <div class="col-md-6" style="width:500px; display:inline-block; vertical-align:top;">
                    <table class="wp-list-table widefat fixed striped posts">

                        <tr>
                            <td>
                                Maximum quotiteit
                            </td>
                            <td>
                                <input type="number" step=".01" name="maximum_quotity" value="<?= isset($provider) && $provider->maximum_quotity ? $provider->maximum_quotity : '' ?>"/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                               Dossierkosten
                            </td>
                            <td>
                                <input type="number" step=".01" name="file_costs" value="<?= isset($provider) && $provider->file_costs ? $provider->file_costs : '' ?>"/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Zichtrekening verplicht
                            </td>
                            <td>
                                <input type="checkbox" name="current_account" <?= isset($provider) && $provider->current_account ? 'checked' : '' ?>/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Veilige buffer na aftrek lasten
                            </td>
                            <td>
                                <input type="checkbox" name="safe_buffer_after_deductions" <?= isset($provider) && $provider->safe_buffer_after_deductions ? 'checked' : '' ?>/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Domiciliëring van inkomsten
                            </td>
                            <td>
                                <input type="checkbox" name="domiciliation_of_income" <?= isset($provider) && $provider->domiciliation_of_income ? 'checked' : '' ?>/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Zelfde rente voor iedereen
                            </td>
                            <td>
                                <input type="checkbox" name="same_interest" <?= isset($provider) && $provider->same_interest ? 'checked' : '' ?>/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Woonverzekering
                            </td>
                            <td>
                                <input type="checkbox" name="home_insurance" <?= isset($provider) && $provider->home_insurance ? 'checked' : '' ?>/>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Schuldsaldoverzekering
                            </td>
                            <td>
                                <input type="checkbox" name="debt_balance_insurance" <?= isset($provider) && $provider->debt_balance_insurance ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Acceptatie met vast contract
                            </td>
                            <td>
                                <input type="checkbox" name="accept_full_con" <?= isset($provider) && $provider->accept_full_con ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Acceptatie met tijdelijk contract
                            </td>
                            <td>
                                <input type="checkbox" name="accept_temp_con" <?= isset($provider) && $provider->accept_temp_con ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Acceptatie met alimentatie
                            </td>
                            <td>
                                <input type="checkbox" name="accept_aliment" <?= isset($provider) && $provider->accept_aliment ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Acceptatie als zelfstandig ondernemer
                            </td>
                            <td>
                                <input type="checkbox" name="accept_selfempl" <?= isset($provider) && $provider->accept_selfempl ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Top Bank?
                            </td>
                            <td>
                                <input type="checkbox" name="top_bank" <?= isset($provider) && $provider->top_bank ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Best beoordeeld?
                            </td>
                            <td>
                                <input type="checkbox" name="best_reviewed" <?= isset($provider) && $provider->best_reviewed ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Meest gekozen?
                            </td>
                            <td>
                                <input type="checkbox" name="most_chosen" <?= isset($provider) && $provider->most_chosen ? 'checked' : '' ?>/>
                            </td>
                        </tr>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>
