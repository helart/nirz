<?php
/**
 * full width header template(used in full width layout)
 */
 get_template_part( 'template/header' );
 if (is_home() || is_front_page()) {
 ?>
  <div id="hometop">
    <div class="container">
       <h3>Системы микроклимата для овощехранилищ</h3>
       <div class="stitle">АГРОНОМ</div>
   	    <div id="slist">
        	<ul>
           		<li>Проектирование, поставка, монтаж, пуско-наладка и обслуживание</li>
           		<li>Бесплатное обучение основам настройки и эксплуатации</li>
           		<li>Специальное предложение для небольших овощехранилищ</li>
           		<li>Разработаем решение именно для вашей задачи</li>
         	</ul>
         	<p>Мы с удовольствием поделимся с вами знаниями о правильном хранении овощей
         	<a href="#call" class="btn1" style="float: right;">Бесплатная<br>консультация</a></p>
         	<div style="clear:both;"></div>
       </div>
       <div class="scyellow"></div>
    </div>
  </div>
<?php } ?>
  <div id="content" class="container">
    <div class="content-full-width clearfix">