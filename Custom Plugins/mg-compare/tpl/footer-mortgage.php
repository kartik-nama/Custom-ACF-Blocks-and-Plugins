<footer>
            <div class="bs-bottom-footer">
                <div class="uk-container uk-container-center uk-grid">
                    <div class="uk-width-medium-2-5 bs-footer-logo">
<!--                        <a href="--><?php //echo trailingslashit(home_url()); ?><!--" class="uk-navbar-brand uk-padding-remove">-->
<!--                            --><?php //$site_logo = get_field('site_logo', 'option' ) ?>
<!--                            --><?php //if ( !empty( $site_logo ) ) { ?>
<!--                                <img loading="lazy" src="--><?php //echo $site_logo['url']; ?><!--" alt="--><?php //echo $site_logo['alt']; ?><!--" />-->
<!--                            --><?php //} else {
//                                _e( 'Bankshopper', 'bankshopper' );
//                            } ?>
<!--                        </a>-->
                        <a href="<?php echo trailingslashit(home_url()); ?>" class="uk-navbar-brand uk-padding-remove">
                            <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/bankshopperbe_old.svg" alt="">
                        </a>
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/comodo_secure.png" alt="Comodo Secure">
                        <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/be_commerce.png" alt="">
                    </div>
                    <div class="uk-width-medium-1-5 bs-footer-copy">
                        <p>&copy; <?php echo  '2008-' . date('Y') . ' Bankshopper' ?></p>
                    </div>
                    <div class="uk-width-medium-2-5 bs-footer-menu">
                        <?php
                            $args = array(
                                'menu'              => 'bottom-footer-right',
                                'menu_class'        => 'bottom-footer-right',
                                'theme_location'    => 'bottom-footer-right',
                                'container'         => false
                            );
                            wp_nav_menu( $args );
                        ?>
                        <!-- <p>
                            <?php
                            $locations = get_nav_menu_locations();
                            if ( isset( $locations[ 'bottom-footer-menu' ] ) ) :
                                $menu = get_term( $locations[ 'bottom-footer-menu' ], 'nav_menu' );
                                if ( $items = wp_get_nav_menu_items( $menu->name ) ) :
                                    foreach ( $items as $item ) : ?>
                                        <a href="<?php echo $item->url; ?>"><?php echo $item->title; ?></a>
                                    <?php endforeach;
                                endif;
                            endif;
                            ?>
                        </p> -->
                    </div>
                </div>
            </div>
        </footer>
        <script type="text/template" id="popup-tpl">
        <div class="bs_tooltip-box popper">
            <p class="bs_tooltip-content">{text}</p>
            <button class="bs_tooltip-close">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/close.svg" alt="">
            </button>
            <div class="popper__arrow" x-arrow=""></div>
        </div>
        </script>


        <div class="bs_tooltip-box popper">
            <p class="bs_tooltip-title"></p>
            <p class="bs_tooltip-content"></p>
            <button class="bs_tooltip-close">
                <img loading="lazy" src="<?php echo get_stylesheet_directory_uri() ?>/assets/img/close.svg" alt="">
            </button>
            <div class="popper__arrow" x-arrow=""></div>
        </div>
        <?php wp_footer(); ?>
    </body>
</html>