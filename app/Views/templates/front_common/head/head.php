<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>
    <?= esc($meta_title ?? 'Default Title') ?>
  </title>
  <meta name="description" content="<?= esc($meta_desc ?? 'Default Description') ?>">
  <link rel="canonical" href="<?php echo current_url(); ?>">
  <meta name="robots" content="noindex, nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hurricane&display=swap" rel="stylesheet" />
  <link href="https://fonts.cdnfonts.com/css/althy" rel="stylesheet" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <?php $settings = getSettings(); ?>
  <link rel="icon" type="image/x-icon" href="<?= base_url('uploads/settings/' . $settings['favicon']) ?>" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/scss/index.css" />
  <!-- CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


  <?= $meta['google_analytics'] ?? '' ?>
  <?= $meta['fb_pixel'] ?? '' ?>
  <?= $meta['additional_script'] ?? '' ?>

  <!-- SweetAlert2 CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
</head>