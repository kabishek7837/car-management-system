<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
<link rel="stylesheet" href="node_modules/mdbootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="node_modules/mdbootstrap/css/mdb.min.css">
<link rel="stylesheet" href="node_modules/mdbootstrap/css/style.css">

<script type="text/javascript" src="node_modules/mdbootstrap/js/jquery.min.js"></script>
<script type="text/javascript" src="node_modules/mdbootstrap/js/popper.min.js"></script>
<script type="text/javascript" src="node_modules/mdbootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="node_modules/mdbootstrap/js/mdb.min.js"></script>

    <div class="container-scroller">

      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
              <a class="nav-link" href="/cars/dashboard">
                <span class="icon-bg"><i class="fa-solid fa-user"></i></span>
                <span class="menu-title">Dashboard</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="/users/carlisting" aria-expanded="false" aria-controls="ui-basic">
                <span class="icon-bg"><i class="fa-solid fa-car"></i></span>
                <span class="menu-title">Cars Listings</span>
                <i class="menu-arrow"></i>
              </a>
             
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/users/listing">
                <span class="icon-bg"><i class="fa-solid fa-users"><i class="fa-solid fa-cars"></i></i></span>
                <span class="menu-title">User Listing</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/reviews">
                <span class="icon-bg"><i class="fa-solid fa-star"></i><i class="fa-solid fa-car"></i></span>
                <span class="menu-title">Rated Cars</span>
              </a>
            </li>
           
            <li class="nav-item sidebar-user-actions">
              <div class="sidebar-user-menu">
                <a href="http://localhost:8765/users/logout" class="nav-link"><i class="mdi mdi-logout menu-icon"></i>
                  <span class="menu-title">Log Out</span></a>
              </div>
            </li>
          </ul>
        </nav>