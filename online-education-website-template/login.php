<?php
session_start();
// Create Connection

$servername = "YOUR_DB_HOST";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DB_NAME";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

function redirect($url)
{
  echo '<script>window.location.href = "' . $url . '";</script>';
  exit;
}

// Form handeling

if (isset($_POST['signup'])) {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $type = $_POST['type'];
  $password = $_POST['password'];
  if ($type == 'student') {
    $sql = "INSERT INTO user (`name`, `phone`, `email`, `password`, `type`, `status`) VALUES ('$name', '$phone', '$email', '$password', '$type', 'pending')";
    $fire = mysqli_query($conn, $sql);
    redirect('login.php');
  } else if ($type == 'instructor' || $type == 'admin') {
    $sql = "INSERT INTO user (`name`, `phone`, `email`, `password`, `type`, `status`) VALUES ('$name', '$phone', '$email', '$password', '$type', 'approved')";
    $fire = mysqli_query($conn, $sql);
    redirect('login.php');
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>SkillHub - Learning Management System</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="Free HTML Templates" name="keywords">
  <meta content="Free HTML Templates" name="description">

  <!-- Favicon -->
  <link href="img/favicon.ico" rel="icon">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
    rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

  <!-- Customized Bootstrap Stylesheet -->
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <!-- Topbar Start -->
  <div class="container-fluid bg-dark">
    <div class="row py-2 px-lg-5">
      <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
        <div class="d-inline-flex align-items-center text-white">
          <small><i class="fa fa-phone-alt mr-2"></i>+012 345 6789</small>
          <small class="px-3">|</small>
          <small><i class="fa fa-envelope mr-2"></i>info@example.com</small>
        </div>
      </div>
      <div class="col-lg-6 text-center text-lg-right">
        <div class="d-inline-flex align-items-center">
          <a class="text-white px-2" href="">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a class="text-white px-2" href="">
            <i class="fab fa-twitter"></i>
          </a>
          <a class="text-white px-2" href="">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a class="text-white px-2" href="">
            <i class="fab fa-instagram"></i>
          </a>
          <a class="text-white pl-2" href="">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- Topbar End -->


  <!-- Navbar Start -->
  <div class="container-fluid p-0">
    <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
      <a href="index.php" class="navbar-brand ml-lg-3">
        <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-book-reader mr-3"></i>SkillHub</h1>
      </a>
    </nav>
  </div>
  <!-- Navbar End -->


  <!-- Header Start -->
  <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 90px;">
    <div class="container text-center py-5">
      <h1 class="text-white display-1">SignUp / LogIn</h1>
    </div>
  </div>
  <!-- Header End -->
  <?php
  if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM `user` WHERE `email`='$email' AND `password`='$password'";
    $fire = mysqli_query($conn, $query);

    if (mysqli_num_rows($fire) > 0) {
      $row = mysqli_fetch_array($fire);
      $id = $row['id'];
      $_SESSION['login'] = "loggedIn";
      if ($row['type'] == 'student') {
        if ($row['status'] == 'approved') {
          $_SESSION['studentId'] = $id;
          redirect('index.php');
        } else {
          echo '<div class="alert alert-danger border-radius-0 text-center" role="alert">
          Your account is not verified yet. Please come back later!
        </div>';
        }
      }
      if ($row['type'] == 'instructor') {
        $_SESSION['instructorId'] = $id;
        redirect('instructor-dashboard.php');
      }
      if ($row['type'] == 'admin') {
        $_SESSION['adminId'] = $id;
        redirect('startbootstrap-sb-admin-2-gh-pages/admin-index.php');
      }
    } else {
      echo '<div class="alert alert-danger border-radius-0 text-center" role="alert">
  Invalid Email or Password!
</div>';
    }
  }
  ?>
  <section class="site-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-5">
          <h2 class="mb-4">Sign Up</h2>
          <form action="" method="post" enctype="multipart/form-data" class="p-4 border rounded">

            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="name">Full Name</label>
                <input type="text" id="name" class="form-control" name="name" required placeholder="Full Name">
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="phone">Phone Number</label>
                <input type="telephone" id="phone" class="form-control" name="phone" required
                  placeholder="Phone Number">
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="email">Email</label>
                <input type="email" id="email" class="form-control" name="email" required placeholder="Email">
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 d-flex mb-3 mb-md-0">
                <select name="type" id="name" required class="form-control">
                  <option value="">Select Role</option>
                  <option value="student">Student</option>
                  <option value="instructor">Instructor</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
            </div>
            <div class="row form-group mb-4">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="password">Password</label>
                <input type="password" id="password" class="form-control" name="password" required
                  placeholder="Password">
              </div>
            </div>

            <div class="row form-group">
              <div class="col-md-12">
                <input type="submit" value="Sign Up" name="signup" class="btn px-4 btn-primary text-white">
              </div>
            </div>

          </form>
        </div>

        <div class="col-lg-6">
          <h2 class="mb-4">Log In</h2>
          <form action="" method="post" class="p-4 border rounded">
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="email">Email</label>
                <input type="text" id="email" class="form-control" name="email" placeholder="Email">
              </div>
            </div>
            <div class="row form-group mb-4">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Password">
              </div>
            </div>

            <div class="row form-group">
              <div class="col-md-12">
                <input type="submit" value="Log In" name="login" class="btn px-4 btn-primary text-white">
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer Start -->
  <div class="container-fluid position-relative overlay-top bg-dark text-white-50 py-5" style="margin-top: 90px;">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Get In Touch</h3>
          <p><i class="fa fa-map-marker-alt mr-2"></i>123 Street, New York, USA</p>
          <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
          <p><i class="fa fa-envelope mr-2"></i>info@example.com</p>
          <div class="d-flex justify-content-start mt-4">
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-twitter"></i></a>
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-facebook-f"></i></a>
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-linkedin-in"></i></a>
            <a class="text-white" href="#"><i class="fab fa-2x fa-instagram"></i></a>
          </div>
        </div>
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Our Courses</h3>
          <div class="d-flex flex-column justify-content-start">
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Web Design</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Apps Design</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Marketing</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Research</a>
            <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>SEO</a>
          </div>
        </div>
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Quick Links</h3>
          <div class="d-flex flex-column justify-content-start">
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Privacy Policy</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Terms & Condition</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Regular FAQs</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Help & Support</a>
            <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>Contact</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid bg-dark text-white-50 border-top py-4"
    style="border-color: rgba(256, 256, 256, .1) !important;">
    <div class="container">
      <div class="row">
        <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
          <p class="m-0">Copyright &copy; <a class="text-white" href="#">Your Site Name</a>. All Rights Reserved.
          </p>
        </div>
        <div class="col-md-6 text-center text-md-right">
          <p class="m-0">Designed by <a class="text-white" href="https://htmlcodex.com">HTML Codex</a>
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- Footer End -->


  <!-- Back to Top -->
  <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i
      class="fa fa-angle-double-up"></i></a>


  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/counterup/counterup.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="js/main.js"></script>
</body>

</html>