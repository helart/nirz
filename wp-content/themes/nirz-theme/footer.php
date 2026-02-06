<?php
/**
 * footer template
 */
 global $nirZ_options;
?>
      </div>
    </div>
    <?php 
      //sidebar secondary (footer_widgets.php is replaced with sidebar-secondary.php in version 1.2.2, but the option $nirZ_options['footer_widget_enabled'] is still exist)
      if( $nirZ_options['footer_widget_enabled'] == 1 || ($nirZ_options['footer_widget_enabled'] == 2 && is_front_page() ) ){
        get_sidebar( 'secondary' ); 
      }
    ?>
    <div id="footer">
      <div class="container">
        <h3>Наши контакты</h3>
            <p>Тел.: +7 (915) 100 90 67<br />
               e-mail: info@nirz.ru<br />
               Адрес: 129323, г. Москва, Лазоревый проезд, дом 5, корпус 2</p>
      </div>
    </div>
  <div style="width:100%;text-align:center">
    This site is protected by reCAPTCHA and the Google
<a href="https://policies.google.com/privacy">Privacy Policy</a> and 
<a href="https://policies.google.com/terms">Terms of Service</a> apply.
    <?php wp_footer(); ?>
  </div>
</body>
</html>