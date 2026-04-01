<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Barlow:wght@600&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    body{
        line-height: 1.5;
        font-family: 'Poppins', sans-serif;
        overflow-x:hidden;
    }

    .sl1 {
        display: flex;
        margin: 20px;
        margin-top: 70px;
    }
    .abt{
    margin-top: 75px;
    display: flex;
    align-content: center;
    justify-content: center;
}

*{
    margin:0;
    padding:0;
    box-sizing: border-box;
}

.containerr{
    max-width: 1170px;
    margin:auto;
}

.rows{
    display: flex;
    flex-wrap: wrap;
}

ul{
    list-style: none;
}

.footer{
    background-color: #363b49;
    padding: 70px 0;
}

.footer-col{
    width: 25%;
    padding: 0 15px;
}
.footer-col h4{
    font-size: 18px;
    color: #ffffff;
    text-transform: capitalize;
    margin-bottom: 35px;
    font-weight: 500;
    position: relative;
}

.footer-col h4::before{
    content: '';
    position: absolute;
    left:0;
    bottom: -10px;
    background-color: #e91e63;
    height: 2px;
    box-sizing: border-box;
    width: 50px;
}

.footer-col ul li:not(:last-child){
    margin-bottom: 10px;
}

.footer-col ul li a{
    font-size: 16px;
    text-transform: capitalize;
    color: #ffffff;
    text-decoration: none;
    font-weight: 300;
    color: #bbbbbb;
    display: block;
    transition: all 0.3s ease;
}

.footer-col ul li a:hover{
    color: #ffffff;
    padding-left: 8px;
}

.footer-col .social-links a{
    display: inline-block;
    height: 40px;
    width: 40px;
    background-color: rgba(255,255,255,0.2);
    margin:0 10px 10px 0;
    text-align: center;
    line-height: 40px;
    border-radius: 50%;
    color: #ffffff;
    transition: all 0.5s ease;
}

.footer-col .social-links p {
    color: #ffffff;
}

.footer-col .social-links a:hover{
    color: #24262b;
    background-color: #ffffff;
}

.img{
    display: flex;
    background-size: cover;
    height: 100px;
    width: 100%;
}
#copyright {
    text-align: center;
    width: 100%;
    padding: 50px 0px 50px 0px;
    margin-top: 50px;
    color: #ffffff;
}

/*responsive*/
@media(max-width: 767px){
    .footer-col{
        width: 50%;
        margin-bottom: 30px;
    }
}

@media(max-width: 574px){
    .footer-col{
        width: 100%;
    }
}
</style>

<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <a class="navbar-brand" href="#">Navbar</a>

    <button class="navbar-toggler" type="button" 
    data-bs-toggle="collapse" 
    data-bs-target="#navbarNavAltMarkup">

      <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">

        <a class="nav-link active" href="#">Home</a>
        <a class="nav-link" href="./log.php">Login</a>
        <a class="nav-link" href="./Contact.php">About Us</a>

      </div>
    </div>

  </div>
</nav>


<div class="container-fluid">

<div id="carouselExample" class="carousel slide">

<div class="carousel-inner">

<div class="carousel-item active">
<img src="img/ban.jpeg" class="d-block w-100">
</div>

<div class="carousel-item">
<img src="img/ban.jpeg" class="d-block w-100">
</div>

<div class="carousel-item">
<img src="./img/Hotel03.jpg" class="d-block w-100">
</div>

<div class="carousel-item">
<img src="./img/Hotel01.jpg" class="d-block w-100">
</div>

</div>


<button class="carousel-control-prev"
type="button"
data-bs-target="#carouselExample"
data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>


<button class="carousel-control-next"
type="button"
data-bs-target="#carouselExample"
data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>

</div>

</div>


<div class="row row-cols-1 row-cols-md-2 g-4 mt-3">


<div class="col">
<div class="card">

<img src="img/basic.jpeg" class="card-img-top">

<div class="card-body">

<h5 class="card-title">
Basic Room start Rp. 700.000/night
</h5>

<p class="card-text">
Basic, containing one single bed.
With a room size of 3x3,
suitable for couples at a low price.
</p>

<a href="Booking.php" class="btn btn-primary">
Booking
</a>

</div>
</div>
</div>



<div class="col">
<div class="card">

<img src="img/regular.jpeg" class="card-img-top">

<div class="card-body">

<h5 class="card-title">
Regular Room start Rp. 1.000.000/night
</h5>

<p class="card-text">
Regular, contains hotel rooms
with standard package quality,
small families at an affordable price.
</p>

<a href="Booking.php" class="btn btn-primary">
Booking
</a>

</div>
</div>
</div>



<div class="col">
<div class="card">

<img src="img/vip.jpeg" class="card-img-top">

<div class="card-body">

<h5 class="card-title">
VIP Room start Rp. 1.800.000/night
</h5>

<p class="card-text">
VIP facilities,
semi-luxurious interiors
and complete amenities.
</p>

<a href="Booking.php" class="btn btn-primary">
Booking
</a>

</div>
</div>
</div>



<div class="col">
<div class="card">

<img src="img/luxury.jpeg" class="card-img-top">

<div class="card-body">

<h5 class="card-title">
Luxurious Room start Rp. 2.400.000/night
</h5>

<p class="card-text">
Luxurious,
double king bed,
extra large room,
ultimate luxury experience.
</p>

<a href="Booking.php" class="btn btn-primary">
Booking
</a>

</div>
</div>
</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>