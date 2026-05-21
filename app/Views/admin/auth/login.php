<!doctype html>
<html class="no-js " lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title> Atootply :: Sign In</title>
    <!-- Favicon-->
    <link rel="icon" href="<?php echo base_url(); ?>assets/admin/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/bootstrap/css/bootstrap.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/main.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/color_skins.css">
</head>

<body class="theme-white">
    <div class="authentication">
        <div class="container">
            <div class="col-md-12 content-center">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="company_detail">
                            <h4 class="log">
                                <img src="<?php echo base_url(); ?>assets/front/img/icons/logo.png" alt="Dr. Brita"
                                    width="100%">
                            </h4>
                            <h3>Administration Portal</h3>
                            <p>A centralized platform for managing products, orders, and others data
                                efficiently.</p>
                            <div class="footer">
                                <hr>
                                <ul>
                                    <li><a href="<?php echo base_url(); ?>public" target="_blank">Home</a></li>
                                    <li><a href="<?php echo base_url(); ?>public" target="_blank">CONTACT US</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-12 offset-lg-1">
                        <div class="card-plain">
                            <div class="header">
                                <h5>Log in</h5>
                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                                <?php endif; ?>
                            </div>
                            <form class="form" action="<?= site_url('admin/validate') ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="input-group">
                                    <input type="text" name="username" class="form-control" placeholder="User Name">
                                    <span class="input-group-addon"><i class="zmdi zmdi-account-circle"></i></span>
                                </div>
                                <div class="input-group">
                                    <input type="password" name="password" placeholder="Password"
                                        class="form-control" />
                                    <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                </div>
                                <div class="footer">
                                    <button type="submit" class="btn btn-primary btn-round btn-block">SIGN IN</button>
                                </div>
                                <a href="forgot-password.html" class="link">Forgot Password?</a>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Core Js -->
    <script src="<?php echo base_url(); ?>assets/admin/bundles/libscripts.bundle.js"></script>
    <!-- Lib Scripts Plugin Js -->
    <script src="<?php echo base_url(); ?>assets/admin/bundles/vendorscripts.bundle.js"></script>
    <!-- Lib Scripts Plugin Js -->
</body>

</html>