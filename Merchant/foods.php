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

    if ($role == 'merchant') {

        if (isset($_POST['btn-add'])) {
            
            $img_name = time().$_FILES['i-img']['name'];
            $img = move_uploaded_file($_FILES['i-img']['tmp_name'], '../images/'.$img_name ) ;

            $ifood = $_POST['i-food'];
            $idetails = $_POST['i-details'];
            $iprice = $_POST['i-price'];
            $ilocation = $_POST['i-location'];
            
            Main::Create('foods','food,image,details,restaurant,location,price', "'$ifood','$img_name','$idetails','$username','$ilocation','$iprice'");
            
            header('location:foods.php');

        }    

        if (isset($_POST['btn-edit'])) {

            $ifood = $_POST['i-food'];
            $idetails = $_POST['i-details'];
            $iprice = $_POST['i-price'];
            $ilocation = $_POST['i-location'];

            $img_name = time().$_FILES['i-img']['name'];
            $img = move_uploaded_file($_FILES['i-img']['tmp_name'], '../images/'.$img_name ) ;


            Main::UpdateById('foods',"food = '$ifood' , details = '$idetails' , price = '$iprice' , location = '$ilocation' , image = '$img_name' ",$_GET['edit']);
            header('location:foods.php');

        }
        
        if (isset($_GET['delete'])) {
            
            $id = $_GET['delete'];
            Main::RemoveById('foods',$id);
            mysqli_query($conn , "DELETE FROM cart WHERE food_id = '$id' " );
            mysqli_query($conn , "DELETE FROM orders WHERE food_id = '$id' " );

            header('location:foods.php');

        }


    } else {
        
        header('location:../login.php');
    }
  
   ?>

<div class="container">

<?php if(isset($_GET['create'])):  ?>

    <!-- create  -->

    <form action="" method="post" class="bg-light  p-4 rounded" style="border: solid 1px gray;" enctype="multipart/form-data">

        <h5 class="text-dark mb-4"><b>Create</b></h5>

        <input name="i-food" type="text" class="form-control mt-1" placeholder="Food" require>
        <input name="i-img" type="file" class="form-control mt-1" placeholder="Image" require>
        <input name="i-details" type="text" class="form-control mt-1" placeholder="Details " require>
        <input name="i-price" type="number" class="form-control mt-1" placeholder="Price " require>
        
        <!-- location  -->
            <select name="i-location" id="" class="form-control mt-1">
                <option value="Batticaloa">Batticaloa</option>
                <option value="Ampara">Ampara</option>
                <option value="Kalmunai">Kalmunai</option>
                <option value="Nintavur">Nintavur</option>
                <option value="Sammanturai">Sammanturai</option>
                <option value="Pottuvil">Pottuvil</option>
                <option value="Colombo">Colombo</option>
                <option value="Negombo">Negombo</option>
                <option value="Anuradhapura">Anuradhapura</option>
                <option value="Jaffna">Jaffna</option>
                <option value="Galle">Galle</option>
                <option value="Kandy">Kandy</option>
                <option value="Trincomalee">Trincomalee</option>
                <option value="Matara">Matara</option>
                <option value="Nuwara Eliya">Nuwara Eliya</option>
                <option value="Ella">Ella</option>
                <option value="Haputale">Haputale</option>
                <option value="Dambulla">Dambulla</option>
                <option value="Sigiriya">Sigiriya</option>
                <option value="Mirissa">Mirissa</option>
                <option value="Polonnaruwa">Polonnaruwa</option>
                <option value="Weligama">Weligama</option>
                <option value="Ratnapura">Ratnapura</option>
                <option value="Kurunagale">Kurunagale</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Mannar">Mannar</option>
                <option value="Badulla">Badulla</option>
            </select>

        <button name="btn-add" type="submit" class="btn btn-success mt-1 w-50">ADD IT</button>

    </form>
     
<?php endif; ?>


