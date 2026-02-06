<?php

 $phone = '+' . preg_replace('/[^0-9,]/', '', $nirZ_options['header_toptel']);
global $themeUrl;
//get_header();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php wp_title( '|', true, 'right' ); ?></title>
  <link rel="icon" href="<?php home_url(); ?>/favicon.ico" type="image/x-icon" />
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
  <link rel="preconnect" href="https://fonts.gstatic.com" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Russo+One&display=swap" rel="stylesheet" />
  <?php wp_head(); ?>
  <link href="<?php echo $themeUrl; ?>/css/style.min.css" rel="stylesheet" />
</head>
<body  <?php body_class( ( is_front_page() && $nirZ_options['hide_posts_and_primary_sidebar'] == true ) ? 'hide_posts_and_primary_sidebar' : '' ); ?>>
<div class="wrapper">
  <div class="content">
    <header class="header">
            <div class="contenier">
              <div class="header__row">
                  <div class="header__logo"><a href="/"><img src="<?php echo $themeUrl; ?>/img/logo.svg" alt="Nirz"></a></div>
                  <div class="header__phone"><a href="tel:<?php echo $phone; ?>"><?php echo $nirZ_options['header_toptel']; ?></a></div>
                  <div class="header__menu burger"></div>
              </div>
            </div>
        </header>
        <nav class="nav">
          <div class="contenier" id="cssmenu">
            <ul>
<?php

wp_nav_menu(
  array(
    'theme_location'  => 'top_nav_menu',
    'container'=> false,
    'items_wrap' => '%3$s'
  )
);

