<?php

/**
 * Custom Summary Table Template.
 *
 * @param    array        $block      The block settings and attributes.
 * @param    string       $content    The block inner HTML (empty).
 * @param    bool         $is_preview True during AJAX preview.
 * @param    (int|string) $post_id    The post ID this block is saved to.
 */

$id = 'custom-summary-tabel-block' . $block['id'];

// Load values and assign defaults.
$summary_table         = get_field('summary_table');
$action = (isset($_GET['_fs_blog_admin']) ? 'edit' : '');
 

$section = (get_field('section_width') ? 'container-fluid' : 'container');
$default_image = get_field('default_image');

?>

<diV id="<?php echo esc_attr($id); ?>" class="custom-summary-table-block <?= $section ?>" <?php echo ($action == 'edit' ? 'style="min-height:200px"' : 'style=""') ?>>


    <div class="scroll-table">
        <table border="0">
            <thead>
               
                <tr> 
                    <?php
                foreach($summary_table['header'] as $header){
                ?>
                    <th><?=$header['c'] ?> </th>
                    
                
                <?php
                    }
                ?>
                </tr> 
            </thead>
            <tbody>
                
                <?php
                foreach($summary_table['body'] as $body){
                ?>
                </tr>
                <?php
                foreach($body as $data){
                ?>
                    <td><?=$data['c'] ?> </td>
                    <?php
                    }
                ?>
                    </tr>
                <?php
                    }
                ?>
               
            </tbody>
        </table>
    </div>
</div>