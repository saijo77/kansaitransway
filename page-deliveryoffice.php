<?php get_header() ?>
<main>
  <div class="c-archive">
    <div class="c-archive__inner c-archive__inner_bg">
      <h1 class="c-archive__title">Delivery<br>Office<span>/　宅配事業所</span></h1>
      <div class="c-breadcrumb">
        <?php get_template_part('template/breadcrumb-logistics'); ?>
      </div>
      <img class="c-archive__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/LogisticsCenter01_top.webp" alt="">
    </div>
  </div>

  <?php get_template_part('template/logistics-subnav'); ?>

  <div class="c-item">
    <div class="c-item__inner fade-itemBox">

      <div class="c-item__column fade-item">
        <h2 class="c-item__title">統括事業部</h2>
        <div class="c-item__box">
          <img class="c-item__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/deliveryoffice_img.png" alt="">
          <p class="c-item__text">
            〒595-0031<br>
            所在地：泉大津市我孫子2-4-12<br>
            TEL：0725-90-6016<br>
            FAX：0725-90-6017
          </p>
        </div>
      </div>
      <div class="c-item__column fade-item">
        <h2 class="c-item__title">和泉事業所</h2>
        <div class="c-item__box">
          <img class="c-item__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/deliveryoffice_img02.png" alt="">
          <p class="c-item__text">
            〒594-1157<br>
            所在地：和泉市あゆみ野2-5-4
          </p>
        </div>
      </div>
      <div class="c-item__column fade-item">
        <h2 class="c-item__title">忠岡事業所</h2>
        <div class="c-item__box">
          <img class="c-item__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/deliveryoffice_img03.png" alt="">
          <p class="c-item__text">
            〒595-0811<br>
            所在地：泉北郡忠岡町忠岡北3-12-20
          </p>
        </div>
      </div>
      <div class="c-item__column fade-item">
        <h2 class="c-item__title">貝塚事業所</h2>
        <div class="c-item__box">
          <img class="c-item__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/deliveryoffice_img04.png" alt="">
          <p class="c-item__text">
            〒597-0042<br>
            所在地：貝塚市名越378-1
          </p>
        </div>
      </div>
      <div class="c-item__column fade-item">
        <h2 class="c-item__title">泉南事業所</h2>
        <div class="c-item__box">
          <img class="c-item__img" src="<?php echo get_template_directory_uri(); ?>/img/archive/deliveryoffice_img05.png" alt="">
          <p class="c-item__text">
            〒590-0521<br>
            所在地： 泉南市樽井3-41-1
          </p>
        </div>
      </div>
    </div>
  </div>
</main>
<?php get_footer() ?>