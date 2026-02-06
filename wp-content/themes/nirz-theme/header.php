<?php
/**
 * default header template
 */
 get_template_part( 'template/header' );
 global $nirZ_options;
 $container_classes = '';
 $sidebar_layout_classes = '';
 if( $nirZ_options['primary_sidebar_layout'] == 1 ){
   $sidebar_layout_classes = 'content-two-columns';    
 }elseif ( $nirZ_options['primary_sidebar_layout'] == 2 ){
   $container_classes = 'container-sidebar-left';
   $sidebar_layout_classes = 'content-two-columns content-two-columns-sidebar-left';
 }else{
   $sidebar_layout_classes = 'content-full-width';
 }
 ?>
  <div id="content" class="container <?php echo $container_classes; ?>">
    <div class="<?php echo $sidebar_layout_classes; ?> clearfix">