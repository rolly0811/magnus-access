<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html ng-app="app">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>MAGNUS JOB FAIR</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="/template/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="/template/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="/template/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/template/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="/template/dist/css/skins/skin-blue.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <link rel="stylesheet" type="text/css" href="/css/style.css">

  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <script type="text/javascript" src="https://code.angularjs.org/1.8.2/angular-sanitize.min.js"></script>
  <script type="text/javascript" src="/js/angular/ui-bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/angular/app-{{ Auth::user()->account_type }}.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/featured-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/company-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/finance-company-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/project-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/finance-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/event-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/client-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/employer-registration-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/applicant-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/user-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/blocklist-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/newsfeed-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/career-manager-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/poster-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/school-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/other-settings-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/profile-controller.js"></script>
  <script type="text/javascript" src="/js/angular/controllers/f2f-attendees-controller.js"></script>

  @if(Auth::user()->account_type == 'career-manager')
  <script type="text/javascript" src="/js/angular/controllers/virtual-event-cm-controller.js"></script>
  @else
  <script type="text/javascript" src="/js/angular/controllers/virtual-event-controller.js"></script>
  @endif

  @if(Auth::user()->account_type == 'school')
  <script type="text/javascript" src="/js/angular/controllers/school-access-controller.js"></script>
  @endif


  <!-- jQuery 3 -->
  <script src="/template/bower_components/jquery/dist/jquery.min.js"></script>
  <base href="/">
