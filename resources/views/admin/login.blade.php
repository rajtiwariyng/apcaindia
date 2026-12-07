<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Admin Login - APCA India</title>
 <!-- <link rel="icon" href="{{url('/')}}/favicon.ico" type="image/x-icon"> -->
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{url('/')}}/admin_assets/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/admin.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{url('/')}}/admin_assets/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <!-- <link rel="stylesheet" href="{{url('/')}}/admin_assets/Ionicons/css/ionicons.min.css"> -->
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/AdminLTE.min.css">
  <!-- iCheck -->


  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700&display=swap">
<style type="text/css">
  body, h1, h2, h3, h4, h5, h6, .btn, input { font-family: 'Libre Franklin', 'Helvetica Neue', Arial, sans-serif; }
  .z-depth-2{
    background: #fff;
        -webkit-box-shadow: 0 4px 5px 0 rgb(0 0 0 / 14%), 0 1px 10px 0 rgb(0 0 0 / 12%), 0 2px 4px -1px rgb(0 0 0 / 30%);
    box-shadow: 0 4px 5px 0 rgb(0 0 0 / 14%), 0 1px 10px 0 rgb(0 0 0 / 12%), 0 2px 4px -1px rgb(0 0 0 / 30%);
}
  }
  .errors{
    font-size: 14px;
  }
  .errors::-webkit-input-placeholder { /* Chrome/Opera/Safari */
   color: red !important;
  }
  .errors::-moz-placeholder { /* Firefox 19+ */
   color: red !important;
  }
  .errors:-ms-input-placeholder { /* IE 10+ */
   color: red;
  }
  .errors:-moz-placeholder { /* Firefox 18- */
   color: red !important;
  }
  .errors_selectbox
  {
   color:red !important;
  }
  .textarea-pading{
    padding-bottom: 4px !important;
  }
  .dos-comingsoon .footer-animate-logo img{
    margin: auto;
  }
</style>
</head>

