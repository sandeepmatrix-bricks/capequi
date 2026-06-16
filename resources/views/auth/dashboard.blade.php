<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard</title>

    <!-- Main Styles -->
    <link rel="stylesheet" href="{{ asset('public/assets/styles/style.min.css') }}">

    <!-- Material Design Icon -->
    <link rel="stylesheet" href="{{ asset('public/assets/fonts/material-design/css/materialdesignicons.css') }}">

    <!-- mCustomScrollbar -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/mCustomScrollbar/jquery.mCustomScrollbar.min.css') }}">

    <!-- Waves Effect -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/waves/waves.min.css') }}">

    <!-- Sweet Alert -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/sweet-alert/sweetalert.css') }}">

    <!-- Percent Circle -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/percircle/css/percircle.css') }}">

    <!-- Chartist Chart -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/chart/chartist/chartist.min.css') }}">

    <!-- FullCalendar -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/fullcalendar/fullcalendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/fullcalendar/fullcalendar.print.css') }}" media='print'>

    <!-- Color Picker -->
    <link rel="stylesheet" href="{{ asset('public/assets/color-switcher/color-switcher.min.css') }}">

    <!-- data table -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugin/datatables/media/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('public/assets/plugin/datatables/extensions/Responsive/css/responsive.bootstrap.min.css') }}">
</head>

