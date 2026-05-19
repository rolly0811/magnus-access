<!DOCTYPE html>
<html>
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>MAGNUS JOB FAIR | Log-In</title>
      <!-- Tell the browser to be responsive to screen width -->
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
      <!-- Bootstrap 3.3.7 -->
      <link rel="stylesheet" href="/template/bower_components/bootstrap/dist/css/bootstrap.min.css">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="/template/bower_components/font-awesome/css/font-awesome.min.css">
      <!-- Ionicons -->
      <link rel="stylesheet" href="/template/bower_components/Ionicons/css/ionicons.min.css">
      <!-- Theme style -->
      <link rel="stylesheet" href="/template/dist/css/AdminLTE.min.css">
      <!-- iCheck -->
      <link rel="stylesheet" href="/template/plugins/iCheck/square/blue.css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->

      <!-- Google Font -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    </head>
    <body class="hold-transition register-page">
      <div class="register-box">
        <div class="register-logo">
          <h1>
            <img src="https://magnusjobfair.com/template/images/square-logo.png" height="60" style="vertical-align:middle;">
            <span class="text-blue text-bold">MAGNUS</span>
            <span class="text-red text-bold">JOB</span>
            <span class="text-yellow text-bold">FAIR</span>
          </h1>
        </div>

        <div class="register-box-body">
          @if($errors->any())
            <div class="alert alert-danger">
              <a class="close" data-dismiss="alert">&times;</a>
              {{ $errors->first() }}
            </div>
          @endif
          <p class="login-box-msg">Reset Password</p>

          <form action="{{ route('forgot-password') }}" method="post">
            <div class="form-group has-feedback">
              <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}">
              <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            {{ csrf_field() }}
            <button class="btn btn-sm btn-primary btn-block"><i class="fa fa-check"></i> Submit</button>
            <br>
            <div class="text-center"><a href="/login">Back to Login</a></div>
          </form>
        </div>
        <!-- /.form-box -->
      </div>
      <!-- /.register-box -->

      <!-- jQuery 3 -->
      <script src="/template/bower_components/jquery/dist/jquery.min.js"></script>
      <script src="/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>

