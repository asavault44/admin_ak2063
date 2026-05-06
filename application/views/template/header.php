<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/assets/images/favicon.ico"/>
    <title> AKADEMIYA2063: The Expertise We Need. The Africa We Want</title>
    <!-- Bootstrap -->
    <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css?v=<?php echo microtime(); ?>"
          rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css"
          rel="stylesheet">
    <!-- Sweetalert2  -->
    <link href="<?php echo base_url(); ?>assets/build/css/sweetalert2.min.css" rel="stylesheet">
    <!-- Toastr  -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="<?php echo base_url(); ?>assets/build/css/custom.css?v=<?php echo microtime(); ?>" rel="stylesheet">

    <script src="https://cdn.tiny.cloud/1/xii4dqrb1yw5wyhe440owueq1f9zat17qycgr9m2mxz69am3/tinymce/6/tinymce.min.js"
            referrerpolicy="origin"></script>

    

</head>

<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <div class="col-md-3 left_col">
            <div class="left_col scroll-view">
                <div class="navbar nav_title" style="border: 0;">
                    <a href="<?php echo base_url(); ?>welcome" class="site_title"><img
                                src="<?php echo base_url(); ?>assets/images/logo.png" width='100' height='110'/></a>
                </div>

                <div class="clearfix"></div>

                <!-- menu profile quick info -->
                <div class="profile clearfix">
                    <div class="profile_pic">
                        <!-- <img src="<?php echo base_url(); ?>assets/images/Babacar_Ceesay.png" alt="..." class="img-circle profile_img"> -->
                    </div>
                    <div class="profile_info">
                        <span>Welcome,</span>
                        <h2><?php echo $this->ion_auth->user()->row()->email; ?>&nbsp;</h2>
                    </div>
                </div>
                <!-- /menu profile quick info -->

                <br/>

                <!-- sidebar menu -->
                <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                    <div class="menu_section">
                        <ul class="nav side-menu">
                            <!-- <li><a><i class="fa fa-university"></i> COVID-19 <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url(); ?>COVID_19_Research_Analysis/production_systems_disruptions">Production systems disruptions</a></li>
                      <li><a href="<?php echo base_url(); ?>COVID_19_Research_Analysis/vulnerability_hot_spots">Vulnerability hot spots</a></li>
                      <li><a href="<?php echo base_url(); ?>COVID_19_Research_Analysis/food_price_tracking">Food price tracking</a></li>
                      <li><a href="<?php echo base_url(); ?>COVID_19_Research_Analysis/macro_effects_of_trade_disruption">Macro effects of trade disruption</a></li>
                      <li><a href="<?php echo base_url(); ?>Webinars">Webinars</a></li>
                    </ul>
                  </li> -->
                            <!-- <li><a href="<?php echo base_url(); ?>Featured_Content"><i class="fa fa-info-circle"></i> Featured content </a> -->
                            </li>
                            <li><a><i class="fa fa-newspaper-o"></i> Media Room <span class="fa fa-chevron-down"></span></a>
                                <ul class="nav child_menu">
                                    <li><a href="<?php echo base_url(); ?>Press_Releases">Press releases</a></li>
                                    <li><a href="<?php echo base_url(); ?>Media_List">Media database</a></li>
                                </ul>
                            </li>
                            <li><a href="<?php echo base_url(); ?>events"><i class="fa fa-calendar-o"></i> Events</a>
                            </li>
                            <li><a href="<?php echo base_url(); ?>highlights"><i class="fa fa-share"></i>
                                    Highlights</a></li>
                            <li><a href="<?php echo base_url(); ?>blog"><i class="fa fa-rss"></i>
                                    Blogs</a></li>
                            <li><a href="<?php echo base_url(); ?>job"><i class="fa fa-briefcase"></i>
                                    Jobs</a></li>
                            <li><a href="<?php echo base_url(); ?>annual_reports"><i class="fa fa-file-text"></i>
                                    Annual Reports</a></li>
                            <li><a href="<?php echo base_url(); ?>brochure"><i class="fa fa-file-text"></i>
                                    Brochures</a></li>
                        </ul>
                    </div>

                </div>
                <!-- /sidebar menu -->


            </div>
        </div>

        <!-- top navigation -->
        <div class="top_nav">
            <div class="nav_menu">
                <nav>
                    <div class="nav toggle">
                        <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                    </div>

                    <ul class="nav navbar-nav navbar-right">
                        <li class="">
                            <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown"
                               aria-expanded="false" style="font-weight:bold;">
                                <?php echo $this->ion_auth->user()->row()->username; ?>&nbsp;
                                <span class=" fa fa-angle-down"></span>
                            </a>
                            <ul class="dropdown-menu dropdown-usermenu pull-right">
                                <!-- <li><a href="javascript:;"> Profile</a></li>
                                <li><a href="javascript:;"> Settings</a></li> -->
                                <li><a href="<?php echo base_url(); ?>Auth/logout/"><i
                                                class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                            </ul>
                        </li>

                    </ul>
                </nav>
            </div>
        </div>
        <!-- /top navigation -->
