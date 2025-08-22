<?php
session_start();

// Check if the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) && $_SESSION['role'] !== 'admin') {
    // If no valid session for admin, redirect to login page
    header("Location: ../login.php");
    exit();
}
?>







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
        /* Style for table container */
        .table-responsive {
            width: 100%;
            overflow-x: auto;  /* Enables horizontal scrolling */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling on mobile devices */
        }

        /* Basic table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }

        thead th {
            /* Header text color */
            padding: 12px;
            text-align: left;
            font-weight: bold;
        
            top: 0;
            z-index: 2;
        }

        /* Styling for table rows */
        tbody td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        /* Responsive font size for smaller screens */
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }
            tbody td, thead th {
                padding: 6px;
            }
        }

        /* Zebra striping for better readability */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Style buttons in table */
        .btn {
            font-size: 12px;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .btn-info {
            background-color: #17a2b8;
            color: #fff;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #fff;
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
            <a href="index.php"><img src="assets/image/logo.png" alt="MS Admin Panel" width="80" /></a>
        </div>
        <ul class="custom-scroll">
            <li><a href="index.php" class="waves-effect waves-primary"><i
                        class="la la-dashboard"></i>Dashboard</a></li>
            
            <li><a href="customers.php" class="waves-effect waves-primary"><i class="la la-users">

            </i>Registers</a></li>
             <li><a href="products.php" class="waves-effect waves-primary"><i
                        class="la la-shopping-cart"></i>Products</a></li>
            <li class="dropdown-sub-menu active">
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
                                
                                <li><a class=" waves-effect waves-light" id="logout"><i
											class="la la-power-off"></i> Sign Out</a></li>
                            </ul>
                        </div>
                        <!-- dropdown-menu -->
                    </div> <script>
                            $(document).ready(function() {
                                $("#logout").click(function() {
                                    // Optional: Show a confirmation prompt
                                    if (confirm("Are you sure you want to log out?")) {
                                        // Perform logout actions (redirect or clear session)
                                        window.location.href = "logout"; // Change '/logout' to your actual logout URL
                                    }
                                });
                            });
                            </script>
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
            <script>
                $(document).ready(function(){
                    // AJAX call to get the order status counts
                    $.ajax({
                        url: "adminorders/ordercounts.php", // Replace with the path to your PHP file
                        type: "GET",
                        dataType: "json",
                        success: function(response) {
                            // Access the count values for each order status
                            const status0 = response.order_status_0;
                            const status1 = response.order_status_1;
                            const status2 = response.order_status_2;
                            const status3 = response.order_status_3;
                            const status4 = response.order_status_4;


                            // Example: Update HTML elements with the count values
                            $("#status0Count").text(status0);
                            $("#status1Count").text(status1);
                            $("#status2Count").text(status2);
                            $("#status3Count").text(status3);
                            $("#status4Count").text(status4);
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching order status counts:", error);
                        }
                    });
                });
                
            </script>




            <div class="pagetitle">
                <h4>Order Details</h4>
            </div>
            <div class="row" id="order">
                <div class="col-12 col-md-6 col-lg-3 mb-5 mb-lg-0">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2" ><span id="status3Count"></span>+</h2>
                            <p class="mb-0">Delivered</p>
                        </div>
                        <canvas id="UploadedPhotos" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 mb-5 mb-lg-0">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2"><span id="status0Count"></span>+</h2>
                            <p class="mb-0">Confirmed</p>
                        </div>
                        <canvas id="DownloadedPhotos" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2"><span id="status1Count"></span>+</h2>
                            <p class="mb-0">Shipped</p>
                        </div>
                        <canvas id="Sold" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="text-secondary font-weight-bold mb-2"><span id="status2Count"></span>+</h2>
                            <p class="mb-0">Canceled</p>
                        </div>
                        <canvas id="PendingPayment" style="width: 100%;height: 80px;"></canvas>
                    </div>
                </div>
            </div>
                
                <script>
                     $('#order').click(function() {
        window.location.href = "orders.php";
    });
                </script>
            
            <div class="row my-5">
                <div class="col-12 col-lg-12">
                    <div class="card  border-0">
                        <div class="card-header py-4">
                            <h2 class="text-secondary font-weight-bold mb-0">Brands</h2>
                        </div>
                        <div class="card-body" style="position:relative; padding: 50px; max-width: 120%;">
                            <table   id="datatable4" class="table-responsive1 table-responsive ">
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



            <script>
                function loadbrands(){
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
                    };
                    loadbrands();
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
                                    loadbrands();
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
                                loadbrands();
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
                                    loadbrands();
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