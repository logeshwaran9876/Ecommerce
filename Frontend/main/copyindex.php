<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content='IE=edge' http-equiv=X-UA-Compatible>
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>MS Admin Panel</title>
    <link rel="shortcut icon" type="image/png" href="#">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Core Css -->
    <link rel="stylesheet" type="text/css" href="assets/css/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/line-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap-select.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap-slider.css">

    <!-- Custom Css -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.min.css">
       <!-- jQuery UI CSS -->
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

       <!-- Select2 CSS -->
       <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
   
       <!-- DataTables CSS -->
       <link rel="stylesheet" href="https://cdn.datatables.net/1.13.0/css/jquery.dataTables.min.css">
   
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
      
        .table-responsive1 {
    max-height: 400px; /* Set the maximum height */
    overflow-y: auto; /* Enable vertical scrolling */
    display: block;
}

#datatable3 ,#datatable4 ,#datatable5 ,#datatable6 {
    width: 100%;
    border-collapse: collapse; /* Ensure borders are handled correctly */
}

#datatable3 th ,#datatable4 th,#datatable5 th,#datatable6  th,
#datatable3 td,#datatable4 td,#datatable5 td,#datatable6 td
 {
    /* Add some padding for better appearance */
    text-align:center; /* Align text to the left */
    border: 1px solid #dee2e6; /* Optional: Add borders for clarity */
}
  
    </style>

</head>

