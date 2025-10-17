<!doctype html>
<html lang="en">

    <head>
    
        <meta charset="utf-8">
        <title>Login | Foxia - Responsive Bootstrap 5 Admin Dashboard</title>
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

    <body>

        <!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <input type="hidden" id="_token" name="_token" value="{{csrf_token()}}">
        <!-- Begin page -->
        <div class="accountbg"></div>
        <div class="account-pages mt-5 pt-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-5 col-xl-4">
                        <div class="card">
                            <div class="card-body">
              
                                <div class="p-3">
                                        <div class="mb-3">
                                            <label class="form-label" for="username">Email</label>
                                            <input type="email" class="form-control" id="email" placeholder="Enter username">
                                        </div>
    
                                        <div class="mb-3">
                                            <label class="form-label" for="userpassword">Password</label>
                                            <input type="password" class="form-control" id="password" placeholder="Enter password">
                                        </div>
    
                                        <div class="row mt-4">
                                            <div class="col-sm-6 text-end">
                                                <button class="btn btn-primary w-md waves-effect waves-light" type="button" id="btn-login" onclick="submitLogin()">Log In</button>
                                                <span id="labelInvalid" style="display: none;font-weight: bolder;color:red;">Invalid Login</span>
                                            </div>
                                        </div>
                                </div>
    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                             
        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <script src="assets/js/app.js"></script>
        <script type="text/javascript">
            function submitLogin(){
                var request = $.ajax({
                    url : "/api/login",
                    data : {
                        email : $("#email").val(),
                        password : $("#password").val()
                    },
                    type : "post",
                    dataType : "json",
                    headers : {
                        "X-CSRF-Token" : $("#_token").val()
                    }
                });

                request.done(function(response){
                    if ( response.status == 200){
                        window.location.href = "/";
                        localStorage.setItem("token", response.access_token);
                    }else{
                        alert(response.messages);
                    }
                });

                request.fail(function(response){
                    alert("Invalid Login");
                })
            }
        </script>
    </body>
</html>