<body>
    <div class="main-menu">
        <header class="header">
            <!-- <a href="#" class="logo">Matrix Bricks</a>
		<button type="button" class="button-close fa fa-times js__menu_close"></button> -->

        </header>
        <!-- /.header -->
        <div class="content">

            <div class="navigation">
                <ul class="menu js__accordion">
                    <li class="{{ Route::currentRouteName() == 'admin_dashboard' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('admin_dashboard') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Dashboard</span></a>
                    </li>

                    <li class="{{ Route::currentRouteName() == 'banner_Show' || Route::currentRouteName() == 'banner_add'
                        || Route::currentRouteName() == 'banner_edit'  || Route::currentRouteName() == 'about_home_Show' 
                        || Route::currentRouteName() == 'about_home_edit' || Route::currentRouteName() == 'about_image_edit' || Route::currentRouteName() == 'about_image_Show'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Home</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            <li><a href="{{ route('banner_Show') }}"
                                    style="{{ Route::currentRouteName() == 'banner_Show' ? 'color: orange;' : '' }}">List
                                    Banner
                                </a></li>
                                <li><a href="{{ route('about_home_Show') }}"
                                    style="{{ Route::currentRouteName() == 'about_home_Show' ? 'color: orange;' : '' }}">
                                    Sustainability
                                </a></li>
                                <li><a href="{{ route('about_image_Show') }}"
                                    style="{{ Route::currentRouteName() == 'about_image_Show' ? 'color: orange;' : '' }}">
                                    Principles Image
                                </a></li>
                         
                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'banner_Show' || Route::currentRouteName() == 'banner_add'
                        || Route::currentRouteName() == 'banner_edit'  || Route::currentRouteName() == 'about_home_Show' 
                        || Route::currentRouteName() == 'about_home_edit' || Route::currentRouteName() == 'about_image_edit' || Route::currentRouteName() == 'about_image_Show'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>About us</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            <li><a href="{{ route('admin.about_us_details_show') }}"
                                    style="{{ Route::currentRouteName() == 'banner_Show' ? 'color: orange;' : '' }}">Details
                                </a></li>
                                <li><a href="{{ route('admin.about_us_portfolio_show') }}"
                                    style="{{ Route::currentRouteName() == 'about_home_Show' ? 'color: orange;' : '' }}">
                                    Portfolio
                                </a></li>
                                <li><a href="{{ route('admin.about_us_our_team_show') }}"
                                    style="{{ Route::currentRouteName() == 'about_image_Show' ? 'color: orange;' : '' }}">
                                    Our Team
                                </a></li>
                         
                        </ul>
                    </li>
                    
                    <li
                        class="{{ Route::currentRouteName() == 'product_category_Show' || Route::currentRouteName() == 'product_category_add'
                        || Route::currentRouteName() == 'product_category_edit' || Route::currentRouteName() == 'product_add' || Route::currentRouteName() == 'product_edit' || Route::currentRouteName() == 'product_list'
                        || Route::currentRouteName() == 'product_application_Show' || Route::currentRouteName() == 'product_application_add' || Route::currentRouteName() == 'product_application_edit'
                        || Route::currentRouteName() == 'product_sub_application_add' || Route::currentRouteName() == 'product_sub_application_edit' || Route::currentRouteName() == 'product_application_category_add' || Route::currentRouteName() == 'product_application_category_edit'
                        || Route::currentRouteName() == 'product_brands_Show' || Route::currentRouteName() == 'product_brands_add' || Route::currentRouteName() == 'product_brands_edit' || Route::currentRouteName() == 'brands_application_add' || Route::currentRouteName() == 'brands_application_edit'
                        || Route::currentRouteName() == 'brands_category_add' || Route::currentRouteName() == 'brands_category_edit' || Route::currentRouteName() == 'list_application_add' || Route::currentRouteName() == 'list_application_edit' || Route::currentRouteName() == 'brand_application_add' || Route::currentRouteName() == 'brand_application_edit'  ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Products</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            <li>
                                <a href="{{ route('product_brands_Show') }}"
                                    style="{{ Route::currentRouteName() == 'product_brands_Show' ? 'color: orange;' : '' }}">Product-Brands
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('product_application_Show') }}"
                                    style="{{ Route::currentRouteName() == 'product_application_Show' ? 'color: orange;' : '' }}">Product-Application
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('product_category_Show') }}"
                                    style="{{ Route::currentRouteName() == 'product_category_Show' ? 'color: orange;' : '' }}">Product-Category
                                </a>
                            </li>



                        </ul>
                    </li>

                    <li class="{{ Route::currentRouteName() == 'event_news_Show' || Route::currentRouteName() == 'event_news_add'
                          || Route::currentRouteName() == 'event_news_edit'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Events</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            <li><a href="{{ route('event_news_Show') }}"
                                    style="{{ Route::currentRouteName() == 'event_news_Show' ? 'color: orange;' : '' }}">Event-News
                                </a></li>


                        </ul>
                    </li>

                    
                    <li class="{{ Route::currentRouteName() == 'admin.solutions_admin_show' || Route::currentRouteName() == 'admin.solutions_admin_show'
                        || Route::currentRouteName() == 'admin.solutions_admin_show'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Solutions</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            
                            <li><a href="{{route('admin.solutions_admin_show')}}"
                                    style="{{ Route::currentRouteName() == 'admin.solutions_admin_show' ? 'color: orange;' : '' }}">Details
                                    
                                </a></li>
                            

                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.list_seo_tags' || Route::currentRouteName() == 'admin.show_add_seo_tags'
                        || Route::currentRouteName() == 'admin.view_seo_tags_details'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Career</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            
                            <li><a href="{{route('admin.grow_with_us')}}"
                                    style="{{ Route::currentRouteName() == 'admin.list_seo_tags' ? 'color: orange;' : '' }}">Grow with us (Description)
                                    
                                </a></li>
                            <li><a href="{{route('admin.grow_with_us_images_show')}}"
                                    style="{{ Route::currentRouteName() == 'admin.list_seo_tags' ? 'color: orange;' : '' }}">Grow with us (Images)
                                    
                                </a></li>
                            <li><a href="{{route('admin.job_opening_show')}}"
                                    style="{{ Route::currentRouteName() == 'admin.list_seo_tags' ? 'color: orange;' : '' }}">Jobs Openings
                                    
                                </a></li>
                                <li><a href="{{route('admin.life_at_capequi_show')}}"
                                    style="{{ Route::currentRouteName() == 'admin.life_at_capequi_show' ? 'color: orange;' : '' }}">Life at Capequi
                                    
                                </a></li>
                            <li><a href=""
                                    style="{{ Route::currentRouteName() == 'admin.show_add_seo_tags' ? 'color: orange;' : '' }}">Submissions
                                    
                                </a></li>

                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'sustainability_admin_show' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('sustainability_admin_show') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Sustainability</span></a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.admin_contact_us_show' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('admin.admin_contact_us_show') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Contact us</span></a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.list_seo_tags' || Route::currentRouteName() == 'admin.show_add_seo_tags'
                        || Route::currentRouteName() == 'admin.view_seo_tags_details'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>SEO</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            <li><a href="{{ route('admin.list_seo_tags') }}"
                                    style="{{ Route::currentRouteName() == 'admin.list_seo_tags' ? 'color: orange;' : '' }}">List
                                    SEO Tags
                                </a></li>
                            <li><a href="{{ route('admin.show_add_seo_tags') }}"
                                    style="{{ Route::currentRouteName() == 'admin.show_add_seo_tags' ? 'color: orange;' : '' }}">Add
                                    SEO Tags
                                </a></li>

                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.image_gallery_show' || Route::currentRouteName() == 'admin.image_gallery_show'
                        || Route::currentRouteName() == 'admin.image_gallery_show'   ? 'current' : '' }}">
                        <a class="waves-effect parent-item js__control" href="#">
                            <i class="menu-icon mdi mdi-home"></i><span>Image Gallery</span>
                            <span class="menu-arrow fa fa-angle-down"></span>
                        </a>
                        <ul class="sub-menu js__content">
                            
                            <li><a href="{{route('admin.image_gallery_show')}}"
                                    style="{{ Route::currentRouteName() == 'admin.image_gallery_show' ? 'color: orange;' : '' }}">All Images
                                    
                                </a></li>
                            

                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'inner_page_banner_Show' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('inner_page_banner_Show') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Inner Page Banners</span></a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.footer_content_show' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('admin.footer_content_show') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Footer Content</span></a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'admin.admin_contact_us_submission_list_show' ? 'current' : '' }}">
                        <a class="waves-effect" href="{{ route('admin.admin_contact_us_submission_list_show') }}"><i
                                class="menu-icon mdi mdi-view-dashboard"></i><span>Contact us Submission</span></a>
                    </li>




                </ul>
                <!-- /.menu js__accordion -->
            </div>
            <!-- /.navigation -->
        </div>
        <!-- /.content -->
    </div>
    <!-- /.main-menu -->

    <div class="fixed-navbar" style="
    color: red;">
        <div class="pull-left">
            <button type="button"
                class="menu-mobile-button glyphicon glyphicon-menu-hamburger js__menu_mobile"></button>
            <h1 class="page-title">Dashboard</h1>
            <!-- /.page-title -->
        </div>
        <!-- /.pull-left -->
        <div class="pull-right">

            <div class="ico-item">
                <img src="{{ asset('public/assets/images/power-on.png') }}" alt="" class="ico-img">
                <ul class="sub-ico-item">

                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                        </form>
                    </li>
                </ul>
                <!-- /.sub-ico-item -->
            </div>
            <!-- /.ico-item -->
        </div>
        <!-- /.pull-right -->
    </div>
    <!-- /.fixed-navbar -->




    <div id="wrapper">
        <div class="main-content">
            <div class="row">

                @yield('content')
            </div>
            <!-- /.row -->
            <!-- <footer class="footer">
			<ul class="list-inline" style="margin-left: 289px;">
				<li>Pramukh Developers © <?php echo date("Y"); ?>.</li>
				<li><a href="#">Privacy</a></li>
				<li><a href="#">Terms</a></li>
				<li><a href="#">Help</a></li>
			</ul>
		</footer> -->
        </div>
        <!-- /.main-content -->
    </div>
    <!--/#wrapper -->
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
		<script src="assets/script/html5shiv.min.js"></script>
		<script src="assets/script/respond.min.js"></script>
	<![endif]-->
    <!-- 
	================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="{{asset ('public/assets/scripts/jquery.min.js') }}"></script>
    <script src="{{ asset('public/assets/scripts/modernizr.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/nprogress/nprogress.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/sweet-alert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/waves/waves.min.js') }}"></script>
    <!-- Full Screen Plugin -->
    <script src="{{ asset('public/assets/plugin/fullscreen/jquery.fullscreen-min.js') }}"></script>

    <!-- Google Chart -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <!-- chart.js Chart -->
    <script src="{{ asset('public/assets/plugin/chart/chartjs/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/scripts/chart.chartjs.init.min.js') }}"></script>

    <!-- FullCalendar -->
    <script src="{{ asset('public/assets/plugin/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/fullcalendar/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('public/assets/scripts/fullcalendar.init.js') }}"></script>

    <!-- Sparkline Chart -->
    <script src="{{ asset('public/assets/plugin/chart/sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('public/assets/scripts/chart.sparkline.init.min.js') }}"></script>

    <script src="{{ asset('public/assets/scripts/main.min.js') }}"></script>
    <script src="{{ asset('public/assets/color-switcher/color-switcher.min.js') }}"></script>

    <!-- data table -->
    <script src="{{ asset('public/assets/plugin/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/datatables/media/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugin/datatables/extensions/Responsive/js/dataTables.responsive.min.js') }}">
    </script>
    <script src="{{ asset('public/assets/plugin/datatables/extensions/Responsive/js/responsive.bootstrap.min.js') }}">
    </script>
    <script src="{{ asset('public/assets/scripts/datatables.demo.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success-sms'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session("success-sms") }}',
        });
    </script>
    @endif



    <!-- ck editor -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-s6sCJ0EXs6KwQFB6Pv7BlK39V9yzwbT9lCjyBjy/CwI=" crossorigin="anonymous"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.0/classic/ckeditor.js"></script>


