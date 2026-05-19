<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 2 | Registration Page</title>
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
  <link rel="stylesheet" href="/css/style.css">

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
<div class="register-box" style="margin : 20px auto;">
    <div class="register-logo">
        <h1>
            <img src="https://magnusjobfair.com/template/images/square-logo.png" height="60" style="vertical-align:middle;">
            <span class="text-blue text-bold">MAGNUS</span>
            <span class="text-red text-bold">JOB</span>
            <span class="text-yellow text-bold">FAIR</span>
        </h1>
    </div>
    <div class="register-box-body">
        <p class="login-box-msg">Register a new employer account</p>
        @if(Session::has('success'))
        <div class="alert alert-success">
            <a href="" data-dismiss="alert" class="close">&times;</a>
            {{ Session::get('success') }}
        </div>
        @endif
        <form action="{{ route('new-employer') }}" method="POST">
            {{ csrf_field() }}
            <div class="form-group">
                <label for="">Company Name</label>
                <input type="text" name="company" required class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Office Address</label>
                <input type="text" name="office_address" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Contact Person</label>
                <input type="text" name="contact_person" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Position</label>
                <input type="text" name="position" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Department</label>
                <input type="text" name="department" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Mobile Number</label>
                <input type="text" name="mobile" class="form-control input-sm">
            </div>
            <div class="form-group">
                <div class="row">
                  <div class="col-sm-8">
                    <label for="">Landline</label>
                    <input type="text" name="landline" class="form-control input-sm">
                  </div>
                  <div class="col-sm-4">
                    <label for="">Ext</label>
                    <input type="text" name="ext" class="form-control input-sm">
                  </div>
                </div>
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" required class="form-control input-sm">
            </div>
            <div class="form-group">
                <label for="">Is your company registered in:</label>
                <div>
                  <input type="radio" name="registered_in" value="SEC"> SEC &emsp;
                  <input type="radio" name="registered_in" value="DTI"> DTI &emsp;
                  <input type="radio" name="registered_in" value="CDA"> CDA &emsp;
                  <input type="radio" name="registered_in" value="Unregistered"> Unregistered
                </div>
            </div>
            <div class="form-group">
              <button class="btn btn-primary btn-sm btn-block">
                <i class="fa fa-check"></i> Submit
              </button>
            </div>
        </form>
        <a href="{{ route('login') }}" class="text-center">I already have a membership</a>
    </div>
  <!-- /.form-box -->
</div>
<!-- /.register-box -->

<!-- jQuery 3 -->
<script src="/template/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="/template/plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    });
  });
</script>
</body>
</html>
