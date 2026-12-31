<?php
// -----
// Part of the Bootstrap 4 Template Home-Page Carousel by lat9.
// Copyright (C) 2021-2026, Vinos de Frutas Tropicales.
//
// BOOTSTRAP v3.8.0
//
// -----
// Zen Cart's 'base' banner management requires that a 'banners_history' record be present for a 'banner' if that banner is
// to be expired.  Add a dummy record for any slider banners that don't already have such a record.
//
$bs4_slider_banner_group = trim((string)$tplSetting->BS4_SLIDER_BANNER_GROUP);
if ($bs4_slider_banner_group === '') {
    return;
}

$slider_banner_check = $db->Execute(
    "SELECT b.banners_id
       FROM " . TABLE_BANNERS . " b
      WHERE b.banners_group = '" . $bs4_slider_banner_group . "'
        AND b.banners_id NOT IN (SELECT bh.banners_id FROM " . TABLE_BANNERS_HISTORY . " bh)"
);
foreach ($slider_banner_check as $banner_history) {
    $banner_history['banners_history_date'] = 'now()';
    zen_db_perform(TABLE_BANNERS_HISTORY, $banner_history);
}

// -----
// Load any applicable home-page banners
//
$bs4_hp_banners = $db->Execute(
    "SELECT banners_id, banners_title, banners_image, banners_url, banners_open_new_windows
       FROM " . TABLE_BANNERS . "
      WHERE status = 1
        AND banners_group = '" . $bs4_slider_banner_group . "'
      ORDER BY banners_sort_order, banners_id"
);
if ($bs4_hp_banners->EOF) {
    return;
}
?>
<div id="carouselHomeSlider" class="carousel banner-carousel slide" data-ride="carousel" data-interval="5000">
    <ol class="carousel-indicators">
<?php
for ($i = 0, $n = count($bs4_hp_banners), $hp_class = ' class="active"'; $i < $n; $i++) {
?>
        <li data-target="#carouselHomeSlider" data-slide-to="<?= $i ?>"<?= $hp_class ?>></li>
<?php
    $hp_class = '';
}
?>
    </ol>
    <div class="carousel-inner">
<?php
$hp_class = 'active';
foreach ($bs4_hp_banners as $row) {
    // -----
    // Banner titles describe the slide, so drop the '(image for)' prefix from the alt text.
    //
    $banner_image = zen_image(DIR_WS_IMAGES . $row['banners_image'], $row['banners_title'], $tplSetting->BS4_SLIDER_WIDTH, $tplSetting->BS4_SLIDER_HEIGHT, ' class="mx-auto d-block"');
    if (defined('IMAGE_ALT_PREFIX')) {
        $banner_image = str_replace('alt="' . IMAGE_ALT_PREFIX . ' ', 'alt="', $banner_image);
    }

    // -----
    // Slides without a URL are shown as a plain image instead of a link that goes nowhere.
    //
    if (!empty($row['banners_url'])) {
        $anchor_target = ($row['banners_open_new_windows'] === '1') ? ' target="_blank"' : '';
        $banner_image = '<a href="' . $row['banners_url'] . '"' . $anchor_target . '>' . $banner_image . '</a>';
    }
?>
        <div class="carousel-item <?= $hp_class ?>">
            <?= $banner_image ?>
        </div>
<?php
    $hp_class = '';
}
?>
    </div>
<?php
// -----
// Add previous/next links only if there's more than one banner to display.
//
if ($n > 1) {
?>
    <a class="carousel-control-prev" data-target="#carouselHomeSlider" role="button" data-slide="prev">
        <span><i class="fas fa-lg fa-chevron-left" aria-hidden="true"></i></span>
        <span class="sr-only"><?= BUTTON_PREVIOUS_ALT ?></span>
    </a>
    <a class="carousel-control-next" data-target="#carouselHomeSlider" role="button" data-slide="next">
        <span><i class="fas fa-lg fa-chevron-right" aria-hidden="true"></i></span>
        <span class="sr-only"><?= BUTTON_NEXT_ALT ?></span>
    </a>
<?php
}
?>
</div>
<div class="mb-2"></div>
