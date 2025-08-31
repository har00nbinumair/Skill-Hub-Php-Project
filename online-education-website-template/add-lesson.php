<?php
session_start();

$servername = "YOUR_DB_HOST";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DB_NAME";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $lesson_title = $_POST['title'];
    $lesson_description = $_POST['description'];
    $course_id = $_POST['course_id'];

    // Initialize variables for file paths
    $videoPath = '';
    $presentationPath = '';
    $readingMaterialPath = '';

    // Handling video upload
    if (isset($_FILES['video'])) {
        $video = $_FILES['video'];
        $videoMaterialName = $_FILES['video']['name'];
        $videoFolder = 'course-videos\ '; // Ensure this folder exists
        $videoPath = $videoFolder . basename($video['name']);
        move_uploaded_file($video['tmp_name'], $videoPath);
    }

    // Handling presentation upload
    if (isset($_FILES['presentation'])) {
        $presentation = $_FILES['presentation'];
        $presentationMaterialName = $_FILES['presentation']['name'];
        $presentationFolder = 'course-presentations\ '; // Ensure this folder exists
        $presentationPath = $presentationFolder . basename($presentation['name']);
        move_uploaded_file($presentation['tmp_name'], $presentationPath);
    }

    // Handling reading material upload
    if (isset($_FILES['reading_material'])) {
        $readingMaterial = $_FILES['reading_material'];
        $readingMaterialName = $_FILES['reading_material']['name'];
        $readingMaterialFolder = 'course-materials\ '; // Ensure this folder exists
        $readingMaterialPath = $readingMaterialFolder . basename($readingMaterial['name']);
        move_uploaded_file($readingMaterial['tmp_name'], $readingMaterialPath);
    }

    // Insert lesson details into the database
    $sql = "INSERT INTO `lessons` (`course_id`, `lesson_title`, `lesson_description`, `lesson_video`, `lesson_presentation`, `lesson_reading_material`) VALUES ('$course_id', '$lesson_title', '$lesson_description', '$videoMaterialName', '$presentationMaterialName', '$readingMaterialName')";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<form id='redirectForm' action='add-lesson.php' method='post'>";
        echo "<input type='hidden' name='course_id' value='" . htmlspecialchars($course_id) . "'>";
        echo "</form>";
        echo "<script>document.getElementById('redirectForm').submit();</script>";
    }

}

function redirect($url)
{
    echo '<script>window.location.href = "' . $url . '";</script>';
    exit;
}
// Create Connection

if (isset($_POST['delete_lesson'])) {
    $course_id = $_POST['course_id'];
    $lesson_id = $_POST['lesson_id'];
    $sql = "DELETE FROM lessons WHERE course_id = '$course_id' AND id = '$lesson_id'";
    // echo $sql;
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<form id='redirectForm' action='add-lesson.php' method='post'>";
        echo "<input type='hidden' name='course_id' value='" . htmlspecialchars($course_id) . "'>";
        echo "</form>";
        echo "<script>document.getElementById('redirectForm').submit();</script>";
    }
}

if (isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];
} else {
    header('Location: instructor-courses.php');
    exit();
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
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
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
            <a href="instructor-dashboard.php" class="navbar-brand ml-lg-3">
                <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-book-reader mr-3"></i>SkillHub</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="instructor-dashboard.php" class="nav-item nav-link">Home</a>
                    <a href="instructor-courses-page.php" class="nav-item nav-link">Courses</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu m-0">
                            <a href="instructor-courses.php" class="dropdown-item">My Courses</a>
                            <a href="students.php" class="dropdown-item">Students</a>
                            <a href="submitted-assignments.php" class="dropdown-item">Submitted Assignments</a>
                            <a href="submitted-exams.php" class="dropdown-item">Submitted Exams</a>
                        </div>
                    </div>
                    <a href="logout.php" class="nav-item nav-link">Log Out</a>
                </div>
                <?php
                if (!isset($_SESSION['login'])) {
                    echo '<a href="" class="btn btn-primary py-2 px-4 d-none d-lg-block">Join Us</a>';
                } else {
                    echo '<a href="create-course.php" class="btn btn-primary py-2 px-4 d-none d-lg-block">Create  Course</a>';
                }
                ?>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Header Start -->
    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: 90px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-1">Lessons</h1>
        </div>
    </div>
    <!-- Header End -->

    <section class="site-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2>Add Lessons</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-lg-12">
                    <form class="p-4 p-md-5 border rounded" method="post" enctype="multipart/form-data">
                        <h3 class="text-black mb-5 border-bottom pb-2">Details</h3>
                        <div class="form-group">
                            <label for="title">Lesson Title</label>
                            <input type="text" class="form-control" id="title" name="title" title="Lesson Title"
                                placeholder="Introduction">
                        </div>

                        <div class="form-group">
                            <label for="description">Lesson Description</label>
                            <textarea class="form-control" style="height: 200px;" type="text" id="description" required
                                name="description" title="description">You can write overview of the lesson!</textarea>
                        </div>

                        <div class="form-group">
                            <label for="video">Lesson Video</label> <br>
                            <label class="btn btn-primary btn-md btn-file">
                                Browse File<input type="file" accept="video/*" required name="video" hidden>
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="presentation">Upload Presentation</label> <br>
                            <label class="btn btn-primary btn-md btn-file">
                                Browse File<input type="file" name="presentation" hidden>
                            </label>
                        </div>

                        <div class="form-group">
                            <label for="reading_material">Upload Reading Material</label> <br>
                            <label class="btn btn-primary btn-md btn-file">
                                Browse File<input type="file" name="reading_material" hidden>
                            </label>
                        </div>
                        <div class="row align-items-center mb-5">
                            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                            <div class="col-lg-4 ml-auto">
                                <div class="row justify-content-end">
                                    <div class="col-12 col-lg-6">
                                        <button class="btn btn-block btn-primary btn-md" name="submit">Confirm</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <section class="site-section">
        <div class="container" style="overflow: scroll;">
            <h2 class="text-center mb-5">Course Lessons</h2>
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Lesson Title</th>
                        <th>Lesson Video</th>
                        <th>Reading Material</th>
                        <th>Presentation</th>
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM `lessons` WHERE `course_id`='$course_id'";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $row['lesson_title']; ?></td>
                                <td>
                                    <video src="<?php echo 'course-videos\ ' .$row['lesson_video']; ?>" controls
                                        style="height:200px; width:300px;">
                                </td>
                                <td>
                                    <a href="<?php echo 'course-materials\ ' . $row['lesson_reading_material']; ?>"
                                        target="_blank">View

                                    </a>
                                </td>
                                <td>
                                    <a href="<?php echo 'course-presentations\ ' .$row['lesson_presentation'] ?>"
                                        target="_blank">View</a>
                                </td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                                        <input type="hidden" name="lesson_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_lesson" class="btn btn-danger px-4">Delete</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="edit-lesson.php">
                                        <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                                        <input type="hidden" name="lesson_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="edit_lesson" class="btn btn-primary px-4">Edit</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                    } ?>
                </tbody>
            </table>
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
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Terms &
                            Condition</a>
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
                    <p class="m-0">Copyright &copy; <a class="text-white" href="#">Your Site Name</a>. All Rights
                        Reserved.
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