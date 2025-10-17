<!doctype html>
<html lang="en">

    <head>
    
        <meta charset="utf-8">
        <title>Baisc Tables | Foxia - Responsive Bootstrap 5 Admin Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
        <meta content="Themesbrand" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">
    
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">
    
    </head>

    <body data-sidebar="colored">


        <!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>

        <!-- Begin page -->
        <div id="layout-wrapper">

            <header id="page-topbar">
                <div class="d-flex">
                    <div class="navbar-brand-box text-center">
                        <a href="index.html" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="assets/images/logo-sm.png" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="assets/images/logo.png" alt="" height="20">
                            </span>
                        </a>
                        <a href="index.html" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="assets/images/logo-sm.png" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="assets/images/logo_dark.png" alt="" height="20">
                            </span>
                        </a>
                    </div>

                    <div class="navbar-header">    
                        <button type="button" class="button-menu-mobile waves-effect" id="vertical-menu-btn">
                            <i class="mdi mdi-menu"></i>
                        </button> 
                       
                    </div>    
                </div>    
            </header>

            <!-- ========== Left Sidebar Start ========== -->
            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            
                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>
            <!-- Left Sidebar End -->


            


            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Selamat Datang, <strong><span id="label-data"></span></strong></h6><br/>
                                        <h4 class="card-title">Gudang</h4>
                                        <table class="table table-bordered" style="width:50%;">
                                            <tr>
                                                <td style="background-color: grey;">Username</td>
                                                <td><input type="text" class="form-control" id="username"></td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: grey;">Email</td>
                                                <td><input type="text" class="form-control" id="email"></td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: grey;">Group Akses</td>
                                                <td>
                                                    <select class="form-control" style="width:100%" id="group-access"></select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: grey;">&nbsp;</td>
                                                <td><button class="btn btn-info" onclick="submitUser()">Submit</button></td>
                                            </tr>
                                        </table>
                                        <br/>
                                        <div class="table-responsive">
                                            <table class="table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Username</th>
                                                        <th>Email</th>
                                                        <th>Akses</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="list-users">
                                                
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- end col -->

                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                
                <footer class="footer text-center">
                    © <script>document.write(new Date().getFullYear())</script> Foxia <span class="d-none d-sm-inline-block"> - Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand.</span>
                </footer>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->
            
        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <script src="assets/js/app.js"></script>
        @include("js")
        <script type="text/javascript">
            $(document).ready(function(){
                getUsers();
                getGroupAkses();
            });

            function getGroupAkses(){
                var request = $.ajax({
                    url : "/api/modules",
                    type : "get",
                    dataType : "json",
                    headers : {
                        'X-CSRF-Token' : $("#_token").val(),
                        'Authorization' : "Bearer " + api_key
                    }
                });

                request.done(function(response){
                    if ( response.status == 200 ){
                        var htmlModules = "";
                        $.each(response.data, function(i, item){
                            htmlModules += "<option value='" + item.id + "'>" + item.modules.name + "</option>";
                        });
                        $("#group-access").html(htmlModules);
                    }
                });
            }

            function submitUser(){
                if ( confirm("Apakah anda yakin ingin menyimpan data ini ?")){
                    var request = $.ajax({
                        url : "/api/register",
                        type : "post",
                        dataType : "json",
                        headers : {
                            'X-CSRF-Token' : $("#_token").val(),
                            'Authorization' : "Bearer " + api_key
                        },
                        data : {
                            username : $("#username").val(),
                            email : $("#email").val(),
                            group_id : $("#group-access").val()
                        }
                    });

                    request.done(function(response){
                        if ( response.status == 200 ){
                            alert("Data sudah disimpan");
                            window.location.reload();
                        }
                    });
                }else{
                    return false;
                }
            }

            function getUsers(){
                var request = $.ajax({
                    url : "/api/users",
                    type : "get",
                    dataType : "json",
                    headers : {
                        'X-CSRF-Token' : $("#_token").val(),
                        'Authorization' : "Bearer " + api_key
                    }
                });

                request.done(function(response){
                    if ( response.status == 200 ){
                        var htmlUsers = "";
                        $.each(response.data, function(i, item){
                            htmlUsers += "<tr>";
                            htmlUsers += "<td>" + parseInt(i + 1) + "</td>";
                            htmlUsers += "<td>" + item.name + "</td>";
                            htmlUsers += "<td>" + item.email + "</td>";

                            var modules = "";
                            $.each(item.modules, function(j, itemJ){
                                modules += itemJ.privilege.modules.name + ",";
                            });

                            htmlUsers += "<td>" + modules + "</td>";
                            htmlUsers += "</tr>";
                        });
                        $("#list-users").html(htmlUsers);
                    }
                });
            }
        </script>
    </body>
</html>
