<?php
/**
 primary entry meta template with ads option and is for singular(single/attachment/page etc.) (displays before the_content)
 */
 global $nirZ_options;
?>        
        <?php get_template_part( 'template/entry-meta-primary' ); ?>
        <?php if($nirZ_options['ads_content'] !='') : ?>
        <div class="clearfix ads-code visible-desktop">
        <?php echo $nirZ_options['ads_content']; ?>
        </div>
        <?php endif;?>