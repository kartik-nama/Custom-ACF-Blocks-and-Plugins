<?php
$manualSortedPosts = get_post_meta( get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(\Bankshopper\Entities\Table::LOAN_CAR, $manualSortedPosts);
$type = "LOAN_CAR";
include( '_lening-tabel.php' );

