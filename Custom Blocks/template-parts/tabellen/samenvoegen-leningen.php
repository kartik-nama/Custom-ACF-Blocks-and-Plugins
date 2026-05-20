<?php
$post_id = $args['post_id'];
$tabel= $args['tabel'];
$defalut=$args['defalut'];
$manualSortedPosts = get_post_meta( $post_id, \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::LOAN_COMBINE);
$type = 'LOAN_COMBINE';
include( '_lening-tabel.php' );
