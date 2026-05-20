
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <br/>
                    <br/>
                        <button type="button" 
                                onclick="window.location.href='admin.php?page=br-compare&provider=-1'"
                                class="button action"
                                style="background:#22bb22; color: #ddffdd;">Aanbieder toevoegen</button>
                    <br/>
                    <br/>
                </div>
            </div>
            <div class="providers">
                <table class="wp-list-table widefat fixed striped posts">
                    <thead>
                        <tr>
                            <th>Aanbieder</th>
                            <th>Aantal reviews</th>
                            <th>Waardering</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($providers as $provider): ?>
                            <tr>
                                <td><a href="admin.php?page=br-compare&provider=<?= $provider->id ?>"><?= $provider->name ?></a></td>
                                <td><?= count($provider->get_reviews()) ?></td>
                                <!-- <td><?= BRReview::get_ratings($provider->get_reviews())['overall'] ?></td> -->
                                <td><a href="admin.php?page=br-compare&delete_provider=<?= $provider->id ?>">Verwijder</a></td>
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
         $("#csv_form").submit(function(evt){
         console.log(document.getElementById("csv").files[0]);
            if(document.getElementById("csv").value != ""){
                evt.preventDefault();
                var formData = new FormData();
                formData.append('file', document.getElementById("csv").files[0]);
                $.ajax({
                    url: 'admin.php?page=br-compare',
                    type: 'POST',
                    data: formData,
                    async: false,
                    cache: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                    processData: false,
                    success: function (response) {
                        alert('Upload voltooid');
                    }
                });
            }else{
                alert('Er is geen bestand geselecteerd.');
                return false;
            }
        });
    });
</script>
