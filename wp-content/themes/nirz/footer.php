<?php
/**
 * The template for displaying the footer.
 *
 * @link https://nirz.ru/
 *
 * @package Modern Nirz
 */

if ( function_exists( 'dslc_hf_get_footer' ) ) {
	echo dslc_hf_get_footer();
}

?>
         <div class="fform">
            <div class="contenier">
               <div class="fform__row">
                  <div class="fform__txt">Сохраните урожай <br />
                     и увеличте свой доход!<br /><br />
                     Начните менять<br />ситуацию прямо сейчас, <br />
                     напишите нам:
                  </div>
                  <div class="fform_form">
                     <?php echo do_shortcode('[contact-form-7 id="1473" title="Форма на главной - Новый дизайн"]'); ?>
                     <div class="yellowscr"></div>
                  </div>
               </div>
            </div>
         </div>
	</div>
	<footer>
        <div class="contenier">
    	    <h3>Наши контакты</h3>
            <p>Тел.: +7 (915) 100 90 67<br />
               e-mail: info@nirz.ru<br />
               Адрес: 129323, г. Москва, Лазоревый проезд, дом 5, корпус 2</p>
        </div>
    </footer>
<?php wp_footer(); ?>
<script src="<?php echo $themeUrl; ?>/js/bootstrap.min.js"></script>
</div>
</body>
</html>
