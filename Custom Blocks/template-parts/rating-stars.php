<div class="rating-stars">
    <?php  echo get_template_part('template-parts/stars-list'); ?>
    <ul class="stars-list full">
        <?php
      $data = (isset($args['post_id'])?get_field('reviews_stars',$args['post_id']):get_field('reviews_stars',get_the_ID()));
        if($data) : ?>
            <?php for ($i = 1; $i <= $data; $i++): ?>
                <?php if($i%2 == 0) : ?>
                    <li><img src="<?php bloginfo('template_url')?>/images/star-full-r.svg" alt="star"></li>
                <?php else:?>
                    <li><img src="<?php bloginfo('template_url')?>/images/star-full-l.svg" alt="star"></li>
                <?php endif; ?>
            <?php endfor; ?>
        <?php endif; ?>
    </ul>
</div>