<body>
      <!-- jQuery and Bootstrap Bundle (includes Popper) -->
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     
      <!-- jQuery UI JS -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  
      <!-- Select2 JS -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
  
      <!-- DataTables JS -->
      <script src="https://cdn.datatables.net/1.13.0/js/jquery.dataTables.min.js"></script>
  
     
    <div class="overlay-background"></div>
    <!-- ########## START: Setting Box ########## -->
    <div class="theme-setting-wrapper">
        <button type="button" id="settings-trigger" class="btn btn-primary waves-effect waves-primary">
			<i class="la la-cog"></i>
		</button>
        <div class="theme-setting-sidebar">
            <div class="h-100">
                <div class="mt-4 d-flex align-items-center flex-wrap px-4">
                    <h4 class="font-weight-bold">THEME CUSTOMIZER</h4>
                    <small>Customize &amp; Preview in Real Time</small>
                </div>
                <hr>
                <div class="theme-setting-sidebar-scroll">
                    <div class="px-4">
                        <div>
                            <h5 class="mb-2">Dark Mode</h5>
                            <div class="d-flex align-items-center">
                                <div class="radio theme-radio mr-4">
                                    <input type="radio" id="light" name="light" value="theme-light">
                                    <label for="light">Light</label>
                                </div>
                                <div class="radio theme-radio mr-4">
                                    <input type="radio" id="dark" name="light" value="theme-dark">
                                    <label for="dark">Dark</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
        </div>
    </div>
    <!-- ########## END: Setting Box ########## -->

    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-sideleft">
        <a id="remove-menu" class="la la-close d-xl-none"></a>
        <div class="br-logo d-flex justify-content-center align-items-center">
            <a href="index.html"><img src="assets/image/logo.png" alt="MS Admin Panel" width="80" /></a>
        </div>
        <ul class="custom-scroll">
            <li class="active"><a href="index.php" class="waves-effect waves-primary"><i
                        class="la la-dashboard"></i>Dashboard</a></li>
            
            <li><a href="customers.php" class="waves-effect waves-primary"><i class="la la-users">

            </i>Registers</a></li>
             <li><a href="products.php" class="waves-effect waves-primary"><i
                        class="la la-shopping-cart"></i>Products</a></li>
            <li class="dropdown-sub-menu">
                <a href="brands.php" class="waves-effect waves-primary"><i
                            class="la la-globe"></i>Brands</a>
                <!-- <ul class="sub-menu">
                        <li><a href="javascript:;"><i class="la la-users"></i>New Customers</a></li>
                        <li><a href="javascript:;"><i class="la la-users"></i>Old Customers</a></li>
                    </ul> -->
            </li>
            <li><a href="orders.php" class="waves-effect waves-primary"><i
                            class="la la-cart-arrow-down"></i>Orders</a></li>
                            <li class="dropdown-sub-menu">
                <a href="categories.php" class="waves-effect waves-primary"><i
                            class="la la-filter"></i>Categories</a>
            
        </ul>
    </div>
    <!-- ########## END: LEFT PANEL ########## -->

    <header class="header fixed-top d-flex align-items-center">
        <!-- ########## START: HEAD PANEL ########## -->
        <div class="br-header d-flex w-100">
            <a id="add-menu" class="la la-navicon d-flex d-xl-none align-items-center justify-content-center"></a>
            <div class="br-header-left">
                <a href="javascript:;" class="searchbar-toggle la la-search d-flex d-md-none"></a>
                <form class="searchbar d-flex align-items-center pl-3">
                    <i class="la la-search"></i>
                    <input class="form-control border-0 pl-2" type="search" placeholder="Search...">
                </form>
            </div>
            <!-- br-header-left -->
            <div class="br-header-right ml-auto">
                <nav class="nav">
                    <div class="dropdown">
                        <a href="" class="nav-link position-relative dropdown-toggle waves-effect waves-primary" id="dropdownMSG" data-toggle="dropdown">
                            <i class="la la-envelope-o"></i>
                            <span class="badge badge-accent">2</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-header py-0" aria-labelledby="dropdownMSG">
                            <div class="dropdown-menu-label">
                                <label class="mb-0">Messages</label>
                                <button type="button" class="btn btn-primary btn-sm waves-effect waves-primary">View
									all</button>
                            </div>
                            <!-- d-flex -->
                            <div class="dropdown-divider my-0"></div>
                            <div class="media-list">
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <strong>Donna Seay</strong>
                                                <span>2 minutes ago</span>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring.</p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <strong>Donna Seay</strong>
                                                <span>2 minutes ago</span>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring.</p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <strong>Donna Seay</strong>
                                                <span>2 minutes ago</span>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring.</p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                            </div>
                            <!-- media-list -->
                        </div>
                        <!-- dropdown-menu -->
                    </div>
                    <!-- dropdown -->
                    <div class="dropdown">
                        <a href="" class="nav-link position-relative dropdown-toggle waves-effect waves-primary" id="dropdownNOTY" data-toggle="dropdown">
                            <i class="la la-bell"></i>
                            <span class="badge badge-accent ">1</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-header py-0" aria-labelledby="dropdownNOTY">
                            <div class="dropdown-menu-label">
                                <label class="mb-0">NOTIFICATIONS </label>
                                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">View
									all</button>
                            </div>
                            <!-- d-flex -->
                            <div class="dropdown-divider my-0"></div>
                            <div class="media-list">
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <strong>Donna Seay</strong>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession of </p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <strong>Jaymin Modi</strong>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession of my entire.
                                            </p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                                <!-- loop starts here -->
                                <a href="" class="media-list-link">
                                    <div class="media d-flex align-items-center py-2 px-2">
                                        <img src="assets/image/img1.jpg" width="50" class="rounded-circle" alt="">
                                        <div class="media-body pl-3">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <strong>Zahir Patel</strong>
                                            </div>
                                            <!-- d-flex -->
                                            <p class="mb-0">A wonderful serenity has taken possession.</p>
                                        </div>
                                    </div>
                                    <!-- media -->
                                </a>
                                <!-- loop ends here -->
                            </div>
                            <!-- media-list -->
                        </div>
                        <!-- dropdown-menu -->
                    </div>
                    <!-- dropdown -->
                    <div class="dropdown">
                        <a href="" class="nav-link-profile d-flex dropdown-toggle" data-toggle="dropdown" id="dropdownprofile">
                            <img src="assets/image/img3.jpg" class="rounded" alt="" width="50">
                            <span class="logged-name px-3">Zahir Patel <br><small class="pt-3">Founder</small></span>
                            <i class="profile-dropdown la la-caret-square-o-down"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-header dropdown-menu-user" aria-labelledby="dropdownprofile">
                            <div class="text-center">
                                <a href=""><img src="assets/image/img3.jpg" width="80" class="rounded-circle" alt=""></a>
                                <h6 class="logged-fullname font-weight-bold mt-2">Zahir Patel</h6>
                                <p class="my-0">youremail@domain.com</p>
                            </div>
                            <hr>
                            <ul class="list-unstyled user-profile-nav">
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i class="la la-user"></i>
										Edit Profile</a></li>
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i class="la la-cog"></i>
										Settings</a></li>
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i
											class="la la-download"></i> Downloads</a></li>
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i
											class="la la-star-o"></i> Favorites</a></li>
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i class="la la-file"></i>
										Collections</a></li>
                                <li><a href="javascript:;" class=" waves-effect waves-light"><i
											class="la la-power-off"></i> Sign Out</a></li>
                            </ul>
                        </div>
                        <!-- dropdown-menu -->
                    </div>
                    <!-- dropdown -->
                </nav>
            </div>
            <!-- br-header-right -->
        </div>
        <!-- br-header -->
        <!-- ########## END: HEAD PANEL ########## -->
    </header>


    <!-- ########## START: MAIN PANEL ########## -->
    <section class="mainpanel">
        <div class="pagebody">
            <!----======= Start Color Code =======---->
            
            <!----======= End Color Code =======---->

            <!----======= Start Component =======---->
            <div class="pagetitle">
                <h4>Component</h4>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3 mb-5 mb-lg-0">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2">227+</h2>
                            <p class="mb-0">Uploaded Photos</p>
                        </div>
                        <canvas id="UploadedPhotos" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 mb-5 mb-lg-0">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2">227+</h2>
                            <p class="mb-0">Downloaded Photos</p>
                        </div>
                        <canvas id="DownloadedPhotos" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2">127+</h2>
                            <p class="mb-0">Sold</p>
                        </div>
                        <canvas id="Sold" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2">12+</h2>
                            <p class="mb-0">Pending Payment</p>
                        </div>
                        <canvas id="PendingPayment" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
            </div>










    <div>


             <!-- TABLE -->


             <div class="row my-5">
                <div class="col-12 col-lg-12">
                    <div class="card  border-0">
                        <div class="card-header py-4">
                            <h2 class="text-secondary font-weight-bold mb-0">Customers</h2>
                        </div>
                        <div class="card-body" style="position:relative; padding: 50px; max-width: 120%;">
                            <table   id="datatable3" class="table-responsive1">
                                <thead class="table-theme-bg">
                                    <tr>
                                        <th>Customer Id</th>
                                        <th>Customer Name</th>
                                        <th >Customer Email</th>
                                        <th >Customer Mobile</th>
                                        <th >Customer DOB</th>
                                        <th>Customer Gender</th>
                                        <th class="text-center">Action</th>
                                        
                                        
                                    </tr>
                                </thead>
                                <tbody  id="customersBody">
                                    <tr>
                                        
                                </tbody>
                            </table>
                            <button class="btn btn-primary openaddcustomer" >Add Customer</button>

                        </div>
                    </div>
                </div>
                
            </div>

             <div class="row my-5">
                <div class="col-12 col-lg-12">
                    <div class="card  border-0">
                        <div class="card-header py-4">
                            <h2 class="text-secondary font-weight-bold mb-0">Brands</h2>
                        </div>
                        <div class="card-body" style="position:relative; padding: 50px; max-width: 120%;">
                            <table   id="datatable4" class="table-responsive1">
                                <thead class="table-theme-bg">
                                    <tr>
                                        <th>Brand Id</th>
                                        <th>Brand Name</th>
                                        <th >Brand Position</th>
                                        <th >Brand URL</th>
                                        <th >Brand Description</th>
                                        <th>Brand Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody  id="BrandsBody">
                                    <tr>
                                        
                                </tbody>
                            </table>
                            <button class="btn btn-primary openaddbrand " >Add Brands</button>

                        </div>
                    </div>
                </div>
                
            </div>
           
            <div class="row my-5">
                <div class="col-12 col-lg-12">
                    <div class="card  border-0">
                        <div class="card-header py-4">
                            <h2 class="text-secondary font-weight-bold mb-0">Categotries</h2>
                        </div>
                        <div class="card-body"style="position:relative; padding: 50px; max-width: 120%;">
                            <table   id="datatable5" class="table-responsive1">
                                <thead class="table-theme-bg">
                                    <tr>
                                        <th>Category Id</th>
                                        <th>Category Name</th>
                                        <th >Category Description</th>
                                        <th >Category Title</th>
                                        <th >Category URL</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody  id="categoriesBody">
                                    
                                    <tr>
                                    </tr>
                                </tbody>
                            </table>
                            <button class="btn btn-primary openaddcategory" >Add Category</button>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <div class="row my-5">
                <div class="col-12 col-lg-12">
                    <div class="card  border-0">
                        <div class="card-header py-4">
                            <h2 class="text-secondary font-weight-bold mb-0">Products</h2>
                        </div>
                        <div class="card-body" style="position:relative;">
                            <table   id="datatable6" class="table-responsive1">
                                <thead class="table-theme-bg">
                                    <tr>
                                        <th>Product Id</th>
                                        <th>Product Name</th>
                                        <th>Product Price</th>
                                        <th >Product Description</th>
                                        <th >Product URL</th>
                                        <th >brand_id</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody  id="productBody">
                                    <tr>
                                    </tr>
                                </tbody>
                            </table>
                            
                            <button class="btn btn-primary open"  >Add Products</button>

                        </div>
                    </div>
                </div>
                
            </div>








            <!--Add Modal-->



            <!-- add Product  Modal -->
            <div class="modal fade" id="addproductmodal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="productModalLabel">Add New Product</h5>
                            <button type="button" class="close1"></button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-header mb-4">
                                <h5 class="modal-title" id="productModalLabel">Add New Product</h5>
                                <button type="button" class="btn-close close1" data-bs-dismiss="productModal" aria-label="Close"></button>
                            </div>
                            <form id="addproductform">
                                <!-- Product Name -->
                                <div class="mb-3">
                                    <label for="add_product_name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_name" name="product_name" required>
                                </div>
                                <!-- Short Description -->
                                <div class="mb-3">
                                    <label for="add_product_short_description" class="form-label">Short Description</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_short_description" name="product_short_description" required>
                                </div>
                                <!-- Description -->
                                <div class="mb-3">
                                    <label for="add_product_description" class="form-label">Description</label>
                                    <textarea class="form-control" style="border: 1px solid black;" id="add_product_description" name="product_description" rows="3" required></textarea>
                                </div>
                                <!-- Other fields -->
                                <div class="mb-3">
                                    <label for="add_product_url_name" class="form-label">URL Name</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_url_name" name="product_url_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_reference_no" class="form-label">Reference No.</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_reference_no" name="product_reference_no" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_meta_title" name="product_meta_title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" id="add_product_meta_description" style="border: 1px solid black;" name="product_meta_description" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_meta_keywords" class="form-label">Meta Keywords</label>
                                    <textarea class="form-control" id="add_product_meta_keywords" style="border: 1px solid black;" name="product_meta_keywords" rows="2" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_tax_id" class="form-label">Tax ID</label>
                                    <input type="number" class="form-control" style="border: 1px solid black;" id="add_product_tax_id" name="product_tax_id" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_price" class="form-label">Price</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;" id="add_product_price" name="product_price" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_category_id" class="form-label">Category ID</label>
                                    <input type="number" class="form-control" style="border: 1px solid black;" id="add_category_id" name="category_id" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_brand_id" class="form-label">Brand ID</label>
                                    <input type="number" class="form-control" style="border: 1px solid black;" id="add_brand_id" name="brand_id" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_status" class="form-label">Status</label>
                                    <input type="number" class="form-control" style="border: 1px solid black;" id="add_product_status" name="product_status" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_add_time" class="form-label">Add Time</label>
                                    <input type="datetime-local" class="form-control" style="border: 1px solid black;" id="add_product_add_time" name="product_add_time" required>
                                </div>
                                <div class="mb-3">
                                    <label for="add_product_update_time" class="form-label">Update Time</label>
                                    <input type="datetime-local" class="form-control" style="border: 1px solid black;" id="add_product_update_time" name="product_update_time" required>
                                </div>
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary close1" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="addproductsubmit">Save</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

             <!--add Customer Modal -->
            <div class="modal fade" id="addcustomermodal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                    <h5 class="modal-title" id="customerModalLabel">Customer Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    
                    <!-- Form -->
                    <form id="addcustomerform">
                    <div class="modal-body">
                        <div class="modal-header mb-4">
                        <h5 class="modal-title" id="productModalLabel">Add New Customer</h5>
                        <button type="button" class="btn-close closeaddcustomer" data-bs-dismiss="productModal" aria-label="Close"></button>
                    </div>
                        
                        <div class="form-group">
                        <label for="add_customer_type_id">Customer Type ID</label>
                        <input type="number" class="form-control" id="add_customer_type_id" name="customer_type_id" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_first_name">First Name</label>
                        <input type="text" class="form-control" id="add_customer_first_name" name="customer_first_name" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_last_name">Last Name</label>
                        <input type="text" class="form-control" id="add_customer_last_name" name="customer_last_name" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_mobile">Mobile</label>
                        <input type="text" class="form-control" id="add_customer_mobile" name="customer_mobile" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_email">Email</label>
                        <input type="email" class="form-control" id="add_customer_email" name="customer_email" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_password">Password</label>
                        <input type="password" class="form-control" id="add_customer_password" name="customer_password" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_gender">Gender</label>
                        <input type="number" class="form-control" id="add_customer_gender" name="customer_gender" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_dob">Date of Birth</label>
                        <input type="date" class="form-control" id="add_customer_dob" name="customer_dob" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_forgot_password_key">Forgot Password Key</label>
                        <input type="text" class="form-control" id="add_customer_forgot_password_key" name="customer_forgot_password_key" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_default_billing_address_id">Default Billing Address ID</label>
                        <input type="number" class="form-control" id="add_customer_default_billing_address_id" name="customer_default_billing_address_id" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_default_shipping_address_id">Default Shipping Address ID</label>
                        <input type="number" class="form-control" id="add_customer_default_shipping_address_id" name="customer_default_shipping_address_id" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_api_key">API Key</label>
                        <input type="text" class="form-control" id="add_customer_api_key" name="customer_api_key" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_last_login_time">Last Login Time</label>
                        <input type="datetime-local" class="form-control" id="add_customer_last_login_time" name="customer_last_login_time" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_last_access_time">Last Access Time</label>
                        <input type="datetime-local" class="form-control" id="add_customer_last_access_time" name="customer_last_access_time" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_add_time">Add Time</label>
                        <input type="datetime-local" class="form-control" id="add_customer_add_time" name="customer_add_time" required style="border: 1px solid black;">
                        </div>
                        
                        <div class="form-group">
                        <label for="add_customer_update_time">Update Time</label>
                        <input type="datetime-local" class="form-control" id="add_customer_update_time" name="customer_update_time" required style="border: 1px solid black;">
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary closeaddcustomer" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitaddcustomer">Save Customer</button>
                    </div>
                    </form>
                </div>
                </div>
            </div>
            
            <!--add Brands Modal -->
            <div class="modal fade" id="addbrandmodal" tabindex="-1" role="dialog" aria-labelledby="brandModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="brandModalLabel">Brand Details</h5>
                            <button type="button" class="close closeaddbrand" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
            
                        <!-- Form -->
                        <form id="addbrandform">
                            <div class="modal-body">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="brandModalLabel">Brand Details</h5>
                                    <button type="button" class="close closeaddbrand" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                               
                                <div class="form-group">
                                    <label for="add_brand_name">Brand Name</label>
                                    <input type="text" class="form-control" id="add_brand_name" name="brand_name" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_logo">Brand Logo URL</label>
                                    <input type="text" class="form-control" id="add_brand_logo" name="brand_logo" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_description">Brand Description</label>
                                    <textarea class="form-control" id="add_brand_description" name="brand_description" rows="3" required style="border: 1px solid black;"></textarea>
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_url_name">Brand URL Name</label>
                                    <input type="text" class="form-control" id="add_brand_url_name" name="brand_url_name" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_position">Brand Position</label>
                                    <input type="number" class="form-control" id="add_brand_position" name="brand_position" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_status">Brand Status</label>
                                    <input type="number" class="form-control" id="add_brand_status" name="brand_status" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_add_time">Add Time</label>
                                    <input type="datetime-local" class="form-control" id="add_brand_add_time" name="brand_add_time" required style="border: 1px solid black;">
                                </div>
            
                                <div class="form-group">
                                    <label for="add_brand_update_time">Update Time</label>
                                    <input type="datetime-local" class="form-control" id="add_brand_update_time" name="brand_update_time" required style="border: 1px solid black;">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closeaddbrand" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary " id="submitaddbrand">Save Brand</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Add Category Modal -->
            <div id="addcategorymodal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Category</h5>
                            <button type="button" class="close closeaddcategory" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Category</h5>
                                <button type="button" class="close closeaddcategory" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addcategoryform">
                                <div class="form-group">
                                    <label for="category_name">Category Name</label>
                                    <input type="text" class="form-control" id="category_name" name="category_name" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_description">Description</label>
                                    <textarea class="form-control" id="category_description" name="category_description" required style="border: 1px solid black;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="category_contains">Contains</label>
                                    <input type="number" class="form-control" id="category_contains" name="category_contains"required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_image">Category Image</label>
                                    <input type="text" class="form-control" id="category_image" name="category_image" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_menu_image">Menu Image</label>
                                    <input type="text" class="form-control" id="category_menu_image" name="category_menu_image"required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_url_name">URL Name</label>
                                    <input type="text" class="form-control" id="category_url_name" name="category_url_name" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_meta_title">Meta Title</label>
                                    <input type="text" class="form-control" id="category_meta_title" name="category_meta_title" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_meta_description">Meta Description</label>
                                    <textarea class="form-control" id="category_meta_description" name="category_meta_description" required style="border: 1px solid black;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="category_meta_keywords">Meta Keywords</label>
                                    <textarea class="form-control" id="category_meta_keywords" name="category_meta_keywords" required style="border: 1px solid black;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="parent_category_id">Parent Category ID</label>
                                    <input type="number" class="form-control" id="parent_category_id" name="parent_category_id" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_position">Position</label>
                                    <input type="number" class="form-control" id="category_position" name="category_position" required style="border: 1px solid black;">
                                </div>
                                <div class="form-group">
                                    <label for="category_status">Status</label>
                                    <input type="number" class="form-control" id="category_status" name="category_status" required style="border: 1px solid black;">
                               
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closeaddcategory" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitaddcategory">Add Category</button>
                                </div>

                                 </form>
                        </div>
                    </div>
                </div>
            </div>

        





            <!--Update cus  Modal-->
            <div class="modal fade" id="updateCustomerModal" tabindex="-1" aria-labelledby="updateCustomerModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateCustomerModalLabel">Update Customer</h5>
                            <button type="button" class="close closeupdateCustomerModal " data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-header  mb-4">
                                <h5 class="modal-title" id="updateCustomerModalLabel">Update Customer</h5>
                                <button type="button" class="close  closeupdateCustomerModal" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="updateCustomerForm">
                                <!-- Customer ID (auto_increment, hidden) -->
                                <div class="form-group">
                                <label for="update_customer_id">Update Customer ID</label>
                                <input type="hide" id="update_customer_id" name="customer_id" />
                                </div>
                                <!-- Customer Type ID -->
                                <div class="form-group">
                                    <label for="update_customer_type_id">Customer Type ID</label>
                                    <input type="number" class="form-control custom-input" style="border: 1px solid black;" id="update_customer_type_id" name="customer_type_id" required>
                                </div>
            
                                <!-- Customer First Name -->
                                <div class="form-group">
                                    <label for="update_customer_first_name">First Name</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_first_name" name="customer_first_name" required>
                                </div>
            
                                <!-- Customer Last Name -->
                                <div class="form-group">
                                    <label for="update_customer_last_name">Last Name</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_last_name" name="customer_last_name" required>
                                </div>
            
                                <!-- Customer Mobile -->
                                <div class="form-group">
                                    <label for="update_customer_mobile">Mobile</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_mobile" name="customer_mobile" required>
                                </div>
            
                                <!-- Customer Email -->
                                <div class="form-group">
                                    <label for="update_customer_email">Email</label>
                                    <input type="email" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_email" name="customer_email" required>
                                </div>
            
                                <!-- Customer Password -->
                                <div class="form-group">
                                    <label for="update_customer_password">Password</label>
                                    <input type="password" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_password" name="customer_password" required>
                                </div>
            
                                <!-- Customer Gender -->
                                <div class="form-group">
                                    <label for="update_customer_gender">Gender</label>
                                    <select class="form-control custom-input" id="update_customer_gender" style="border: 1px solid black;"  name="customer_gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="1">Male</option>
                                        <option value="2">Female</option>
                                    </select>
                                </div>
            
                                <!-- Customer Date of Birth -->
                                <div class="form-group">
                                    <label for="update_customer_dob">Date of Birth</label>
                                    <input type="date" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_dob" name="customer_dob" required>
                                </div>
            
                                <!-- Forgot Password Key -->
                                <div class="form-group">
                                    <label for="update_customer_forgot_password_key">Forgot Password Key</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_forgot_password_key" name="customer_forgot_password_key">
                                </div>
            
                                <!-- Default Billing Address ID -->
                                <div class="form-group">
                                    <label for="update_customer_default_billing_address_id">Default Billing Address ID</label>
                                    <input type="number" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_default_billing_address_id" name="customer_default_billing_address_id">
                                </div>
            
                                <!-- Default Shipping Address ID -->
                                <div class="form-group">
                                    <label for="update_customer_default_shipping_address_id">Default Shipping Address ID</label>
                                    <input type="number" class="form-control custom-input"  style="border: 1px solid black;" id="update_customer_default_shipping_address_id" name="customer_default_shipping_address_id">
                                </div>
            
                                <!-- API Key -->
                                <div class="form-group">
                                    <label for="update_customer_api_key">API Key</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_api_key" name="customer_api_key">
                                </div>
            
                                <!-- Last Login Time -->
                                <div class="form-group">
                                    <label for="update_customer_last_login_time">Last Login Time</label>
                                    <input type="datetime-local" class="form-control custom-input"  style="border: 1px solid black;"  id="update_customer_last_login_time" name="customer_last_login_time">
                                </div>
            
                                <!-- Last Access Time -->
                                <div class="form-group">
                                    <label for="update_customer_last_access_time">Last Access Time</label>
                                    <input type="datetime-local" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_last_access_time" name="customer_last_access_time">
                                </div>
            
                                <!-- Add Time -->
                                <div class="form-group">
                                    <label for="update_customer_add_time">Add Time</label>
                                    <input type="datetime-local" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_add_time" name="customer_add_time">
                                </div>
            
                                <!-- Update Time -->
                                <div class="form-group">
                                    <label for="update_customer_update_time">Update Time</label>
                                    <input type="datetime-local" class="form-control custom-input" style="border: 1px solid black;"  id="update_customer_update_time" name="customer_update_time">
                                </div>
            
                                <!-- Submit Button -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary  closeupdateCustomerModal" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" id="submitupdateCustomerModal">Update Customer</button>
                                </div>
                               
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Brands Modal -->
             <div class="modal fade" id="updateBrandModal" tabindex="-1" aria-labelledby="updateBrandModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateBrandModalLabel">Update Brand</h5>
                            <button type="button" class="close closeupdateBrandModal" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                        <div class="modal-header mb-4">
                            <h5 class="modal-title" id="updateBrandModalLabel">Update Brand</h5>
                            <button type="button" class="close closeupdateBrandModal" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                            <form id="updateBrandForm">
                                <!-- Brand ID (auto_increment, hidden) -->
                                <div class="form-group">
                                    <label for="update_brand_id">Brand ID</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_id" name="brand_id" readonly>
                                </div>

                                <!-- Brand Name -->
                                <div class="form-group">
                                    <label for="update_brand_name">Brand Name</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_name" name="brand_name" required>
                                </div>

                                <!-- Brand Logo -->
                                <div class="form-group">
                                    <label for="update_brand_logo">Brand Logo URL</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_logo" name="brand_logo">
                                </div>

                                <!-- Brand Description -->
                                <div class="form-group">
                                    <label for="update_brand_description">Brand Description</label>
                                    <textarea class="form-control custom-input" style="border: 1px solid black;" id="update_brand_description" name="brand_description" rows="3"></textarea>
                                </div>

                                <!-- Brand URL Name -->
                                <div class="form-group">
                                    <label for="update_brand_url_name">Brand URL Name</label>
                                    <input type="text" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_url_name" name="brand_url_name">
                                </div>

                                <!-- Brand Position -->
                                <div class="form-group">
                                    <label for="update_brand_position">Brand Position</label>
                                    <input type="number" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_position" name="brand_position">
                                </div>

                                <!-- Brand Status -->
                                <div class="form-group">
                                    <label for="update_brand_status">Brand Status</label>
                                    <select class="form-control custom-input" id="update_brand_status" style="border: 1px solid black;" name="brand_status">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                <!-- Brand Add Time -->
                                <div class="form-group">
                                    <label for="update_brand_add_time">Add Time</label>
                                    <input type="datetime-local" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_add_time" name="brand_add_time">
                                </div>

                                <!-- Brand Update Time -->
                                <div class="form-group">
                                    <label for="update_brand_update_time">Update Time</label>
                                    <input type="datetime-local" class="form-control custom-input" style="border: 1px solid black;" id="update_brand_update_time" name="brand_update_time">
                                </div>

                                <!-- Submit Button -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary closeupdateBrandModal" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" id="submitupdateBrandModal">Update Brand</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Category Modal -->
                    
            <div class="modal fade" id="updateCategoryModal" tabindex="-1" role="dialog" aria-labelledby="updateCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header mb-4">
                            <h5 class="modal-title" id="updateCategoryModalLabel">Update Category</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="updateCategoryForm">
                        
                            <div class="modal-body">
                            <div class="modal-header mb-4">
                            <h5 class="modal-title" id="updateCategoryModalLabel">Update Category</h5>
                            <button type="button" class="close closeupdateCustomerModal " data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                                <div class="form-group">
                                <!-- Hidden input to store the category ID -->
                                <label for="category_name">Category ID</label>
                                <input type="text" id="update_category_id" name="category_id">
                                </div>
                                <!-- Form fields for category data -->
                                <div class="form-group">
                                    <label for="category_name">Category Name</label>
                                    <input type="text" class="form-control" id="category_name" style="border: 1px solid black;"  name="category_name" required>
                                </div>

                                <div class="form-group">
                                    <label for="category_description">Description</label>
                                    <textarea class="form-control" id="category_description" style="border: 1px solid black;"  name="category_description"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="category_image">Category Image URL</label>
                                    <input type="text" class="form-control" id="category_image" style="border: 1px solid black;"  name="category_image">
                                </div>

                                <div class="form-group">
                                    <label for="category_menu_image">Category Menu Image URL</label>
                                    <input type="text" class="form-control" id="category_menu_image" style="border: 1px solid black;"  name="category_menu_image">
                                </div>

                                <div class="form-group">
                                    <label for="category_url_name">URL Name</label>
                                    <input type="text" class="form-control" id="category_url_name" name="category_url_name" style="border: 1px solid black;" >
                                </div>

                                <div class="form-group">
                                    <label for="category_meta_title">Meta Title</label>
                                    <input type="text" class="form-control" id="category_meta_title" name="category_meta_title" style="border: 1px solid black;" >
                                </div>

                                <div class="form-group">
                                    <label for="category_meta_description">Meta Description</label>
                                    <textarea class="form-control" id="category_meta_description" name="category_meta_description"  style="border: 1px solid black;" ></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="category_meta_keywords">Meta Keywords</label>
                                    <input type="text" class="form-control" id="category_meta_keywords" name="category_meta_keywords"  style="border: 1px solid black;" >
                                </div>

                                <div class="form-group">
                                    <label for="parent_category_id">Parent Category ID</label>
                                    <input type="number" class="form-control" id="parent_category_id" name="parent_category_id"  style="border: 1px solid black;" >
                                </div>

                                <div class="form-group">
                                    <label for="category_position">Category Position</label>
                                    <input type="number" class="form-control" id="category_position" name="category_position"  style="border: 1px solid black;" >
                                </div>

                                <div class="form-group">
                                    <label for="category_status">Category Status</label>
                                    <select class="form-control" id="category_status" name="category_status" style="border: 1px solid black;" >
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="category_add_time">Add Time</label>
                                    <input type="datetime-local" class="form-control"  style="border: 1px solid black;"  id="category_add_time" name="category_add_time">
                                </div>

                                <div class="form-group">
                                    <label for="category_update_time">Update Time</label>
                                    <input type="datetime-local" class="form-control"  style="border: 1px solid black;"  id="category_update_time" name="category_update_time">
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closeupdatecategoryModal" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal for Updating Product -->
            <div class="modal fade" id="UpdateProductModal" tabindex="-1" role="dialog" aria-labelledby="updateProductModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateProductModalLabel">Update Product</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="updateProductForm">
                            <div class="modal-body">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateProductModalLabel">Update Product</h5>
                            <button type="button" class="close closeupdatecategoryModal" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                                <!-- Hidden input to store the product ID -->
                                <input type="hidden" id="update_product_id" name="product_id">

                                <!-- Form fields for product data -->
                                <div class="form-group">
                                    <label for="product_name">Product Name</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;"   id="product_name" name="product_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="product_short_description">Short Description</label>
                                    <input type="text" class="form-control" style="border: 1px solid black;"   id="product_short_description" name="product_short_description">
                                </div>
                                <div class="form-group">
                                    <label for="product_description">Description</label>
                                    <textarea class="form-control" id="product_description" style="border: 1px solid black;"   name="product_description"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="product_url_name">Product URL Name</label>
                                    <input type="text" class="form-control" id="product_url_name" style="border: 1px solid black;"   name="product_url_name">
                                </div>
                                <div class="form-group">
                                    <label for="product_reference_no">Reference No</label>
                                    <input type="text" class="form-control" id="product_reference_no"  style="border: 1px solid black;"  name="product_reference_no">
                                </div>
                                <div class="form-group">
                                    <label for="product_meta_title">Meta Title</label>
                                    <input type="text" class="form-control" id="product_meta_title"  style="border: 1px solid black;"  name="product_meta_title">
                                </div>
                                <div class="form-group">
                                    <label for="product_meta_description">Meta Description</label>
                                    <input type="text" class="form-control" id="product_meta_description" style="border: 1px solid black;"   name="product_meta_description">
                                </div>
                                <div class="form-group">
                                    <label for="product_meta_keywords">Meta Keywords</label>
                                    <input type="text" class="form-control" id="product_meta_keywords"  style="border: 1px solid black;"  name="product_meta_keywords">
                                </div>
                                <div class="form-group">
                                    <label for="product_tax_id">Tax ID</label>
                                    <input type="number" class="form-control" id="product_tax_id"  style="border: 1px solid black;"  name="product_tax_id">
                                </div>
                                <div class="form-group">
                                    <label for="product_price">Price</label>
                                    <input type="number" class="form-control" id="product_price" style="border: 1px solid black;"   name="product_price" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="category_id">Category ID</label>
                                    <input type="number" class="form-control" id="category_id" style="border: 1px solid black;"   name="category_id">
                                </div>
                                <div class="form-group">
                                    <label for="brand_id">Brand ID</label>
                                    <input type="number" class="form-control" id="brand_id" style="border: 1px solid black;"   name="brand_id">
                                </div>
                                <div class="form-group">
                                    <label for="product_status">Status</label>
                                    <select class="form-control" id="product_status"  style="border: 1px solid black;"  name="product_status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                <!-- Add other fields as required... -->
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closeupdatecategoryModal" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


                        





     







            <!--  APICALL  -->

            <script>
              
                function loadcustomer()
                {
                $(document).ready(function() {
                    // Click event to fetch data
                        $.ajax({
                            url: 'adminapi/customer_fetch.php',  // PHP script to fetch data
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                // Clear existing rows
                                $('#customersBody').empty();
                
                                // Loop through data and add rows to the table
                                data.forEach(function(customer) {
                                    $('#customersBody').append(`
                                        <tr>
                                            <td>CUS_${customer.customer_id}</td>
                                            <td>${customer.customer_first_name} ${customer.customer_last_name}</td>
                                            <td>${customer.customer_email}</td>
                                            <td>${customer.customer_mobile}</td>
                                            <td>${customer.customer_dob}</td>
                                            <td>${customer.customer_gender}</td>
                                            <td><button class="btn btn-info openupdateCustomerModal btn-sm" data-id="${customer.customer_id}">Update</button>
                                                <button class="btn btn-danger btn-sm delete-customer-button" data-id="${customer.customer_id}">Delete</button></td>
                                                
                                        </tr>
                                    `);
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', status, error);
                            }
                        });
                    });
                }
                loadcustomer()
           </script>

            <script>
                $(document).ready(function() {
                    // Click event to fetch data
                        $.ajax({
                            url: 'adminapi/brands_fetch.php',  // PHP script to fetch data
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                // Clear existing rows
                                $('#BrandsBody').empty();
                
                                // Loop through data and add rows to the table
                                data.forEach(function(brands) {
                                    $('#BrandsBody').append(`
                                        <tr>
                                            <td>BRA_${brands.brand_id}</td>
                                            <td>${brands.brand_name} 
                                            <td> ${brands.brand_position}</td>
                                            <td>${brands.brand_url_name}</td>
                                            <td>${brands.brand_description}</td>
                                            <td>${brands.brand_status}</td>
                                            <td><button class="btn btn-info openupdateBrandModal  btn-sm" data-id=${brands.brand_id}>Update</button>
                                                <button class="btn btn-danger btn-sm delete-brand-button" data-id=${brands.brand_id}>Delete</button></td>    
                                        </tr>
                                    `);
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', status, error);
                            }
                        });
                    });
                
            </script>

            <script>

                $(document).ready(function() {
                    // Click event to fetch data
                        $.ajax({
                            url: 'adminapi/categories_fetch.php',  // PHP script to fetch data
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                // Clear existing rows
                                $('#categoriesBody').empty();
                
                                // Loop through data and add rows to the table
                                data.forEach(function(categories) {
                                    $('#categoriesBody').append(`
                                        <tr>
                                            <td>CAT_${categories.category_id}</td>
                                            <td>${categories.category_name} </td>
                                            <td> ${categories.category_description}</td>
                                            <td>${categories.category_url_name}</td>
                                             <td>${categories.category_meta_title}</td>
                                             <td><button class="btn btn-info openUpdateCategoryModal btn-sm" data-id=${categories.category_id}>Update</button>
                                                <button class="btn btn-danger btn-sm delete-category-button" data-id=${categories.category_id} >Delete</button></td>   
                                        </tr>
                                    `);
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', status, error);
                            }
                        });
                    });
                
            
            
            
            
            </script>

            <script>

                $(document).ready(function() {
                    // Click event to fetch data
                        $.ajax({
                            url: 'adminapi/product_fetch.php',  // PHP script to fetch data
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                // Clear existing rows
                                $('#productBody').empty();
                
                                // Loop through data and add rows to the table
                                data.forEach(function(products) {
                                    $('#productBody').append(`
                                        <tr>
                                            <td>PRO_${products.product_id}</td>
                                            <td>${products.product_name} </td>
                                            <td>${products.product_price} </td>
                                            <td> ${products.product_short_description}</td>
                                            <td>${products.product_url_name}</td>
                                             <td>${products.brand_id}</td>
                                             <td><button class="btn btn-info  btn-sm openupdateProductModal" data-id="${products.product_id}">Update</button>
                                                <button class="btn btn-danger btn-sm delete-product-button"  data-id="${products.product_id}">Delete</button></td>   
                                        </tr>
                                    `);
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', status, error);
                            }
                        });
                    });
                
            </script>



             <!--Update Api -->

            <script>
                $(document).on('click', '.openupdateCustomerModal', function() {
                    const customerId = $(this).data('id'); // Get customer ID from data-id attribute
                    $("#update_customer_id").val(customerId); // Set the customer ID in hidden input field


                            $(document).ready(function() {
                                
                                // Load existing customers into the table
                                

                                // Handle form submission for updating customers
                                $('#updateCustomerForm').on('submit', function(event) {
                                    event.preventDefault(); // Prevent default form submission
                                    
                                    $.ajax({
                                        url: 'adminupdate/updatecustomer.php', // Change to the path of your PHP script
                                        type: 'POST',
                                        data: $(this).serialize(),
                                        dataType: 'json',
                                        success: function(response) {
                                            if (response.success) {
                                                // Update the table row with the new data
                                               
                                                alert('Customer updated successfully');
                                               
                                            } else {
                                                alert('Error updating customer: ' + response.error);
                                            }
                                        },
                                        error: function(jqXHR, textStatus, errorThrown) {
                                            alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                                        }
                                    });
                                });

                            });
                            loadCustomers();

            
                            });
                            loadCustomers();
                            
            </script>

            <script>
                $(document).on('click', '.openupdateBrandModal', function() {
                const brandId = $(this).data('id');
                $("#update_brand_id").val(brandId); // Hidden field to hold the brand ID

                $('#updateBrandForm').on('submit', function(event) {
                    event.preventDefault();

                    $.ajax({
                        url: 'adminupdate/updatebrand.php',
                        type: 'POST',
                        data: $(this).serialize(),
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                // Update brand row in table or reload data
                                alert('Brand updated successfully');
                            } else {
                                alert('Error updating brand: ' + response.error);
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                        }
                        });
                    });
                });

            </script>

            <script>
                    $(document).ready(function() {
                        // Open modal and set the category data
                        $(document).on('click', '.openUpdateCategoryModal', function() {
                            const categoryId = $(this).data('id'); // Get category ID from data-id attribute

                            // Set category ID in hidden input field
                            $("#update_category_id").val(categoryId);
                            
                            $('#updateCategoryModal').modal('show');
                        });

                        // Submit form data using AJAX
                        $('#updateCategoryForm').on('submit', function(event) {
                            event.preventDefault(); // Prevent default form submission

                            $.ajax({
                                url: 'adminupdate/updatecategory.php', // API endpoint for updating category
                                type: 'POST',
                                data: $(this).serialize(), // Serializes form data for easy submission
                                success: function(response) {
                                    if (response.success) {
                                        // Optionally, update the table row with new data if necessary
                                        alert('Category updated successfully');
                                        $('#updateCategoryModal').modal('hide');
                                    } else {
                                        alert('Category updated successfully'); // Display PHP error if any
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    alert('AJAX error: ' + textStatus + ': ' + errorThrown); // Display AJAX error if any
                                }
                            });
                        });
                    });
            </script>

            <script>
                $(document).on('click', '.openupdateProductModal', function() {
                    const productId = $(this).data('id'); // Get product ID from data-id attribute
                    $("#update_product_id").val(productId); // Set the product ID in hidden input field

                    // Load existing product data into the form
                    $('#updatProductModal').modal('show');

                    // Handle form submission for updating products
                    $('#updateProductForm').on('submit', function(event) {
                        event.preventDefault(); // Prevent default form submission
                $.ajax({
                    url: 'adminupdate/updateproduct.php', // Change to the path of your PHP script
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Optionally, update the table row with the new data
                        
                            alert('Product updated successfully');
                            $('#UpdateProductModal').modal('hide');
                        } else {
                            alert('Error updating product: ' + response.error);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    });
                });

                // Function to load existing product data into the form (you need to implement this)


            </script>



            <!-- Delete Api-->
            <script>
                $(document).on('click', '.delete-product-button', function() {
                    const productId = $(this).data('id'); // Get product ID from data-id attribute
                    const rowSelector = `#product-row-${productId}`; // Get row selector

                    if (confirm('Are you sure you want to delete this product?')) {
                        // Hide the row immediately
                        $(rowSelector).hide();

                        $.ajax({
                            url: 'admindelete/deleteproduct.php', // Path to the delete PHP script
                            type: 'POST',
                            data: { product_id: productId },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alert(response.message);
                        // Remove the row completely if deletion is successful
                                        $(rowSelector).remove();
                                    } else {
                                        alert('Error: ' + response.error);
                                        // Show the row again if there was an error
                                        $(rowSelector).show();
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                                    // Show the row again in case of an AJAX error
                                    $(rowSelector).show();
                                }
                            });
                        }
                    });
            </script>

            <script>
                $(document).on('click', '.delete-category-button', function() {
                    const categoryId = $(this).data('id'); // Get category ID from data-id attribute

                    if (confirm('Are you sure you want to delete this category?')) {
                        $.ajax({
                            url: 'admindelete/deletecategory.php', // Path to your delete PHP script
                            type: 'POST',
                            data: { category_id: categoryId },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alert(response.message);
                                    // Remove the row from the table
                                    $(`#category-row-${categoryId}`).remove();
                                } else {
                                    alert('Error: ' + response.error);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                });
            </script>

            <script>
                $(document).on('click', '.delete-brand-button', function() {
                    const brandId = $(this).data('id'); // Get brand ID from data-id attribute
                    if (confirm('Are you sure you want to delete this brand?')) {
                        $.ajax({
                            url: 'admindelete/deletebrand.php', // Path to your PHP delete script
                            type: 'POST',
                            data: { brand_id: brandId },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alert(response.message);
                                    // Remove the deleted brand row from the table
                                    $(`#brand-row-${brandId}`).remove();
                                } else {
                                    alert('Error: ' + response.error);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                });
            </script>

            <script>
                $(document).on('click', '.delete-customer-button', function() {
                    const customerId = $(this).data('id'); // Get the customer ID
                    if (confirm('Are you sure you want to delete this customer?')) {
                        $.ajax({
                            url: 'admindelete/deletecustomer.php', // Path to the delete PHP script
                            type: 'POST',
                            data: { customer_id: customerId },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alert(response.message);
                                    // Immediately remove the customer row from the table
                                    $(`#customer-row-${customerId}`).remove();
                                } else {
                                    alert('Error: ' + response.error);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                alert('AJAX error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                });
            </script>

    </div>


          

        </div></section>
<!--Show and Hide-->

        <script>
       
            $(document).ready(function() {
                // Function to validate form inputs
                function validateForm(formId) {
                    let isValid = true; // Flag to track validity
                    $(`${formId} input[required]`).each(function() {
                        if ($(this).val() === '') {
                            isValid = false; // Set to false if a field is empty
                            $(this).css('border', '2px solid red'); // Highlight empty field
                        } else {
                            $(this).css('border', ''); // Reset border for valid fields
                        }
                    });
                    return isValid; // Return the validity status
                }
        
                // Add Product
                $(document).on("click", "#addproductsubmit", function(e) {
                    e.preventDefault(); // Prevent form submission
                    if (!validateForm("#addproductform")) {
                        alert("Please fill out all required fields in the product form.");
                        return; // Stop if validation fails
                    }
                    $("#addproductmodal").modal("hide");
        
                    $.ajax({
                        url: "adminadd/addproduct.php",
                        type: "POST",
                        data: $("#addproductform").serialize(),
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "New product added successfully") {
                                alert("Product added successfully!");
                                const product = response.product;
                                const newRow = `
                                    <tr>
                                        <td>PRO_${product.product_id}</td>
                                        <td>${product.product_name}</td>
                                        <td>${product.product_price}</td>
                                        <td>${product.product_description}</td>
                                        <td>${product.product_url}</td>
                                        <td>${product.brand_id}</td>
                                        <td>
                                            <button class="btn btn-info btn-sm">Update</button>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td> 
                                    </tr>`;
                                $("#productBody").append(newRow);
                                $("#addproductform")[0].reset(); // Clear the form fields
                            } else {
                                alert("Failed to add product. Please try again.");
                            }
                        },
                        error: function() {
                            alert("Error in AJAX request. Please try again.");
                        }
                    });
                });
        
                // Add Customer
                $(document).on("click", "#submitaddcustomer", function(e) {
                    e.preventDefault(); // Prevent form submission
                    if (!validateForm("#addcustomerform")) {
                        alert("Please fill out all required fields in the customer form.");
                        return; // Stop if validation fails
                    }
                    $("#addcustomermodal").modal("hide");
        
                    $.ajax({
                        url: "adminadd/addcustomer.php",
                        type: "POST",
                        data: $("#addcustomerform").serialize(),
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "New customer added successfully") {
                                alert("Customer added successfully!");
                                const customer = response.customer;
                                const newRow = `
                                    <tr>
                                        <td>CUST_${customer.customer_id}</td>
                                        <td>${customer.customer_first_name}</td>
                                        <td>${customer.customer_last_name}</td>
                                        <td>${customer.customer_mobile}</td>
                                        <td>${customer.customer_email}</td>
                                        <td>${customer.customer_gender}</td>
                                        <td>
                                            <button class="btn btn-info btn-sm">Update</button>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>`;
                                $("#customersBody").append(newRow);
                                $("#addcustomerform")[0].reset(); // Clear the form fields
                            } else {
                                alert("Failed to add customer. Please try again.");
                            }
                        },
                        error: function() {
                            alert("Error in AJAX request. Please try again.");
                        }
                    });
                });
        
                // Add Brand
                $(document).on("click", "#submitaddbrand", function(e) {
                    e.preventDefault(); // Prevent form submission
                    if (!validateForm("#addbrandform")) {
                        alert("Please fill out all required fields in the brand form.");
                        return; // Stop if validation fails
                    }
                    $("#addbrandmodal").modal("hide");
        
                    $.ajax({
                        url: "adminadd/addbrand.php",
                        type: "POST",
                        data: $("#addbrandform").serialize(),
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "New brand added successfully") {
                                alert("Brand added successfully!");
                                const brand = response.brand;
                                const newRow = `
                                    <tr>
                                        <td>BRAND_${brand.brand_id}</td>
                                        <td>${brand.brand_name}</td>
                                        <td>${brand.brand_position}</td>
                                        <td>${brand.brand_url_name}</td>
                                        <td>${brand.brand_description}</td>
                                        <td>${brand.brand_status}</td>
                                        <td>
                                            <button class="btn btn-info btn-sm">Update</button>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>`;
                                $("#BrandsBody").append(newRow);
                                $("#addbrandform")[0].reset(); // Clear the form fields
                            } else {
                                alert("Failed to add brand. Please try again.");
                            }
                        },
                        error: function() {
                            alert("Error in AJAX request. Please try again.");
                        }
                    });
                });
        
                // Add Category
                $(document).on("click", "#submitaddcategory", function(e) {
                    e.preventDefault(); // Prevent form submission
                    if (!validateForm("#addcategoryform")) {
                        alert("Please fill out all required fields in the category form.");
                        return; // Stop if validation fails
                    }
                    $("#addcategorymodal").modal("hide");
        
                    $.ajax({
                        url: "adminadd/addcategory.php",
                        type: "POST",
                        data: $("#addcategoryform").serialize(),
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "New category added successfully") {
                                alert("Category added successfully!");
                                const category = response.category;
                                const newRow = `
                                    <tr>
                                        <td>${category.category_id}</td>
                                        <td>${category.category_name}</td>
                                        <td>${category.category_description}</td>
                                        <td>${category.category_meta_title}</td>
                                        <td>${category.category_url_name}</td>
                                        <td>
                                            <button class="btn btn-info btn-sm">Update</button>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>`;
                                $("#categoriesBody").append(newRow);
                                $("#addcategoryform")[0].reset(); // Clear the form fields
                            } else {
                                alert("Failed to add category. Please try again.");
                            }
                        },
                        error: function() {
                            alert("Error in AJAX request. Please try again.");
                        }
                    });
                });
        
                // Show modals
                $(document).on("click", ".open", function() {
                    $("#addproductmodal").modal("show");
                });
        
                $(document).on("click", ".close1", function() {
                    $("#addproductmodal").modal("hide");
                });
        
                $(document).on("click", ".openaddcustomer", function() {
                    $("#addcustomermodal").modal("show");
                });
        
                $(document).on("click", ".closeaddcustomer", function() {
                    $("#addcustomermodal").modal("hide");
                });
        
                $(document).on("click", ".openaddbrand", function() {
                    $("#addbrandmodal").modal("show");
                });
        
                $(document).on("click", ".closeaddbrand", function() {
                    $("#addbrandmodal").modal("hide");
                });
        
                $(document).on("click", ".openaddcategory", function() {
                    $("#addcategorymodal").modal("show");
                });
        
                $(document).on("click", ".closeaddcategory", function() {
                    $("#addcategorymodal").modal("hide");
                });





                $(document).on("click", ".openupdateCustomerModal", function() {
                    $("#updateCustomerModal").modal("show");
                });
        
                $(document).on("click", ".closeupdateCustomerModal", function() {
                    $("#updateCustomerModal").modal("hide");
                });





                $(document).on("click", ".openupdateBrandModal", function() {
                    $("#updateBrandModal").modal("show");
                });
        
                $(document).on("click", ".closeupdateBrandModal", function() {
                    $("#updateBrandModal").modal("hide");
                });
                
                $(document).on("click", ".openUpdateCategoryModal", function() {
                    $("#UpdateCategoryModal").modal("show");
                });
        
                $(document).on("click", ".openupdateProductModal", function() {
                    $("#UpdateProductModal").modal("show");
                });
                
                $(document).on("click", ".closeupdatecategoryModal", function() {
                    $("#updateCategoryModal").modal("hide");
                });
                
            });
        </script>
        









        </div>

    </section>



    <!-- ########## END: MAIN PANEL ########## -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>


</body>

<script src="assets/scripts/jquery.min.js"></script>
<script src="assets/scripts/popper.min.js"></script>
<script src="assets/scripts/bootstrap-slider.min.js"></script>
<script src="assets/scripts/bootstrap.min.js"></script>
<script src="assets/scripts/bootstrap.bundle.min.js"></script>
<script src="assets/scripts/bootstrap-select.min.js"></script>
<script src="assets/scripts/bootstrap-tooltip-custom-class.js"></script>x
<script src="assets/scripts/jquery.mCustomScrollbar.js"></script>
<script src="assets/scripts/Chart.min.js"></script>
<script src="assets/scripts/dashboard.js"></script>
<script src="assets/scripts/datatables.min.js"></script>
<script src="assets/scripts/ripple.min.js"></script>
<script src="assets/scripts/custome.js"></script>

</html>