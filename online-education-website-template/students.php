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


function redirect($url)
{
    echo '<script>window.location.href = "' . $url . '";</script>';
    exit;
}
if (!isset($_SESSION['instructorId'])) {
    header("Location: login.php");
    exit(); // Redirect to login page if not logged in yet
} else {
    $instructor_id = $_SESSION['instructorId'];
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
                        <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu m-0">
                            <a href="instructor-courses.php" class="dropdown-item">My Courses</a>
                            <a href="students.php" class="dropdown-item active">Students</a>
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
            <h1 class="text-white display-1">Students</h1>
        </div>
    </div>
    <!-- Header End -->


    <section class="site-section">
        <div class="container" style="overflow: scroll;">
            <h2 class="text-center mb-5">Students</h2>
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <?php
                $instructorId = $_SESSION['instructorId']; // Assuming instructor ID is stored in session
                $sql_courses = "SELECT id, title FROM courses WHERE instructor_id = '$instructorId'";
                $result_courses = mysqli_query($conn, $sql_courses);
                if (mysqli_num_rows($result_courses) > 0) {
                    while ($course = mysqli_fetch_assoc($result_courses)) {
                        $courseId = $course['id'];
                        $courseTitle = $course['title'];

                        // Fetch students enrolled in the course
                        $sql_students = "SELECT student_id FROM enrollments WHERE course_id = '$courseId'";
                        $result_students = mysqli_query($conn, $sql_students);

                        echo "<tbody>";

                        while ($enrollment = mysqli_fetch_assoc($result_students)) {
                            $studentId = $enrollment['student_id'];

                            // Fetch student name
                            $sql_student_name = "SELECT name FROM user WHERE id = '$studentId'";
                            $result_student_name = mysqli_query($conn, $sql_student_name);
                            $student = mysqli_fetch_assoc($result_student_name);
                            $studentName = $student['name'];

                            // Fetch total assignments for the course
                            $sql_total_assignments = "SELECT COUNT(*) as total_assignments FROM assignments WHERE course_id = '$courseId'";
                            $result_total = mysqli_query($conn, $sql_total_assignments);
                            $total_row = mysqli_fetch_assoc($result_total);
                            $totalAssignments = $total_row['total_assignments'];

                            // Fetch completed assignments for the student
                            $sql_completed_assignments = "SELECT COUNT(*) as completed_assignments FROM submissions 
                                                           WHERE student_id = '$studentId' AND assignment_id IN 
                                                           (SELECT id FROM assignments WHERE course_id = '$courseId')";
                            $result_completed = mysqli_query($conn, $sql_completed_assignments);
                            $completed_row = mysqli_fetch_assoc($result_completed);
                            $completedAssignments = $completed_row['completed_assignments'];

                            // Calculate progress percentage
                            $progressPercentage = ($totalAssignments > 0) ? ($completedAssignments / $totalAssignments) * 100 : 0;

                            // Display student progress
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($studentName) . "</td>";
                            echo "<td>" . htmlspecialchars($courseTitle) . "</td>";
                            echo "<td>" . round($progressPercentage, 2) . "%</td>";
                            echo "</tr>";
                        }

                        echo "</tbody>";
                    }
                } else {
                    echo '<div class="alert alert-danger border-radius-0 text-center" role="alert">
                No Record Found!</div> 
              </div>';
                } ?>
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