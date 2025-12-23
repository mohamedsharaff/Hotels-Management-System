<!doctype html>
<html lang="en">
  <head>
    <title>Food - Orders</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

  <?php include '../includes/init.php'; ?>

  <?php

  if ($role !== 'merchant') {
    
    header('location:../login.php');

  }

  if (isset($_GET['delete'])) {
 
    Main::RemoveById('orders',$_GET['delete']);
    header("location:orders.php");
     
  }
    
    if (isset($_GET['edit'])) {

        if (isset($_POST['btn-update'])) {
            $status = $_POST['i_status'];

            Main::UpdateById('orders',"o_status = '$status' ",$_GET['edit']);
            header('location:orders.php');

        }
        
        ?>
        
        <form action="" method="post" class="d-flex mb-2 container">
            <select name="i_status" id="" class="form-control">
                <option value="Accepted">Accepted</option>
                <option value="Cooking">Cooking</option>
                <option value="Ready">Ready</option>
                <option value="Out for delivey">Out for delivey</option>
                <option value="Delivered">Delivered</option>
            </select> 

            <button name="btn-update" class="btn btn-primary ml-2">Update</button>

        </form>
        
        <?php

    }

  ?>


  <table class="table table-hover container">
    <thead class="thead-inverse">
        <tr>
            <th>IMAGE</th>
            <th>FOOD</th>
            <th>CONTACT</th>
            <th>ADDRESS</th>
            <th>PRICE</th>
            <th>STATUS</th>
            <th>DATE</th>
            <th>TIME</th>
            <th>ACTION</th>
        </tr>
        </thead>
        <tbody>

            <?php foreach (Main::Read("orders WHERE restaurant = '$username' ORDER BY id DESC") as $order) : ?>

            <tr>
                <td><img width="80px" height="50px" style="object-fit: cover;" src="../images/<?php echo Main::ReadByID('foods',$order['food_id'])['image'] ?>" alt=""></td>
                <td><?php echo Main::ReadByID('foods',$order['food_id'])['food'] ?></td>
                <td><a href="tel:<?php echo $order['contact']; ?>"><?php echo $order['contact']; ?></a></td>
                <td><?php echo $order['address']; ?></td>
                <td><?php echo $order['price']; ?></td>
                <td><?php echo $order['o_status']; ?></td>
                <td><?php echo $order['date']; ?></td>
                <td><?php echo $order['time']; ?></td>
                <td>
                    <a href="?edit=<?php echo $order['id'] ?>" class="btn btn-info"><i class="fa fa-pencil-square" aria-hidden="true"></i></a>
                    <a href="?delete=<?php echo $order['id'] ?>" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                </td>
            </tr>

            <?php endforeach; ?>
            
        </tbody>
  </table>

      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>