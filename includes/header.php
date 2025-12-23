<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <a class="navbar-brand" href="foods.php">Diya Restaurant</a>
    <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
        aria-expanded="false" aria-label="Toggle navigation"></button>
    <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
           
            <li class="nav-item">
                <a class="nav-link" href="orders.php">Orders</a>
            </li>

            

        </ul>

        <?php if($_SESSION['username'] !== null || $_SESSION['location'] !== null || $_SESSION['role'] !== null || $_SESSION['contact'] !== null || $_SESSION['address'] !== null ) { ?>

        <div class="form-inline my-2 my-lg-0 text-light">
            Delivery to : <?php echo $address; ?>    

            <a href="../login.php" class="btn btn-outline-light ml-3">Logout</a>

        </div>

        <?php } ?>

    </div>
</nav><br><br>

<!-- <div class="bg-light p-1 mb-2"><marquee behavior="" direction="right" class="text-dark"><b>DEVELOPED BY SABEJINI VIMALAKUMARN</b></marquee></div> -->