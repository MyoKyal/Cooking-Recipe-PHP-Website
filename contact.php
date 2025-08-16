
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact</title>

  <link rel="icon" href="cookingPhp\images\yummify-high-resolution-logo.png">

  <!--header icon link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

  <link rel="stylesheet" type="text/css" href="css/contact.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <link rel="stylesheet" type="text/css" href="css/headerHome.css">
</head>
<body>


 <!--Header-->
<?PHP include("header.php") ?>

<!--Header End-->



<!--contact-->
<section class="contact">
    <div class="content">
      <h2>Contact Us - Yummify</h2>
      <p>Welcome to Yummify.Ltd. cook and learn courses, recipes, and best dishes, top chefs across the globe and make your plan happen wherein we provide you best services. You can contact us by filling form and submit it or can directly email and phone contact details are given left side.</p>
    </div>
    <div class="container">
      <div class="contactInfo">
        <div class="box">
          <div class="icon"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
            <div class="text">
              <h3>Address</h3>
              <p>No. 1111 Parami Road Hlaing Tsp. <br> Yangon</p>
            </div>
        </div>
        <div class="box">
          <div class="icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
            <div class="text">
              <h3>Phone</h3>
              <p>+ 91 9758900888, 11888, 22888</p>
            </div>
        </div>
        <div class="box">
          <div class="icon"><i class="fa fa-mobile" aria-hidden="true"></i></div>
            <div class="text">
              <h3>Mobile Phone</h3>
              <p>+959-773849374, +959-773849375</p>
            </div>
        </div>
        <div class="box">
          <div class="icon"><i class="fa fa-envelope" aria-hidden="true"></i></div>
            <div class="text">
              <h3>Email</h3>
              <p>yummify@gmail.com</p>
            </div>
        </div>
          
        </div>
        <div class="contactForm">
          <form>
            <h2>Send Message</h2>
            <div class="inputBox">             
              <input type="text" name="" required id="contactN" placeholder="Full Name"> 
              <label id="invalidCN" style="color: red; visibility: hidden;"></label>
            </div>
            <div class="inputBox">
              <input type="text" name="" pattern="[\w]{9,}.@gmail.com" required placeholder="Email" id="contactE">
              <label id="invalidCE" style="color: red; visibility: hidden;"></label>
            </div>
            <div class="inputBox">
              <input type="tel" name="" required placeholder="Phone Number" id="contactT">
              <label id="invalidCT" style="color: red; visibility: hidden;" ></label>
            </div>
            <div class="inputBox">
              <textarea name="" required placeholder="type your message"></textarea> 
            </div>
            <div class="inputBox">
              <input type="submit" name="" value="Send" onclick="contactValid()">
            </div>
          </form>
        </div>
      </div>
    <div class="contactbot">
      <h2 class="txt">Connect with us</h2>
      <div class="sci">
        <a href="https://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://www.instagram.com"  target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://www.twitter.com"  target="_blank"><i class="fa-brands fa-twitter"></i></a>
        <a href="https://www.discord.com"  target="_blank"><i class="fa-brands fa-discord"></i></a>
    </div>


  </section>

<!-- contact section ends -->



  <!-- brand slider section starts -->

  <section class="brand-container">
    
    <div class="swiper-container">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2021/02/FoodPanda-logo-tumb.jpg" alt="b1" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2024/09/Fritos-Logo-tumb.png" alt="b2" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2024/07/Garden-of-Life-Logo-tumb.png" alt="b3" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2023/07/Lucky-Me-Logo-tumb.png" alt="b4" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2024/06/BabyRuth-Logo-tumb.png" alt="b5" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2022/01/Barilla-logo-tumb.jpg" alt="b6" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2024/06/Carnation-Logo-tumb.png" alt="b6" class="brandimg"></div>
        <div class="swiper-slide"><img src="https://1000logos.net/wp-content/uploads/2024/07/DiGiorno-Logo-tumb.png" alt="b6" class="brandimg"></div>
      </div>
    </div>
  </section>

 <?php include("footer.php")?>



	<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<!-- brand slider section ends -->



<script src="js/contact.js"></script>
<script src="js/script.js"></script> 
</body>
</html>