<style>
  .ti-login-flexbox{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 70vh;
  }
  .ti-login-flexbox .ti-login-form .form-group label{
    display: block;
  }
  .ti-login-flexbox .ti-login-form .form-group .form-control{
    padding: 3px 5px;
    height: 45px;
    border-radius: 0;
    box-shadow: none;
    font-weight: normal;
  }
  .ti-login-flexbox .ti-login-form{
    max-width: 400px;
    padding: 30px;
    
    width: 100%;
  }
  .ti-login-flexbox .ti-login-form .form-group .request-btn{
    border: 2px solid #0f53b7;
    color: #0f53b7;
    background: none;
    border-radius: 0;
    text-transform: uppercase;
    font-size: 16px;
    padding: 11px 25px;
    margin-top: 30px;
    text-align: center;
    -webkit-transition: all .2s ease-in-out;
    -o-transition: all .2s ease-in-out;
    transition: all .2s ease-in-out;
  }
  .ti-login-flexbox .ti-login-form .form-group .request-btn button{
    background: #fff;
    text-align: center;
    border: 0;
  }
  .ti-login-flexbox .ti-login-form .form-group .request-btn:hover button{
    color: #fff;
    background: transparent;
  }
  .ti-login-flexbox .ti-login-form .form-group .request-btn:hover{
    background: #0f53b7 none repeat scroll 0 0;
    color: #ffffff;
  }
  .logo-admin{
    margin-top: 5%;
    margin-bottom: 10%;
    text-align: center;

  }
  .logo-admin img{
    width: 50%;
  }
  .mt-2{
    margin-top: 10%;
  }
  /* 2026-12-07: the photo always covers the whole screen (it was 1420px wide with no size, so wide screens showed
     white strips and short/narrow screens cut it); the card is centred and the page scrolls only if it is taller. */
  html, body.login-admin { min-height: 100%; }
  .login-admin{
    /* APCA India graduation photo (was bg-login.jpg: an APCA Malaysia chef), with a light navy tint so the card stands out */
    background: linear-gradient(rgba(12,22,104,.35), rgba(12,22,104,.35)), #0c1668 url("{{url('/')}}/bg-login-india.jpg") no-repeat center center;
    background-size: cover;
    min-height: 100vh;
  }
  .ti-login-flexbox { height: auto; min-height: 100vh; padding: 24px 0; }
  .ti-login-flexbox .ti-login-form.mt-2 { margin-top: 0; }
  .logo-admin { margin: 0 0 28px; }
  .logo-admin img { width: 50%; max-width: 200px; }
  .pw-wrap { position: relative; display: block; }
  .pw-wrap .form-control { padding-right: 44px !important; }
  .pw-toggle { position: absolute; top: 0; right: 0; width: 44px; height: 45px; border: 0; background: none; color: #6b6f80; cursor: pointer; }
  .pw-toggle:hover, .pw-toggle:focus { color: #111f90; outline: none; }
  @media (max-width: 480px) {
    .ti-login-flexbox .ti-login-form { padding: 24px 20px; }
  }
</style>
<body class="login-admin">
<div class="ti-login-main">
  <div class="container">
    <div class="ti-login-flexbox">
      <div class="ti-login-form z-depth-2 mt-2">
        <div class="logo-admin"><img src="{{url('/')}}/assets/images/apca-india-blue.png" alt="APCA India"></div>
        <form id="userloginadmin" method="POST" onsubmit="return loginFunction();" >
          {{csrf_field()}}
          <div class="form-group">
            <label for="">Email Address<span>*</span></label>
            <label for="" class="email">
            <input  type="email" class="form-control" maxlength="100" id="email" name="email" placeholder="Enter your email" autocomplete="username" autofocus>

             </label>
          </div>
          <div class="form-group">
            <label for="">Password<span>*</span></label>
            <label for="" class="passowrd">
      
              <span class="pw-wrap">
                <input  type="password" class="form-control" name="password" id="password" placeholder="Enter password" maxlength="100" autocomplete="current-password">
                <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password" title="Show password"><i class="fa fa-eye"></i></button>
              </span>
            </label>
          
          </div>
          <div class="form-group">
          <div id="loginerror" style="color:#ff0000;text-align: center;">@if(request()->query('expired'))<span style="color:#8a5a00">You were signed out after {{ \App\Http\Middleware\AuthenticateAdmin::IDLE_MINUTES / 60 }} hours without activity. Please log in again.</span>@endif</div>
            <label for="" class="ti-signin">
            <div class="request-btn hvr-sweep-to-right"><button type="submit">LOG IN</button></div>
             <!--  <a href="influencers-profile.html" class="hvr-sweep-to-right">Sign in</a>  -->
            </label>
          </div>
         
        </form>
      </div>
    </div>
  </div>
</div>
<script src="{{url('/')}}/assets/js/jquery.min.js"></script>

<script>
        function loginFunction()
        {
            var email =document.getElementById("email").value.trim();
            var strUserEml=email.toLowerCase();
            var password =document.getElementById("password").value.trim();
            var filter=/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/; // 2026-12-07: the old pattern rejected valid addresses (e.g. long domain endings); the server checks again
            var PswFilter = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[^\w\s]).{8,}$/;

            if(email=="")
            {
            
              $("#email").css("border", "#ff0000 solid 1px");
                document.getElementById("email").focus();
                $('#email').attr("placeholder", "Enter your email");
                $("#email").addClass( "errors" );
                return false;
            }
            else if(!filter.test(strUserEml)) 
            {
                document.getElementById('email').style.borderColor='#ff0000';
                document.getElementById("email").focus();
                $('#email').val('');
                $('#email').attr("placeholder", "Invalid E-mail");
                $("#email").addClass( "errors" );
                return false;
            }
            else
            {
                $("#email").css("border", "#eaeaea solid 1px");   
                  
            }
            if(password=="")
              {
                $("#password").css("border", "#ff0000 solid 1px");
                document.getElementById("password").focus();
                $('#password').val('');
                $('#password').attr("placeholder", "Enter password");
                $("#password").addClass( "errors" );
                return false;
              }
            else
              {
                 $("#password").css("border", "#eaeaea solid 1px");  
              }
        
      /*         var loginformdata = new FormData($('#userloginadmin')[0]);
                loginformdata.append('email', email);
                loginformdata.append('password', password);*/
                 document.getElementById("loginerror").innerHTML="<i class='fa fa-spinner fa-spin' style='font-size:24px;color: #1a4f52;'></i>";
               //  var loginformdata={'email':email,'password':password}      
          //  console.log(loginformdata);
                $.ajax({
                   headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                  type: 'POST',
                  url: "{{ url('/admin/login_check') }}",
                  data:{'email':email,'password':password} ,
                 
                  success:function(response) 
                  {                  
                    // console.log(response);
                   var status=response.status;
                var msg=response.msg;
                if(status==200)
                {
                    $('#loginerror').css('color','green');
                  document.getElementById("loginerror").innerHTML=response.msg;
                  var path="{{url('/admin/dashboard')}}";
                  setTimeout(function() { window.location=path; }, 1000);
                            
                }
                 else if(status==401)
                {
                    $('#loginerror').css('color','red');
                    document.getElementById("loginerror").innerHTML=msg;
                }
                  else {
        
                  }
              },
                  // 2026-12-07: a page left open too long (expired security token) or a server error used to spin forever
                  error: function (xhr) {
                    $('#loginerror').css('color','red');
                    document.getElementById("loginerror").innerHTML = xhr.status == 419
                      ? 'This page has expired. Please <a href="" onclick="location.reload();return false;">reload it</a> and log in again.'
                      : 'Something went wrong. Please try again.';
                  }
            });
            
           
          return false;
        }
        // Show / hide password (2026-12-07)
        $('#pwToggle').on('click', function () {
          var $p = $('#password'), show = $p.attr('type') === 'password';
          $p.attr('type', show ? 'text' : 'password');
          $(this).attr({'aria-label': show ? 'Hide password' : 'Show password', title: show ? 'Hide password' : 'Show password'})
            .find('i').toggleClass('fa-eye', !show).toggleClass('fa-eye-slash', show);
        });
          </script>

</body>
</html>