<?php if(isset($_GET['edit'])):  ?>

    <!-- edit  -->

    <form action="" method="post" class="bg-light  p-4 rounded" style="border: solid 1px gray;" enctype="multipart/form-data">

        <h5 class="text-dark mb-4"><b>Edit</b></h5>

        <input name="i-food" value="<?php echo Main::ReadByID('foods',$_GET['edit'])['food']; ?>" type="text" class="form-control mt-1" placeholder="Food" require>
        <input name="i-img" value="<?php echo Main::ReadByID('foods',$_GET['edit'])['image']; ?>" type="file" class="form-control mt-1" placeholder="Image" require>
        <input name="i-details" value="<?php echo Main::ReadByID('foods',$_GET['edit'])['details']; ?>" type="text" class="form-control mt-1" placeholder="Details " require>
        <input name="i-price" value="<?php echo Main::ReadByID('foods',$_GET['edit'])['price']; ?>" type="number" class="form-control mt-1" placeholder="Price " require>
        
        <!-- location  -->
            <select name="i-location" id="" class="form-control mt-1">
                <option value="Batticaloa">Batticaloa</option>
                <option value="Ampara">Ampara</option>
                <option value="Kalmunai">Kalmunai</option>
                <option value="Nintavur">Nintavur</option>
                <option value="Sammanturai">Sammanturai</option>
                <option value="Pottuvil">Pottuvil</option>
                <option value="Colombo">Colombo</option>
                <option value="Negombo">Negombo</option>
                <option value="Anuradhapura">Anuradhapura</option>
                <option value="Jaffna">Jaffna</option>
                <option value="Galle">Galle</option>
                <option value="Kandy">Kandy</option>
                <option value="Trincomalee">Trincomalee</option>
                <option value="Matara">Matara</option>
                <option value="Nuwara Eliya">Nuwara Eliya</option>
                <option value="Ella">Ella</option>
                <option value="Haputale">Haputale</option>
                <option value="Dambulla">Dambulla</option>
                <option value="Sigiriya">Sigiriya</option>
                <option value="Mirissa">Mirissa</option>
                <option value="Polonnaruwa">Polonnaruwa</option>
                <option value="Weligama">Weligama</option>
                <option value="Ratnapura">Ratnapura</option>
                <option value="Kurunagale">Kurunagale</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Mannar">Mannar</option>
                <option value="Badulla">Badulla</option>
            </select>

        <button name="btn-edit" type="submit" class="btn btn-success mt-1 w-50">Update</button>

    </form>
     
<?php endif; ?>
    


    <div class="row">
        
        <main class="col-lg-12 col-md-12">
            <section id="popular" class="mb-5">

                <!-- food card  -->
                <h3 class="fw-bold mb-4 mt-4">Total Food Items</h3>

                <a href="?create" class="btn btn-outline-success">ADD FOOD</a>
                <div class="row g-8">
                    

                    <?php

                    if (isset($_GET['cancel'])) {
                        
                        Main::RemoveById('order', $_GET['cancel']);

                    }
                    
                    
                    foreach ( Main::Read("foods WHERE restaurant = '$username' ORDER BY id DESC ") as $foods) : ?>
                       
                    <div class="col-md-6">

                    <div class="card food-card mt-2">
                            <img src="../images/<?php echo $foods['image']; ?>" class="card-img-top" alt="">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">
                                    <h5 class="card-title fw-bold"><?php echo $foods['food']; ?></h5>
                                    <span class="text-success fw-bold"><?php echo $foods['price']; ?> LKR</span>
                                </div>
                        
                                <p class="card-text text-muted small m-0"><?php echo $foods['details']; ?></p>
                                <p class="card-text text-danger small m-0"><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $foods['location']; ?></p>
                                <p class="card-text text-muted small m-0 mb-1"><?php echo $foods['restaurant']; ?></p>
                                <a href="?edit=<?php echo $foods['id'] ?>" class="btn btn-info btn-add w-50"><i class="fa fa-pencil-square" aria-hidden="true"></i> Edit</a>
                                <a href="?delete=<?php echo $foods['id'] ?>" class="btn btn-danger btn-add"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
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