</head>
<body class="hold-transition skin-blue sidebar-mini" ng-cloak>
  <div class="wrapper">

    <!-- Main Header -->
    <header class="main-header">

      <!-- Logo -->
      <a href="index2.html" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>M</b>JB</span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>Magnus</b> Job Fair</span>
      </a>

      <!-- Header Navbar -->
      <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>
        <!-- Navbar Right Menu -->
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- Messages: style can be found in dropdown.less-->
            <!-- Notifications Menu -->
            <!-- <li class="dropdown tasks-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-flag-o"></i>
                <span class="label label-danger">9</span>
              </a>
              <ul class="dropdown-menu">
                <li class="header">You have 9 tasks</li>
                <li>
                  <ul class="menu">
                    <li>
                      <a href="#">
                        <h3>
                          Design some buttons
                          <small class="pull-right">20%</small>
                        </h3>
                        <div class="progress xs">
                          <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progressbar"
                               aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                            <span class="sr-only">20% Complete</span>
                          </div>
                        </div>
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="footer">
                  <a href="#">View all tasks</a>
                </li>
              </ul>
            </li> -->
            <!-- User Account Menu -->
            <li class="dropdown user user-menu">
              <!-- Menu Toggle Button -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <!-- The user image in the navbar-->
                <img src="/template/dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
                <!-- hidden-xs hides the username on small devices so only the image appears. -->
                <span class="hidden-xs">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu">
                <!-- The user image in the menu -->
                <li class="user-header">
                  <img src="/template/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">

                  <p>
                    {{ Auth::user()->name }} <br/> {{ Auth::user()->account_type == 'company' ? Auth::user()->company->company_name : ucwords(Auth::user()->account_type) }}
                    <small>Member since {{ date('M d, Y', strtotime(Auth::user()->created_at)) }}</small>
                  </p>
                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="/profile" class="btn btn-default btn-flat">Profile</a>
                  </div>
                  <div class="pull-right">
                    <form action="{{ route('logout') }}" method="POST">
                      {{ csrf_field() }}
                    <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                    </form>
                  </div>
                </li>
              </ul>
            </li>
            <!-- Control Sidebar Toggle Button -->
            <li>
              <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
            </li>
          </ul>
        </div>
      </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">

      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">

        <!-- Sidebar user panel (optional) -->
        <div class="user-panel">
          <div class="pull-left image">
            <img src="/template/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
          </div>
          <div class="pull-left info">
            <p>{{ Auth::user()->name }}</p>
            <!-- Status -->
            @if(Auth::user()->account_type == 'company')
            <a title="{{ Auth::user()->company->company_name }}"><i class="fa fa-circle text-success"></i> 
              {{ strlen(Auth::user()->company->company_name) > 25 ? substr(Auth::user()->company->company_name, 0, 25) . "..." : Auth::user()->company->company_name}}
            </a>
            @else
            <a href="#"><i class="fa fa-circle text-success"></i> {{ ucwords(Auth::user()->account_type) }}</a>
            @endif
          </div>
        </div>

        <!-- search form (Optional) -->
        <form action="#" method="get" class="sidebar-form">
          <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search...">
            <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
          </div>
        </form>
        <!-- /.search form -->

        <!-- Sidebar Menu -->
        <ul class="sidebar-menu" data-widget="tree">
          <li class="header">HEADER</li>
          <!-- Optionally, you can add icons to the links -->
          @if(Auth::user()->account_type == 'admin')
          <li class="{{ Request::is('projects/*') ? 'active' : '' }}"><a href="/projects/requests/list" target="_self"><i class="fa fa-recycle"></i> <span>Project Requests</span></a></li>
          <li class="{{ Request::is('companies/*') ? 'active' : '' }}"><a href="/companies/list" target="_self"><i class="fa fa-home"></i> <span>Companies</span></a></li>
          <li class="{{ Request::is('schools/*') ? 'active' : '' }}"><a href="/schools/list" target="_self"><i class="fa fa-university"></i> <span>Schools</span></a></li>
          <li class="{{ Request::is('employer-registrations') ? 'active' : '' }}"><a href="/employer-registrations" target="_self"><i class="fa fa-user"></i> <span>Employer Registrations</span></a></li>
          <li class="{{ Request::is('events/*') ? 'active' : '' }}"><a href="/events/list" target="_self"><i class="fa fa-calendar"></i> <span>Events</span></a></li>
          <li class="{{ Request::is('featured-companies*') ? 'active' : '' }}"><a href="/featured-companies" target="_self"><i class="fa fa-tasks"></i> <span>Featured</span></a></li>
          <li class="{{ Request::is('virtual-events*') ? 'active' : '' }}"><a href="/virtual-events" target="_self"><i class="fa fa-id-badge"></i> <span>Virtual Events</span></a></li>
          <li class="{{ Request::is('ve-applications*') ? 'active' : '' }}"><a href="/ve-applications" target="_self"><i class="fa fa-id-badge"></i> <span>VE Applications</span></a></li>
          <li class="{{ Request::is('applicants') ? 'active' : '' }}"><a href="/applicants" target="_self"><i class="fa fa-vcard"></i> <span>Applicants</span></a></li>
          <li class="{{ Request::is('applicant-faq*') ? 'active' : '' }}"><a href="/applicant-faq" target="_self"><i class="fa fa-book"></i> <span>Applicant FAQ</span></a></li>
          <li class="{{ Request::is('marketing*') ? 'active' : '' }}"><a href="/marketing" target="_self"><i class="fa fa-info"></i> <span>Marketing Tips</span></a></li>
          <li class="{{ Request::is('users') ? 'active' : '' }}"><a href="/users" target="_self"><i class="fa fa-lock"></i> <span>User Accounts</span></a></li>
          <li class="{{ Request::is('posters*') ? 'active' : '' }}"><a href="/posters" target="_self"><i class="fa fa-image"></i> <span>Posters</span></a></li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-pie-chart"></i>
              <span>Reports</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li class="{{ Request::is('reports/*') || Request::is('reports') ? 'active' : '' }}">
                <a href="/reports" target="_self"> <span>Reports Summary</span></a>
              </li>
              <li class="{{ Request::is('liquidations/*') || Request::is('liquidations') ? 'active' : '' }}">
                <a href="/liquidations" target="_self"> <span>Expense and Liquidations</span></a>
              </li>
              <li class="{{ Request::is('sales/*') || Request::is('sales') ? 'active' : '' }}">
                <a href="/sales" target="_self"> <span>Sales Report</span></a>
              </li>
            </ul>
          </li>
          <li class="{{ Request::is('newsfeed-posts') ? 'active' : '' }}"><a href="/newsfeed-posts" target="_self"><i class="fa fa-rss-square"></i> <span>Newsfeed Posts</span></a></li>
          <li class="{{ Request::is('settings/login-page') ? 'active' : '' }}"><a href="/settings/login-page" target="_self"><i class="fa fa-cog"></i> <span>Login Page Settings</span></a></li>
          <li class="{{ Request::is('block-list') ? 'active' : '' }}"><a href="/block-list" target="_self"><i class="fa fa-ban"></i> <span>Block List</span></a></li>
          <li class="{{ Request::is('settings/other') ? 'active' : '' }}"><a href="/settings/other" target="_self"><i class="fa fa-gear"></i> <span>Other Settings</span></a></li>
          @endif
          
          @if(Auth::user()->account_type == 'handler')
          <li class="{{ Request::is('projects/*') ? 'active' : '' }}"><a href="/projects/requests/list" target="_self"><i class="fa fa-recycle"></i> <span>Project Requests</span></a></li>
          <li class="{{ Request::is('companies/*') ? 'active' : '' }}"><a href="/companies/list" target="_self"><i class="fa fa-home"></i> <span>Companies</span></a></li>
          <li class="{{ Request::is('events/*') ? 'active' : '' }}"><a href="/events/list" target="_self"><i class="fa fa-calendar"></i> <span>Events</span></a></li>
          <li class="{{ Request::is('featured-companies*') ? 'active' : '' }}"><a href="/featured-companies" target="_self"><i class="fa fa-tasks"></i> <span>Featured</span></a></li>
          <li class="{{ Request::is('virtual-events*') ? 'active' : '' }}"><a href="/virtual-events" target="_self"><i class="fa fa-user"></i> <span>Virtual Events</span></a></li>
          <li class="{{ Request::is('employer-registrations') ? 'active' : '' }}"><a href="/employer-registrations" target="_self"><i class="fa fa-user"></i> <span>Employer Registrations</span></a></li>
          @endif
          @if(Auth::user()->account_type == 'company')
          <li class="{{ Request::is('client-company*') ? 'active' : '' }}"><a href="/client-company" target="_self"><i class="fa fa-home"></i> <span>Company Details</span></a></li>
          <li class="{{ Request::is('projects/*') ? 'active' : '' }}"><a href="/projects/requests/list" target="_self"><i class="fa fa-recycle"></i> <span>Project Requests</span></a></li>
          <li class="{{ Request::is('projects-summary/*') || Request::is('virtual-events/*') ? 'active' : '' }}"><a href="/projects-summary/list" target="_self"><i class="fa fa-newspaper-o"></i> <span>Summary of Projects</span></a></li>
          <li  class="treeview {{ Request::is('featured/*') ? 'active' : '' }}">
            <a href="#"><i class="fa fa-newspaper-o"></i> <span>Featured</span>
              <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="/featured/company-details">Company Info</a></li>
              <li><a href="/featured/applicants">Applicants</a></li>
            </ul>
          </li>
          @endif
          @if(Auth::user()->account_type == 'finance')
          <li class="{{ Request::is('projects/*') ? 'active' : '' }}">
            <a href="/projects/requests/list" target="_self"><i class="fa fa-recycle"></i> <span>Project Requests</span></a>
          </li>
          <li class="{{ Request::is('companies/*') ? 'active' : '' }}"><a href="/companies/list" target="_self"><i class="fa fa-home"></i> <span>Companies</span></a></li>

          <li class="{{ Request::is('reports/*') || Request::is('reports') ? 'active' : '' }}">
            <a href="/reports" target="_self"><i class="fa fa-book"></i> <span>Reports Summary</span></a>
          </li>
          <li class="{{ Request::is('liquidations/*') || Request::is('liquidations') ? 'active' : '' }}">
            <a href="/liquidations" target="_self"><i class="fa fa-file-excel-o"></i> <span>Expense and Liquidations</span></a>
          </li>
          <li class="{{ Request::is('sales/*') || Request::is('sales') ? 'active' : '' }}">
            <a href="/sales" target="_self"><i class="fa fa-dollar"></i> <span>Sales Report</span></a>
          </li>
          @endif

          @if(Auth::user()->account_type == 'user-database')
            <li class="{{ Request::is('companies/*') ? 'active' : '' }}"><a href="/companies/list" target="_self"><i class="fa fa-home"></i> <span>Companies</span></a></li>
            <li class="{{ Request::is('employer-registrations') ? 'active' : '' }}"><a href="/employer-registrations" target="_self"><i class="fa fa-user"></i> <span>Employer Registrations</span></a></li>
            <li class="{{ Request::is('applicants') ? 'active' : '' }}"><a href="/applicants" target="_self"><i class="fa fa-vcard"></i> <span>Applicants</span></a></li>
            <li class="{{ Request::is('featured-companies*') ? 'active' : '' }}"><a href="/featured-companies" target="_blank"><i class="fa fa-tasks"></i> <span>Featured</span></a></li>
            <li class="{{ Request::is('newsfeed-posts') ? 'active' : '' }}"><a href="/newsfeed-posts" target="_self"><i class="fa fa-rss-square"></i> <span>Newsfeed Posts</span></a></li>
          @endif

          @if(Auth::user()->account_type == 'career-manager')
            <li class="{{ Request::is('cm/applicants*') ? 'active' : '' }}"><a href="/cm/applicants" target="_self"><i class="fa fa-user"></i> <span>Applicant Records</span></a></li>
            <li class="{{ Request::is('applicant-faq*') ? 'active' : '' }}"><a href="/applicant-faq" target="_self"><i class="fa fa-book"></i> <span>Applicant FAQ</span></a></li>
            <li class="{{ Request::is('cm/virtual-events*') ? 'active' : '' }}"><a href="/cm/virtual-events" target="_self"><i class="fa fa-rss-square"></i> <span>Virtual Events</span></a></li>
            <li class="{{ Request::is('cm/applicant-status*') ? 'active' : '' }}"><a href="/cm/applicant-status" target="_self"><i class="fa fa-address-card-o"></i> <span>VE Applications</span></a></li>
          @endif

          @if(Auth::user()->account_type == 'school')
          <li class="{{ Request::is('applicants') ? 'active' : '' }}"><a href="/applicants" target="_self"><i class="fa fa-vcard"></i> <span>Applicants</span></a></li>
          @endif
        </ul>
        <!-- /.sidebar-menu -->
      </section>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      @yield('content')
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
      <!-- To the right -->
      <div class="pull-right hidden-xs">
      </div>
      <!-- Default to the left -->
      <strong>Copyright &copy; 2021 <a href="#">Magnus Eventus Inc</a>.</strong> All rights reserved.
    </footer>

  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED JS SCRIPTS -->

  <!-- jQuery 3 -->
  <script src="/template/bower_components/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.3.7 -->
  <script src="/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <!-- AdminLTE App -->
  <script src="/template/dist/js/adminlte.min.js"></script>
  <!-- <script src="/js/ckeditor.js"></script> -->
  <!-- <script src="https://cdn.ckeditor.com/ckeditor5/24.0.0/classic/ckeditor.js"></script> -->
  <script src="js/ckeditor.js"></script>


  <script>
    $(document).ready(function(){
      $('[data-toggle="tooltip"]').tooltip();
    });
    
    $('body').on('hidden.bs.modal', function () {
        if($('.modal.in').length > 0)
        {
            $('body').addClass('modal-open');
        }
    });

    ClassicEditor.defaultConfig = {
      toolbar: {
        items: [
          'heading',
          '|',
          'bold',
          'italic',
          '|',
          'bulletedList',
          'numberedList',
          '|',
          'undo',
          'redo'
        ]
      },
      image: {
        toolbar: [
          'imageStyle:full',
          'imageStyle:side',
          '|',
          'imageTextAlternative'
        ]
      },
      table: {
        contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ]
      },
      language: 'en'
    };

    ClassicEditor
        .create( document.querySelector('.editor'), {
        })
        .catch( error => {
            console.error( error );
        } );

  </script>
</body>
</html>