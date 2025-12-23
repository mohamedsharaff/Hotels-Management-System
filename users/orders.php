<!doctype html>
<html lang="en">
  <head>
    <title>Diya Restaurant</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="../css/foods.css">

    <!-- Bootstrap CSS -->
    
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

  <body>

  <?php include '../includes/init.php'; ?>

  <?php

  if ($_SESSION['username'] == null || $_SESSION['username'] == '') {

    header('location:../login.php');
    # code...
  }


        if ($_SESSION['username'] !== null) {
            
            if (isset($_GET['removeOrder'])) {

            Main::RemoveById('orders',$_GET['removeOrder']);
            header("location:orders.php");

            }


        } else {
            
            header("../login.php");
        }
        
  
   ?>

<div class="container">


    <div class="row">
        
        <main class="col-lg-12 col-md-12">
            <section id="popular" class="mb-5">

                <!-- food card  -->
                <h3 class="fw-bold mb-4 mt-4">My Orders</h3>
                <div class="row g-8">
                    

                    <?php

                    if (isset($_GET['cancel'])) {
                        
                        Main::RemoveById('order', $_GET['cancel']);

                    }
                    
                    
                    foreach ( Main::Read("orders WHERE username = '$username' ") as $order) : ?>
                       
                    <div class="col-md-6">

                    <div class="card food-card mt-2">
                            <img src="../images/<?php echo Main::ReadByID('foods',$order['food_id'])['image']; ?>" class="card-img-top" alt="">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">
                                    <h5 class="card-title fw-bold"><?php echo Main::ReadByID('foods',$order['food_id'])['food']; ?></h5>
                                    <span class="text-success fw-bold"><?php echo Main::ReadByID('foods',$order['food_id'])['price']; ?> LKR</span>
                                </div>

                                <p class="m-0 text-info">Your Order is got <?php echo Main::ReadByID('orders',$order['id'])['o_status']; ?></p>
                        
                                <p class="card-text text-muted small m-0">Delivery to - <?php echo Main::ReadByID('orders',$order['id'])['address']; ?></p>
                                <p class="card-text text-danger small m-0"> <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo Main::ReadByID('foods',$order['food_id'])['location']; ?></p>
                                <p class="card-text text-muted small m-0 mb-1"><?php echo Main::ReadByID('foods',$order['food_id'])['restaurant']; ?></p>
                                <a href="?removeOrder=<?php echo $order['id'] ?>" class="btn btn-outline-danger w-100 btn-add"> Cancel </a>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; //if ($foods > 0) { echo 'NO FOODS AVAILABLE IN THIS AREA'; };   ?>

                </div>
            </section>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>