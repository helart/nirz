<?php
/**
 primary entry meta template with ads option and is for page (display before the_content)
 */
 global $nirZ_options;
?>
<?php if($view_author) { ?>       
    <div class="entry-meta entry-meta-primary entry-meta-primary-page clearfix">
      <span class="info-date info-icon entry-date date updated"><?php the_time( get_option( 'date_format' ) ); ?></span>
      <span class="info-author info-icon visible-desktop vcard author"><cite class="fn"><?php _e('Author: ','nirZ');?><?php the_author_link(); ?></cite></span>
      <div class="pull-right">
        <?php if(function_exists('the_views')) {  echo '<span class="info-view info-icon">'; the_views(); echo '</span>'; } ?>
        <?php  if(comments_open()) { ?>
        <span class="info-comment info-icon visible-desktop">
          <?php comments_popup_link( __('No comment yet','nirZ'), __('1 Comment','nirZ'), __('% Comments','nirZ'), 'comments-link', __('Comments Off','nirZ')); ?>
        </span>
        <?php } ?>
      </div>
    </div>
    <?php if($nirZ_options['ads_content'] !='') : ?>
    <div class="clearfix ads-code visible-desktop">
    <?php echo $nirZ_options['ads_content']; ?>
    </div>
        <?php endif;?>
<?php } ?>
