<?php
// if (isset($_GET['import'])) {
//     include_once('import.php');
//     import_json_cats();
//     exit;
// }
global $wp;
$term_meta_data = get_term_meta($wp->query_vars['finalo_data_category'], 'finalo_shortcode', true);

$int = (int) filter_var($term_meta_data, FILTER_SANITIZE_NUMBER_INT);
// die(json_encode([$term_meta_data,$int]));
$finalo_function_number = $int;
$get_compare_data_for_finalo = 'get_compare_data_' . $finalo_function_number;

$compare_data = $get_compare_data_for_finalo();
// echo json_encode([$get_compare_data_for_finalo(),$get_compare_data_for_finalo]);

$features = [];
$list_of_row_key = ["min_loan", "max_loan", "min_term", "max_term",  "rate"];
$list_of_row_name = array(
    "min_loan" => "Minimum Loan",
    "max_loan" => "Maximum Loan",
    "min_term" => "Minimum Term",
    "max_term" => "Maximum Term",
    "rating" => "Rating",
    "rate" => "Rate"
);
$list_of_row_term = array( "min_term" => "Minimum Term",
"max_term" => "Maximum Term",);
if ($compare_data = $get_compare_data_for_finalo()) :
    $settings    = finalo_get_stored_general();
    $data = array_values($compare_data);
   
    if (isset($data[0]['features'])) {
        
        foreach ($compare_data as $row) {  
            $temp =json_decode($row['features']); 
           if(gettype($temp )=='string'){
            $temp =[$temp ];
           }             
            $features = array_merge($features, $temp);
          
        }
       
        $features = array_unique($features);
    }
?>
    <div class="compare-table finalo-compare-data-table" data-finalo="<?= $finalo_function_number ?>">
        <div class="table-row">
            <div class="table-col">
                <?= $settings['reviewlabel'] ?>
            </div>
            <?php foreach ($compare_data as $row) : ?>
                <div class="table-col">
                    <div class="image-block">
                        <img src="<?= $row['logo'] ?>" alt="<?= $row['bank_name'] ?>">
                    </div>
                    <span class="bank-name"><?= $row['bank_name'] ?></span>
                    <span class="d-md-none label"><?= $settings['reviewlabel'] ?></span>
                    
                    <b><?= $row['rating']?></b>
                  
                </div>
            <?php endforeach; ?>
        </div>
  <?php //if(count(array_column($compare_data,'monthlycaption'))): ?>
        <div class="table-row">
            <div class="table-col">
                <?= __('Bedrag', 'finalo') ?>
            </div>
         
            <?php foreach ($compare_data as $row) : ?>
             <?php //if(isset($row['monthlycaption'])):?>
                <div class="table-col monthlycaption-data" data-id-product="<?= $row['id'] ?>" data-rate="<?= $row['rate'] ?>">
                    <div class="payment">
                    <?= $settings['monthlycaption'] ?>
                        <b>€<?= $row['monthlycaption'] ?></b>
                        <div class="btn-holder">
                            <a href="<?= $row['bank_link'] ?>" target="_self" class="btn btn-secondary"><?= __('Continue', 'finalo') ?></a>
                        </div>
                    </div>
                </div>
                <?php // endif; ?>
            <?php endforeach; ?>
        </div>
        <?php //endif; ?>
        <?php foreach (array_keys(array_values($compare_data)[0]) as $key) : ?>
            <?php if (in_array($key, $list_of_row_key)) : ?>
                <div class="table-row separator mobile">
                    <div class="table-col">
                        <?= __($list_of_row_name[$key], 'finalo') ?>
                    </div>
                </div>
                <div class="table-row ">
                    <div class="table-col desktop">
                        <?= __($list_of_row_name[$key], 'finalo') ?>
                    </div>
                   
                    <?php foreach ($compare_data as $row) : ?>
                        <div class="table-col">
                        <span class="d-md-none label"><?= $list_of_row_name[$key] ?></span>
                            <div class="payment list_feature">
                            <!-- <?= json_encode($list_of_row_name)?> -->
                                <!-- <?= $row[$key] ?> -->
                                <?php if ($key != "rating" && $key != "rate" && !isset($list_of_row_term[$key])) : ?>
                                    <b>€<?= $row[$key] ?></b>
                                <?php elseif ($key == "rating" || $key == "rate" ||isset($list_of_row_term[$key])) : ?>
                                    <b>  <?= $row[$key] .( $key == "rate"? " %":'')?></b>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (count($features)) : ?>
            <div class="table-row separator">
                <div class="table-col">
                    <?= __('Specificaties', 'finalo') ?>
                </div>
            </div>
            <?php foreach ($features as $feature) : ?>
                <div class="table-row">
                    <div class="table-col">
                        <?= $feature ?>
                    </div>
                    <?php foreach ($compare_data as $row) : ?>
                        <div class="table-col">
                            <span class="d-md-none label"><?= $feature ?></span>
                            <div class="icon">
                                <?php
                                    $temp =json_decode($row['features']); 
                                    if(gettype($temp )=='string'){
                                    $temp =[$temp ];
                                    }   
                                ?>
                                <?php if (in_array($feature, $temp)) : ?>
                                    <svg width="29" height="22" viewBox="0 0 29 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2.5 11L11.5 20L26.5 2" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                <?php else : ?>
                                    <svg width="25" height="22" viewBox="0 0 25 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.5 13.3333L3.55703 21.5C3.22243 21.8055 2.79658 21.9583 2.27947 21.9583C1.76236 21.9583 1.3365 21.8055 1.0019 21.5C0.6673 21.1944 0.5 20.8055 0.5 20.3333C0.5 19.8611 0.6673 19.4722 1.0019 19.1667L9.94487 11L1.0019 2.83332C0.6673 2.52777 0.5 2.13888 0.5 1.66666C0.5 1.19443 0.6673 0.805545 1.0019 0.499989C1.3365 0.194434 1.76236 0.0416565 2.27947 0.0416565C2.79658 0.0416565 3.22243 0.194434 3.55703 0.499989L12.5 8.66666L21.443 0.499989C21.7776 0.194434 22.2034 0.0416565 22.7205 0.0416565C23.2376 0.0416565 23.6635 0.194434 23.9981 0.499989C24.3327 0.805545 24.5 1.19443 24.5 1.66666C24.5 2.13888 24.3327 2.52777 23.9981 2.83332L15.0551 11L23.9981 19.1667C24.3327 19.4722 24.5 19.8611 24.5 20.3333C24.5 20.8055 24.3327 21.1944 23.9981 21.5C23.6635 21.8055 23.2376 21.9583 22.7205 21.9583C22.2034 21.9583 21.7776 21.8055 21.443 21.5L12.5 13.3333Z" fill="#DF2A4A" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php endif;
