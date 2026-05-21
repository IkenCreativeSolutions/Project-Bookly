<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About | Bookly</title>


   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- tab icon / favicon -->
   <link rel="icon" href="images/logobookly.png" type="image/png">

   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'headeruser.php'; ?>

<div class="heading">
   <h3>About us</h3>
   <p> <a href="home.php">Home</a> / About </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/about-img.jpg" alt="">
      </div>

      <div class="content">
         <h3>why choose us?</h3>
         <p>We are immensely happy in rendering services to a wide range of clients who believe in our spotless and most reliable services. Be it small or large industry, startups or big corporates, today everyone needs digital marketing services to harvest maximum benefits.</p>
         <p>Best Bookly Services from us for maximum remunerations in the digital world, be it branding, marketing strategies or any major objectives of company.</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Customer's reviews</h1>

   <div class="box-container">

      <div class="box">
         <img src="uploaded_img\Tomimbang.jpg" alt="">
         <p>The reading of all good books is like conversation with the finest (people) of the past centuries.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>@EllynTomimbang</h3>
      </div>

      <div class="box">
         <img src="uploaded_img\Banagan.jpg" alt="">
         <p>Until feared i would lose it, i never loved to read. One does not love breathing.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>@WenieBanagan</h3>
      </div>

      
      <div class="box">
         <img src="uploaded_img\Madahan.jpg" alt="">
         <p>Some books are so familiar that reading them is like being home again.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>@RhyxMadahan</h3>
      </div>

    
      <div class="box">
         <img src="uploaded_img/Argallon.jpg" alt="">
         <p>Books are the plane, and the rain, and the road. They are the destination, and the journey.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>@NimrodArgallon</h3>
      </div>

   </div>

</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>