<?php
/**
 * right sidebar template
 */
?>  
  <div id="sidebar" class="visible-desktop">
  <?php 
  if(is_active_sidebar('sidebar')){
    dynamic_sidebar('sidebar'); 
  } else { ?>
    <?php //recent comments widget from nirZ ?>
    <div id="nirz_widget_recentcomments" class="widget widget_nirz_widget_recentcomments">
      <h3 class="widget-title  widget_primary_title"><?php _e('Recent Comments','nirZ') ?><b class="caret"></b></h3>
      <ul><?php nirZ_recentComments(7,40,50) ?></ul>
    </div>
    <?php 
      $nirZ_widget_args = array( 'before_title' => '<h3 class="widget-title  widget_primary_title">', 'after_title' => '<b class="caret"></b></h3>');
      
      //WP_Widget_Recent_Posts
      the_widget( 'WP_Widget_Recent_Posts',null,$nirZ_widget_args ); 

      //WP_Widget_Categories
      the_widget( 'WP_Widget_Categories','hierarchical=1',$nirZ_widget_args ); 

      //WP_Widget_Pages
      the_widget( 'WP_Widget_Pages',null,$nirZ_widget_args ); 
      
      //WP_Widget_Archives
      the_widget( 'WP_Widget_Archives',null,$nirZ_widget_args ); 
      
      //WP_Widget_Tag_Cloud
      the_widget( 'WP_Widget_Tag_Cloud',null,$nirZ_widget_args ); 

      //WP_Widget_Meta
      the_widget( 'WP_Widget_Meta',null,$nirZ_widget_args ); 
    ?> 
  <?php }?>
  </div>