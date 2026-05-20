<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        /* display: none; <- Crashes Chrome on hover */
        -webkit-appearance: none;
        margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
    }

    th{
        text-align:center !important;
    }

    .conf-row-td{
        width:40px;
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-12">
                <table class="wp-list-table widefat fixed striped posts" id="conf-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Formule</th>
                            <th>1</th>
                            <th>2</th>
                            <th>3</th>
                            <th>4</th>
                            <th>5</th>
                            <th>6</th>
                            <th>7</th>
                            <th>8</th>
                            <th>9</th>
                            <th>10</th>
                            <th>11</th>
                            <th>12</th>
                            <th>13</th>
                            <th>14</th>
                            <th>15</th>
                            <th>16</th>
                            <th>17</th>
                            <th>18</th>
                            <th>19</th>
                            <th>20</th>
                            <th>21</th>
                            <th>22</th>
                            <th>23</th>
                            <th>24</th>
                            <th>25</th>
                            <th>26</th>
                            <th>27</th>
                            <th>28</th>
                            <th>29</th>
                            <th>30</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($configurations as $c): ?>
                        <tr class="conf-row-tr">
                            <td>
                                <select class="formula-select">
                                    <?php foreach(json_decode(FORMULAS) as $f): ?>
                                        <option value="<?=$f?>" <?= $c->formula == $f ? 'selected' : ''; ?>><?=$f?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input class="conf-row-td" value="<?= $c->year_1 == 0 ? '' : $c->year_1 ?>" type="number" step=".01" name="year_1"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_2 == 0 ? '' : $c->year_2 ?>" type="number" step=".01" name="year_2"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_3 == 0 ? '' : $c->year_3 ?>" type="number" step=".01" name="year_3"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_4 == 0 ? '' : $c->year_4 ?>" type="number" step=".01" name="year_4"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_5 == 0 ? '' : $c->year_5 ?>" type="number" step=".01" name="year_5"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_6 == 0 ? '' : $c->year_6 ?>" type="number" step=".01" name="year_6"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_7 == 0 ? '' : $c->year_7 ?>" type="number" step=".01" name="year_7"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_8 == 0 ? '' : $c->year_8 ?>" type="number" step=".01" name="year_8"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_9 == 0 ? '' : $c->year_9 ?>" type="number" step=".01" name="year_9"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_10 == 0 ? '' : $c->year_10 ?>" type="number" step=".01" name="year_10"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_11 == 0 ? '' : $c->year_11 ?>" type="number" step=".01" name="year_11"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_12 == 0 ? '' : $c->year_12 ?>" type="number" step=".01" name="year_12"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_13 == 0 ? '' : $c->year_13 ?>" type="number" step=".01" name="year_13"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_14 == 0 ? '' : $c->year_14 ?>" type="number" step=".01" name="year_14"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_15 == 0 ? '' : $c->year_15 ?>" type="number" step=".01" name="year_15"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_16 == 0 ? '' : $c->year_16 ?>" type="number" step=".01" name="year_16"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_17 == 0 ? '' : $c->year_17 ?>" type="number" step=".01" name="year_17"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_18 == 0 ? '' : $c->year_18 ?>" type="number" step=".01" name="year_18"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_19 == 0 ? '' : $c->year_19 ?>" type="number" step=".01" name="year_19"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_20 == 0 ? '' : $c->year_20 ?>" type="number" step=".01" name="year_20"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_21 == 0 ? '' : $c->year_21 ?>" type="number" step=".01" name="year_21"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_22 == 0 ? '' : $c->year_22 ?>" type="number" step=".01" name="year_22"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_23 == 0 ? '' : $c->year_23 ?>" type="number" step=".01" name="year_23"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_24 == 0 ? '' : $c->year_24 ?>" type="number" step=".01" name="year_24"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_25 == 0 ? '' : $c->year_25 ?>" type="number" step=".01" name="year_25"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_26 == 0 ? '' : $c->year_26 ?>" type="number" step=".01" name="year_26"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_27 == 0 ? '' : $c->year_27 ?>" type="number" step=".01" name="year_27"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_28 == 0 ? '' : $c->year_28 ?>" type="number" step=".01" name="year_28"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_29 == 0 ? '' : $c->year_29 ?>" type="number" step=".01" name="year_29"></td>
                            <td><input class="conf-row-td" value="<?= $c->year_30 == 0 ? '' : $c->year_30 ?>" type="number" step=".01" name="year_30"></td>
                            <td><button type="button"
                                        style="background:#ff4444; border: 1px solid #ee2222; color: #ffdddd; padding:3px 6px; cursor:pointer; font-weight:bold;     height: 28px; border: 1px solid #ddd;
                                                box-shadow: inset 0 1px 2px rgba(0,0,0,.07);
                                                margin: 1px;
                                                padding: 3px 5px;
                                                width:30px;
                                                outline: 0;
                                                transition: 50ms border-color ease-in-out;"
                                        onclick="javascript:this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode)">X</button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top:10px;">
                <button id="add-row" style="    margin-left: 4px;
    padding: 4px 8px;
    position: relative;
    top: -3px;
    text-decoration: none;
    border: none;
    border: 1px solid #ccc;
    border-radius: 2px;
    background: #f7f7f7;
    text-shadow: none;
    font-weight: 600;
    font-size: 13px;
    line-height: normal;
    color: #0073aa;
    cursor: pointer;
    outline: 0;" type="button">Nieuwe regel</button>

                <button style="    margin-left: 4px;
    padding: 4px 8px;
    position: relative;
    top: -3px;
    text-decoration: none;
    border: none;
    border: 1px solid #ccc;
    border-radius: 2px;
    background: #f7f7f7;
    text-shadow: none;
    font-weight: 600;
    font-size: 13px;
    line-height: normal;
    color: #0073aa;
    cursor: pointer;
    outline: 0;" id="save-conf" type="button">Opslaan</button>

                <button style="    margin-left: 4px;
    padding: 4px 8px;
    position: relative;
    top: -3px;
    text-decoration: none;
    border: none;
    border: 1px solid #ccc;
    border-radius: 2px;
    background: #f7f7f7;
    text-shadow: none;
    font-weight: 600;
    font-size: 13px;
    line-height: normal;
    color: #0073aa;
    cursor: pointer;
    outline: 0;" onclick="javascript:window.location.href='/wp-admin/admin.php?page=mg-compare'" type="button">Annuleer</button>
            </div>
        </div>
    </div>
</div>

<script type="text/template" id="conf-row">
    <tr class="conf-row-tr">
        <td>
            <select class="formula-select">
                <?php foreach(json_decode(FORMULAS) as $f): ?>
                    <option value="<?=$f?>"><?=$f?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_1"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_2"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_3"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_4"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_5"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_6"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_7"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_8"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_9"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_10"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_11"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_12"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_13"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_14"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_15"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_16"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_17"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_18"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_19"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_20"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_21"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_22"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_23"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_24"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_25"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_26"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_27"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_28"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_29"></td>
        <td><input class="conf-row-td" type="number" step=".01" name="year_30"></td>
        <td><button type="button" style="background:#ff4444; border: 1px solid #ee2222; color: #ffdddd; padding:3px 6px; cursor:pointer; font-weight:bold;     height: 28px; border: 1px solid #ddd;
                                                box-shadow: inset 0 1px 2px rgba(0,0,0,.07);
                                                margin: 1px;
                                                padding: 3px 5px;
                                                width:30px;
                                                outline: 0;
                                                transition: 50ms border-color ease-in-out;" onclick="javascript:this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode)">X</button></td>
    </tr>
</script>

<script>
    jQuery(document).ready(function($){
        $('#add-row').click(function(){
            var r = $('#conf-row').html();
            $('#conf-table tbody').append(r);
        });


        $('#save-conf').click(function(){
            var confs = [];
            $('#conf-table .conf-row-tr').each(function(i, el){
                var x = {formula: $(el).find('.formula-select option:selected').val()};
                $(el).find('.conf-row-td').each(function(z, y){
                    x[y.name] = y.value;
                });
                if(validate_conf(x)){
                    confs.push(x);
                }
            });
            $.ajax({
                url: '/wp-admin/admin-ajax.php',
                type: 'post',
                dataType:'json',
                data: {
                    action: 'mg_action',
                    task: 'save_configurations',
                    provider: <?= $provider->id ?>,
                    data: confs
                }
            }).done(function(result){
                if(result.success){
                    window.location.href='/wp-admin/admin.php?page=mg-compare';
                }
            });
        });

        function validate_conf(conf){
            var success = false;
            for (var key in conf) {
                if (conf.hasOwnProperty(key)) {
                    if(key == 'formula'){
                        continue;
                    }
                    if(conf[key] != ''){
                        success = true;
                    }
                }
            }
            return success;
        }
    });
</script>