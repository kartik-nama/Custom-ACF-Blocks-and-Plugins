<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <form method="post" action="admin.php?page=pl-compare">
                    <div class="col-md-6" style="width:700px;">
                        <table class="wp-list-table widefat fixed striped posts">
                            <tr>
                                <td>
                                    Titel
                                </td>
                                <td>
                                    <input type="text" name="title" value="<?= $review ? $review->title : '' ?>"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Commentaar
                                </td>
                                <td>
                                    <textarea name="comment"><?= $review ? $review->comment : '' ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Auteur
                                </td>
                                <td>
                                    <input type="text" name="author" value="<?= $review ? $review->author : '' ?>"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Klantvriendelijkheid (score 0 - 10)
                                </td>
                                <td>
                                    <input type="number" step="0.1" name="customer_service_sc" value="<?= $review ? $review->customer_service_sc : '' ?>"/>
                                </td>
                            </tr> 
                            <tr>
                                <td>
                                    Internetbankieren (score 0 - 10)
                                </td>
                                <td>
                                    <input type="number" step="0.1" name="internet_banking_sc" value="<?= $review ? $review->internet_banking_sc : '' ?>"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Tarieven (score 0 - 10)
                                </td>
                                <td>
                                    <input type="number" step="0.1" name="rates_sc" value="<?= $review ? $review->rates_sc : '' ?>"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Bereikbaarheid (score 0 - 10)
                                </td>
                                <td>
                                    <input type="number" step="0.1" name="accessibility_sc" value="<?= $review ? $review->accessibility_sc : '' ?>"/>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Productvoorwaarden (score 0 - 10)
                                </td>
                                <td>
                                    <input type="number" step="0.1" name="product_condition_sc" value="<?= $review ? $review->product_condition_sc : '' ?>"/>
                                </td>
                            </tr>
                        </table>
                        <input type="hidden" name="provider_id" value="<?=(int)$_GET['provider']?>"/>
                        <input type="hidden" name="id" value="<?=(int)$_GET['review']?>"/>
                        <br/>
                        <input style="background:#22bb22; border: 1px solid #008800; color: #ddffdd; padding:5px 10px; cursor:pointer; font-weight:bold;" type="submit" value="Opslaan" name="save_review"/>
                        <button id="cancel" data-id="<?= $provider->id ?>" style="background:#ff4444; border: 1px solid #ee2222; color: #ffdddd; padding:6px 12px; cursor:pointer; font-weight:bold;">Annuleer</button>
                    </div>
                </form>   
            </div>
        </div>
    </div>
 </div>
