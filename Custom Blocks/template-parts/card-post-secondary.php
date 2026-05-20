<div class="card-post card-post-secondary">
    <div class="media">
        <a href="<?php echo get_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) {
                the_post_thumbnail();
            }
            ?>
        </a>
    </div>
    <div class="content">
        <?php
            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                echo '<div class="category-wrap"><a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a></div>';
            }
        ?>
        <h3 class="title"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h3>
        <div class="author-info">
            <?php
                echo get_avatar( get_the_author_email(), '60' );
                echo get_the_author_meta('display_name', $author_id);
            ?>
        </div>
    </div>
</div>