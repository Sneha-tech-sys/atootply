<!doctype html>
<html class="no-js " lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">
    <meta name="csrf-token" content="<?= csrf_hash(); ?>">

    <title> Atootply :: Dashboard </title>
    <link rel="icon" href="<?php echo base_url(); ?>assets/admin/images/favicon.png" type="image/x-icon">
    <!-- Favicon-->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/bootstrap/css/bootstrap.min.css">
    <!-- JQuery DataTable Css -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
    <!-- Custom Css -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/main.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/color_skins.css">
    <!-- Morris Chart Css-->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/morrisjs/morris.css" />
    <!-- Colorpicker Css -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.css" />
    <!-- Multi Select Css -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/multi-select/css/multi-select.css">
    <!-- Bootstrap Spinner Css -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/plugins/jquery-spinner/css/bootstrap-spinner.css">
    <!-- Bootstrap Tagsinput Css -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">
    <!-- Bootstrap Select Css -->
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/plugins/bootstrap-select/css/bootstrap-select.css" />
    <!-- noUISlider Css -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/nouislider/nouislider.min.css" />

    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/vendors/bower_components/datetimepicker/jquery.datetimepicker.css" />
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/admin/vendors/bower_components/select2/dist/css/select2.min.css">
</head>

<body class="theme-black">
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="m-t-30"><img src="<?php echo base_url(); ?>assets/admin/images/logo.svg" width="100" height="48"
                    alt="Toalt"></div>
            <p>Please wait...</p>
        </div>
    </div>

    <!-- Left Sidebar -->
    <aside id="minileftbar" class="minileftbar">
        <ul class="menu_list">
            <li>
                <a href="javascript:void(0);" class="bars"></a>
            </li>

            <li><a href="javascript:void(0);" class="menu-sm"><i class="zmdi zmdi-swap"></i></a></li>
            <li class="menuapp-btn"><a href="javascript:void(0);"><i class="zmdi zmdi-apps"></i></a></li>
            <li class="notifications badgebit">
                <a href="javascript:void(0);">
                    <i class="zmdi zmdi-notifications"></i>
                    <div class="notify">
                        <span class="heartbit"></span>
                        <span class="point"></span>
                    </div>
                </a>
            </li>
            <li><a href="javascript:void(0);" class="fullscreen" data-provide="fullscreen"><i
                        class="zmdi zmdi-fullscreen"></i></a></li>
            <li class="power">
                <a href="<?php echo base_url(); ?>admin/logout" class="mega-menu"><i class="zmdi zmdi-power"></i></a>
            </li>
        </ul>
    </aside>

    <aside class="right_menu">
        <div id="leftsidebar" class="sidebar">
            <div class="menu">
                <ul class="list">
                    <?php if (session()->has('username')): ?>
                        <li>
                            <div class="user-info m-b-20">
                                <div class="image">
                                    <a href="<?php echo base_url(); ?>/admin"><img
                                            src="<?php echo base_url(); ?>assets/admin/images/favicon.png" alt="User"
                                            width="100"></a>
                                </div>
                                <div class="detail">
                                    <h6>Admin</h6>
                                    <p class="m-b-0"><?= session()->get('username') ?></p>
                                </div>
                            </div>
                        </li>
                        <li> <a href="<?php echo base_url(); ?>admin/dashboard"><i class="material-icons">dashboard</i>
                                <span>Dashboard</span> </a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/head" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>All Meta SEO</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/homepage" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Home</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/aboutpage" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>About</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/banners" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Banners</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/precision" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Precision Section</span></a></li>

                        <li> <a href="javascript:void(0);" class="menu-toggle"><i class="material-icons">list</i>
                                <span>Products</span></a>
                            <ul class="ml-menu">
                                <li><a href="<?php echo base_url(); ?>admin/product-categories">Product Category</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/products">Products</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/product-faqs">Product FAQs</a>
                                </li>
                            </ul>
                        </li>

                        <li> <a href="javascript:void(0);" class="menu-toggle"><i class="material-icons">list</i>
                                <span>Blog</span></a>
                            <ul class="ml-menu">
                                <li><a href="<?php echo base_url(); ?>admin/blog-categories">Blog Category</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/blogs">Blogs</a>
                                </li>
                            </ul>
                        </li>
                        <li> <a href="<?php echo base_url(); ?>admin/testimonials" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Testimonials</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/settings" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Settings</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/certificates" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Certificates</span></a></li>
                        <li> <a href="<?php echo base_url(); ?>admin/partners" class="menu-toggle"><i
                                    class="material-icons">view_stream</i> <span>Partners</span></a></li>

                        <li> <a href="javascript:void(0);" class="menu-toggle"><i class="material-icons">list</i>
                                <span>All Enquirys</span></a>
                            <ul class="ml-menu">
                                <li><a href="<?php echo base_url(); ?>admin/contact-enquiries">Contact</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/career-enquiries">Career</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/ratings-feedback">Ratings</a>
                                </li>
                                <li><a href="<?php echo base_url(); ?>admin/news-letter">Newsletter</a>
                                </li>
                            </ul>
                        </li>


                    <?php else:
                    endif;
                    ?>
                </ul>
            </div>
        </div>
    </aside>