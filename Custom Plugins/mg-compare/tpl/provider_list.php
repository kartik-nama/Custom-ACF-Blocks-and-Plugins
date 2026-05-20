
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <br/>
                    <br/>
                        <button type="button" 
                                onclick="window.location.href='admin.php?page=mg-compare&provider=-1'"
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
                            <th>Aantal configuraties</th>
                            <th>Top bank?</th>
                            <th>Best beoordeeld?</th>
                            <th>Meest gekozen?</th>
                            <th>Actie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($providers as $provider): ?>
                            <tr>
                                <td><a href="admin.php?page=mg-compare&provider=<?= $provider->id ?>"><?= $provider->name ?></a></td>
                                <td><a href="admin.php?page=mg-compare&configurations=<?= $provider->id ?>"><?=$provider->get_configuration_count()?></a></td>
                                <td><?=$provider->top_bank ? 'X' : ''?></td>
                                <td><?=$provider->best_reviewed ? 'X' : ''?></td>
                                <td><?=$provider->most_chosen ? 'X' : ''?></td>
                                <td><a href="admin.php?page=mg-compare&configurations=<?= $provider->id ?>">Configuraties</a>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<a href="admin.php?page=mg-compare&delete_provider=<?= $provider->id ?>">Verwijder</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