<script>
        // Initialize CKEditor on the textarea with ID 'editor'
        // ClassicEditor
        //     .create(document.querySelector('#editor'))
        //     .catch(error => {
        //         console.error(error);
        //     });
    </script>
    
<script>
        // Initialize CKEditor on the textarea with ID 'editor'
        ClassicEditor
            .create(document.querySelector('#editor2'))
            .catch(error => {
                console.error(error);
            });
    </script>
<script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', '|',
                    'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                    'insertTable', 'imageUpload','imageInsert', 'mediaEmbed', '|',
                    'undo', 'redo', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'highlight', '|',
                    'alignment', 'indent', 'outdent', '|',
                    'code', 'codeBlock', '|',
                    'specialCharacters', '|',
                    'subscript', 'superscript', '|',
                    'findAndReplace', '|',
                    'fullScreen', '|',
                    'preview', '|',
                    'print'
                ],
                image: {
                    toolbar: [
                        'imageTextAlternative', '|',
                        'imageStyle:full', 'imageStyle:side'
                    ]
                },
                imageInsert: {
                    options: {
                        // This makes the image insert functionality available
                        // Options can include whether to allow pasting from clipboard, etc.
                    }
                },
                table: {
                    contentToolbar: [
                        'tableColumn', 'tableRow', 'mergeTableCells'
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
        
        
        
        
        //custom
        
// Custom plugin for inserting an image via URL


    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor1'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', '|',
                    'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                    'insertTable', 'imageUpload','imageInsert', 'mediaEmbed', '|',
                    'undo', 'redo', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'highlight', '|',
                    'alignment', 'indent', 'outdent', '|',
                    'code', 'codeBlock', '|',
                    'specialCharacters', '|',
                    'subscript', 'superscript', '|',
                    'findAndReplace', '|',
                    'fullScreen', '|',
                    'preview', '|',
                    'print'
                ],
                image: {
                    toolbar: [
                        'imageTextAlternative', '|',
                        'imageStyle:full', 'imageStyle:side'
                    ]
                },
                imageInsert: {
                    options: {
                        // This makes the image insert functionality available
                        // Options can include whether to allow pasting from clipboard, etc.
                    }
                },
                table: {
                    contentToolbar: [
                        'tableColumn', 'tableRow', 'mergeTableCells'
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
        
        
        
        
        //custom
        
// Custom plugin for inserting an image via URL


    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor4'), {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', '|',
                    'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                    'insertTable', 'imageUpload','imageInsert', 'mediaEmbed', '|',
                    'undo', 'redo', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'highlight', '|',
                    'alignment', 'indent', 'outdent', '|',
                    'code', 'codeBlock', '|',
                    'specialCharacters', '|',
                    'subscript', 'superscript', '|',
                    'findAndReplace', '|',
                    'fullScreen', '|',
                    'preview', '|',
                    'print'
                ],
                image: {
                    toolbar: [
                        'imageTextAlternative', '|',
                        'imageStyle:full', 'imageStyle:side'
                    ]
                },
                imageInsert: {
                    options: {
                        // This makes the image insert functionality available
                        // Options can include whether to allow pasting from clipboard, etc.
                    }
                },
                table: {
                    contentToolbar: [
                        'tableColumn', 'tableRow', 'mergeTableCells'
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
        
        
        
        
        //custom
        
// Custom plugin for inserting an image via URL


    </script>
    <script type="text/javascript">
        function showDiv(select) {
            if (select.value == 1) {
                document.getElementById('hidden_div').style.display = "block";
            } else {
                document.getElementById('hidden_div').style.display = "none";
            }
        }
    </script>
    
    <script>
        // $(() => {
        //     CKEDITOR.config.toolbar = [{
        //             name: 'clipboard',
        //             groups: ['clipboard', 'undo'],
        //             items: ['Undo', 'Redo']
        //         },
        //         {
        //             name: 'links',
        //             items: ['Link', 'Unlink']
        //         },
        //         {
        //             name: 'insert',
        //             items: ['Image', 'Table']
        //         },
        //         {
        //             name: 'basicstyles',
        //             groups: ['basicstyles', 'cleanup'],
        //             items: ['Bold', 'Italic', 'Underline']
        //         },
        //         {
        //             name: 'paragraph',
        //             groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
        //             items: ['NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter',
        //                 'JustifyRight',
        //                 'JustifyBlock'
        //             ]
        //         },
        //         {
        //             name: 'styles',
        //             items: ['FontSize']
        //         },
        //         {
        //             name: 'colors',
        //             items: ['TextColor']
        //         },
        //         {
        //             name: 'others',
        //             items: ['-']
        //         },
        //         {
        //             name: 'document',
        //             items: ['Source']
        //         },
        //     ];
        //     CKEDITOR.on('dialogDefinition', function (ev) {
        //         // Take the dialog name and its definition from the event data.
        //         var dialogName = ev.data.name;
        //         var dialogDefinition = ev.data.definition;
        //         if (dialogName == 'link') {
        //             // Get a reference to the "Link Info" tab.
        //             var targetTab = dialogDefinition.getContents('target');
        //             // Set the default value for the URL field.
        //             //         var urlField = infoTab.get( 'url' );
        //             //         urlField[ 'default' ] = 'www.example.com';

        //             //         var linkTpyeField = infoTab.get('linkType');
        //             //         linkTpyeField['items'] = [["URL", 'url']];
        //             // 重写target 效果
        //             var targetField = targetTab.elements[0].children[0];

        //             targetField['items'] = [
        //                 ["New Window (_blank)", "_blank"]
        //             ];
        //             targetField['default'] = '_blank';
        //             // 隐藏advance
        //             var advancedtab = dialogDefinition.getContents("advanced");
        //             advancedtab['hidden'] = true;
        //             //
        //             //
        //             //

        //         } else if (dialogName === 'image') {
        //             var imageInfo = dialogDefinition.getContents('info');
        //             console.log('ccc', imageInfo)
        //         }
        //     });
        //     document.querySelectorAll('.editor').forEach((element) => {
        //         CKEDITOR.replace(element);
        //     });
        // });
    </script>

</body>

</html>