?>        </ul>
          </div>
      </nav>


        <div class="hblock1">
            <div class="hblock1__bg">
               <div class="contenier">
                  <h3>Системы микроклимата для овощехранилищ</h3>
                  <h1>АГРОНОМ</h1>
                  <div class="yellowscr"></div>
                  <div class="hblock1__mainc">
                     <ul>
                        <li>Разработка, производство и монтаж систем микроклимата</li>
                        <li>Бесплатное обучение основам настройки и эксплуатации</li>
                        <li>Специальное предложение для небольших овощехранилищ</li>
                        <li>Разработаем решение именно для вашей задачи</li>
                     </ul>
                     <p class="hblock1__info">Мы с удовольствием поделимся с вами знаниями о правильном хранении
                        овощей
                     </p>
                     <div class="hblock1_dbtn">
                       <a href="/o-nas/#wpcf7-f882-p2-o1" class="hblock1__btn nbtn">Бесплатная<br />консультация</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="hblock2">
            <div class="contenier">
               <h4>Надоело выбрасывать испорченные овощи и терять миллионы рублей?</h4>
               <h5>Правильное хранение нельзя организовать без автоматической системы микроклимата</h5>
               <p>Чтобы овощи долго оставались свежими, недостаточно обеспечить им подходящую температуру и
                  влажность.<br />
                  Подготовка к хранению - не менее важный этап. При этом, для каждого вида продуктов нужны свои<br />
                  климатические режимы. </p>
               <div class="hlist">
                  <div class="morkov">Морковь<br />
                     Охлаждаем быстро.<br />
                     Особенно при поступлении на хранение с температурой<br />
                     выше +5&deg; C.</div>
                  <div class="kartofel">Картофель<br />
                     Охлаждаем медленно.<br />
                     По 0,5&deg; C в день.</div>
                  <div class="luk">Лук<br />
                     Требует интенсивной<br />
                     вентиляции и низкой влажности. Его храним отдельно.</div>
               </div>
            </div>
         </div>
         <div class="hblock3">
            <div class="contenier">
               <div class="yellowscr"></div>
               <div class="hblock3__info">Обычные системы вентиляции для офисов, складов и промышленности не могут
                  обеспечить необходимые режимы подготовки и хранения овощей</div>
               <div class="hblock3__row">
                  <div class="hblock3__col">
                     <img src="/wp-content/uploads/2021/03/kartofel-scaled.jpg" alt="">
                     <p>Этот картофель отлично выглядит<br> благодаря специализированной<br> системе микроклимата</p>
                  </div>
                  <div class="hblock3__col">
                     <img src="/wp-content/uploads/2021/03/Isporchennyj-kartofel-1.png" alt="">
                     <p>Этому картофелю не повезло. Он хранился в помещении с обычной системой вентиляции</p>
                  </div>
               </div>
            </div>
         </div>
         <div class="hblock4">
            <div class="contenier">
               <h4>Посмотрите, чем отличается<br /> специализированная система микроклимата АГРОНОМ<br /> от других систем микроклимата и вентиляции</h4>
               <div class="hblock4-bl">
                <div class="leftdiv">
                   <div class="hblock4__row">
                      <div class="hblock4__col">
                         <div>01</div>
                         <p> 7 типов датчиков, фиксируют<br /> показатели температуры и влажности<br /> продукта, а также
                            окружающей среды.</p>
                      </div>
                   </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>02</div>
                       <p>Тщательно разработанные с учетом<br /> мирового опыта алгоритмы работы<br /> и запатентованная конструкция создают<br /> оптимальную динамику микроклимата.</p>
                    </div>
                 </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>03</div>
                       <p> Специальные режимы сушки, лечения<br /> охлаждения, хранения, удаления СО2,<br /> увлажнения, осушения обеспечивают<br />
                          качественное длительное хранение.</p>
                    </div>
                 </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>04</div>
                       <p>Учет влажности воздуха и "точки росы"<br /> предохраняет от пересушивания<br /> продукции и
                          образования конденсата.</p>
                    </div>
                 </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>05</div>
                       <p>Автоматическое закрытие клапанов при<br /> отключении электропитания защищает<br /> продукцию
                          от переохлаждения.</p>
                    </div>
                 </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>06</div>
                       <p>Бесконтактные датчики обеспечивают<br /> точную фиксацию клапанов, не допуская<br /> их неполного закрытия
                          и обмерзания.</p>
                    </div>
                 </div>
                 <div class="hblock4__row">
                    <div class="hblock4__col">
                       <div>07</div>
                       <p>Возможность самостоятельного изменения<br /> типа хранимого продукта и других настроек<br /> создает удобство
                          и снижает расходы.</p>
                    </div>
                 </div>
               </div>
                 <div class="rightdiv">
                   <br /><br /><br /><br />
                   <?php if( function_exists('wd_slider') ) { wd_slider(1); } ?>
                 </div>
               </div>
            </div>
         </div>
         <div class="hblock5">
            <div class="contenier">
               <div class="hblock5__row">
                  <div class="hblock5_col">
                     <div class="hblock5__img">
                        <img src="/wp-content/uploads/2021/03/kachestvennyj-luk.png" alt="" />
                     </div>
                     <div class="hblock5__txt">
                        <p>Многие компании занимаются системами<br /> вентиляции для офисов, складов и<br />
                           промышленных
                           объектов. Но далеко не все они<br />
                           владеют спецификой оборудования<br /> овощехранилищ. Поэтому часто предлагают<br />
                           установить обычную, хорошо им знакомую<br /> приточно-вытяжную вентиляцию.</p>
                        <p>В результате - выброшенные на ветер деньги и<br /> испорченные продукты. Ведь даже
                           доработать<br />
                           неспециализированную систему вентиляции и<br /> охлаждения невозможно.</p>
                     </div>
                  </div>
                  <div class="hblock5_col">
                     <div class="hblock5__txt mt30">
                        <p>К нам часто обращаются с просьбой провести<br /> экспертизу недавно установленной
                           вентиляции<br /> в
                           овощехранилищах ФСИН. Государство тратит<br /> большие деньги, чтобы обеспечить<br />
                           качественное хранение,
                           но результат<br /> плачевный. Вентиляция работает плохо.<br /> Продукты гниют и
                           пересушиваются.
                        </p>
                        <p>Типичная ошибка — размещение в одной<br /> секции несовместимых продуктов. А также<br />
                           использование
                           климатических систем, не<br /> предназначенных для хранения овощей.</p>
                     </div>
                     <div class="hblock5__img">
                        <img src="/wp-content/uploads/2021/03/Isporchennyj-luk_2.png" alt="" />
                        <div class="yellowscr"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="hblock6">
            <div class="contenier">
               <h4>Как создать оптимальный режим хранения для каждого вида овощей</h4>
               <div class="hblock6__row">
                  <div class="hblock6__cr1">
                     <p>Раскладываем овощи<br /> по отдельным<br /> секциям<br /> овощехранилища.</p>
                     <img src="<?php echo $themeUrl; ?>/img/arrow-right.svg" alt="">
                  </div>
                  <div class="hblock6__cr2">
                     <p>Делаем в каждой<br /> секции независимую<br /> систему микроклимата.<br /> Смешивать воздух
                        нельзя.</p>
                     <img src="<?php echo $themeUrl; ?>/img/arrow-right.svg" alt="">
                  </div>
                  <div class="hblock6__cr3">
                     <p>Ваши овощи долго<br /> хранятся и не теряют<br /> вес. Их свежесть<br /> притягивает
                        покупателей.</p>
                  </div>
               </div>
               <div class="hblock6__footer">
                  <div>Наши системы автоматически поддерживают<br /> необходимые условия подготовки и хранения овощей.
                  </div>
                  <div>А значит, вам не нужно каждый раз ломать голову над<br /> тем, как подобрать оптимальный режим.
                  </div>
               </div>
            </div>
         </div>
         <div class="fivetables">
            <div class="contenier">
               <div class="yellowscr"></div>
               <div class="fivetables__row">
                  <div class="fivetables__txt">Получите в подарок 5 полезных таблиц<br /> с важными параметрами по
                     хранению овощей</div>
                  <a id="ftables" class="pum-trigger fivetables__btn nbtn">Получить<br />полезные таблицы</a>
               </div>
               <img src="<?php echo $themeUrl; ?>/img/anim.gif" alt="" class="anim" />
            </div>
         </div>
         <div class="calcdiv">
            <div class="contenier">
               <h4>Стоимость системы микроклимата для овощехранилищ АГРОНОМ</h4>
               <div class="calcdiv__row">
                  <div class="calcdiv__txt">
                     <p><strong>10%</strong> потерь при хранении <strong>1300 тонн</strong> картофеля<br /> дают убыток
                        <strong>3,5 млн</strong> рублей в год.
                     </p>
                     <p>Цена системы микроклимата Агроном <strong>намного меньше!</strong></p>
                     <p>Также мы предлагаем супер-экономичные комплекты<br /> оборудования Агроном-мини-К для хранения продукции массой до 250 тонн<br /> всего за <strong>645 000</strong> рублей</p>
                  </div>
                  <div class="calcdiv__btn">
                     <div class="calcdiv__btnd">
                        <p>Рассчитайте стоимость системы на нашем on-line калькуляторе</p>
                        <a href="/raschet-klimaticheskoj-sistemy/" class="nbtn">Рассчитать</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="kubiki">
            <div class="contenier">
               <div class="kubiki__row">
                  <div>Оборудование проверено<br /> временем. 10 лет безупречной<br /> работы на объектах наших<br />
                     клиентов.</div>
                  <div>Система микроклимата<br /> соответствует госстандартам:<br /> НТП АПК 1.10.12.001-02<br /> Нормам
                     технологического<br /> проектирования предприятий по<br /> хранению и обработке картофеля и<br />
                     плодоовощной продукции.</div>
                  <div>Полностью российская разработка.<br /> А это значит, что вы получаете<br /> функционал импортных
                     аналогов<br /> по минимальной цене.</div>
               </div>
               <div class="kubiki__row">
                  <div>Благодаря выносному щиту<br /> управления системой, вы ведете<br /> контроль из удобного для
                     вас<br /> помещения.</div>
                  <div>У вас не возникнет сложностей в<br /> процессе эксплуатации системы.<br /> Ведь мы даем очень
                     подробную<br /> документацию по монтажу и<br /> эксплуатации.</div>
                  <div>Сменилась продукция?<br /> Вам не придется ждать<br /> специалиста и платить лишние<br /> деньги.
                     Мы проведем бесплатное<br /> обучение, и ваши сотрудники<br /> смогут настраивать параметры<br />
                     самостоятельно.</div>
               </div>
            </div>
         </div>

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
            <p>Тел.: <a href="tel:+79151009067">+7 (915) 100 90 67</a><br />
               e-mail: <a href="mailto:info@nirz.ru">info@nirz.ru</a><br />
               Адрес: <a href="/o-nas/">129323, г. Москва, Лазоревый проезд, дом 5, корпус 2</a></p>
        </div>
    </footer>
</div>
<div style="width:100%;text-align:center">
  This site is protected by reCAPTCHA and the Google
  <a href="https://policies.google.com/privacy">Privacy Policy</a> and 
  <a href="https://policies.google.com/terms">Terms of Service</a> apply.
  <?php wp_footer(); ?>
</div>
</body>
</html>
<?php //get_footer();