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
    $course_id = $_POST['course_id'];
    $quiz_title = $_POST['quiz_title']; // Assuming you have a quiz title input
    $quiz_description = $_POST['quiz_description']; // Assuming you have a quiz description input

    // Insert quiz details into the quizzes table
    $sql_quiz = "INSERT INTO quizzes (course_id, quiz_title, quiz_description) 
                  VALUES ('$course_id', '$quiz_title', '$quiz_description')";

    if (mysqli_query($conn, $sql_quiz)) {
        $quiz_id = mysqli_insert_id($conn); // Get the inserted quiz ID

        // Loop through the questions
        foreach ($_POST['questions'] as $index => $question) {
            $correct_answer = $_POST['correct_answers'][$index + 1]; // Get the correct answer for the question

            // Insert the question into the questions table
            $sql_question = "INSERT INTO questions (quiz_id, question_text, correct_answer) 
                             VALUES ('$quiz_id', '$question', '$correct_answer')";
            mysqli_query($conn, $sql_question);

            // Get the inserted question ID
            $question_id = mysqli_insert_id($conn);

            // Insert options for the current question
            foreach ($_POST['options'][$index + 1] as $option_key => $option_value) {
                $sql_option = "INSERT INTO options (question_id, option_text) 
                               VALUES ('$question_id', '$option_value')";
                mysqli_query($conn, $sql_option);
            }
        }
    }
}

function redirect($url)
{
    echo '<script>window.location.href = "' . $url . '";</script>';
    exit;
}
// Create Connection

if (isset($_POST['delete_quiz'])) {
    $quiz_id = $_POST['quiz_id'];
    $course_id = $_POST['course_id'];

    // Delete the quiz from the database
    $delete_query = "DELETE FROM quizzes WHERE id = '$quiz_id' AND course_id = '$course_id'";
    $result = mysqli_query($conn, $delete_query);
    if ($result) {
        echo "<form id='redirectForm' action='add-quiz.php' method='post'>";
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
            <h1 class="text-white display-1">Quizzes</h1>
        </div>
    </div>
    <!-- Header End -->

    <section class="site-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2>Add Quiz</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-lg-12">
                    <form class="p-4 p-md-5 border rounded" method="post" enctype="multipart/form-data">
                        <h3 class="text-black mb-5 border-bottom pb-2">Create Multiple Choice Quiz</h3>
                        <div class="form-group">
                            <label for="quiz_title">Quiz Title</label>
                            <input type="text" class="form-control" id="quiz_title" name="quiz_title" title="Quiz Title"
                                placeholder="Enter Quiz Title" required>
                        </div>

                        <div class="form-group">
                            <label for="quiz_description">Quiz Description</label>
                            <textarea class="form-control" style="height: 200px;" id="quiz_description" required
                                name="quiz_description"
                                title="Quiz Description">You can write an overview of the quiz!</textarea>
                        </div>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-group">
                                <h3 for="question_<?php echo $i; ?>">Question <?php echo $i; ?></h3>
                                <input type="text" class="form-control" id="question_<?php echo $i; ?>" name="questions[]"
                                    placeholder="Enter Question <?php echo $i; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="option_a_<?php echo $i; ?>">Option A</label>
                                <input type="text" class="form-control" id="option_a_<?php echo $i; ?>"
                                    name="options[<?php echo $i; ?>][a]" placeholder="Enter Option A" required>
                            </div>

                            <div class="form-group">
                                <label for="option_b_<?php echo $i; ?>">Option B</label>
                                <input type="text" class="form-control" id="option_b_<?php echo $i; ?>"
                                    name="options[<?php echo $i; ?>][b]" placeholder="Enter Option B" required>
                            </div>

                            <div class="form-group">
                                <label for="option_c_<?php echo $i; ?>">Option C</label>
                                <input type="text" class="form-control" id="option_c_<?php echo $i; ?>"
                                    name="options[<?php echo $i; ?>][c]" placeholder="Enter Option C" required>
                            </div>

                            <div class="form-group">
                                <label for="option_d_<?php echo $i; ?>">Option D</label>
                                <input type="text" class="form-control" id="option_d_<?php echo $i; ?>"
                                    name="options[<?php echo $i; ?>][d]" placeholder="Enter Option D" required>
                            </div>

                            <div class="form-group">
                                <label for="correct_answer_<?php echo $i; ?>">Correct Answer</label>
                                <select class="form-control" id="correct_answer_<?php echo $i; ?>"
                                    name="correct_answers[<?php echo $i; ?>]" required>
                                    <option value="">Select Correct Answer</option>
                                    <option value="a">Option A</option>
                                    <option value="b">Option B</option>
                                    <option value="c">Option C</option>
                                    <option value="d">Option D</option>
                                </select>
                            </div>
                        <?php endfor; ?>

                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                        <!-- Assuming course_id is set -->
                        <button class="btn btn-block btn-primary btn-md" name="submit">Create Quiz</button>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <section class="site-section">
        <div class="container" style="overflow: scroll;">
            <h2 class="text-center mb-5">Course Quizzes</h2>
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Quiz Title</th>
                        <th>Question 1</th>
                        <th>Question 2</th>
                        <th>Question 3</th>
                        <th>Question 4</th>
                        <th>Question 5</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <?php
                $query = "
                   SELECT q.id AS quiz_id, q.quiz_title, qs.question_text, q.course_id
                   FROM quizzes q
                   LEFT JOIN questions qs ON q.id = qs.quiz_id
                   WHERE q.course_id = '$course_id'"; // Make sure to set $course_id accordingly
                
                $result = mysqli_query($conn, $query);

                $quizzes = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $quiz_id = $row['quiz_id'];
                    if (!isset($quizzes[$quiz_id])) {
                        $quizzes[$quiz_id] = [
                            'quiz_title' => $row['quiz_title'],
                            'questions' => [],
                            'course_id' => $row['course_id']
                        ];
                    }
                    $quizzes[$quiz_id]['questions'][] = $row['question_text'];
                } ?>
                <tbody>
                    <?php foreach ($quizzes as $quiz_id => $quiz): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($quiz['quiz_title']); ?></td>
                            <?php
                            // Display questions, filling empty columns if less than 5
                            for ($i = 0; $i < 5; $i++):
                                if (isset($quiz['questions'][$i])): ?>
                                    <td><?php echo htmlspecialchars($quiz['questions'][$i]); ?></td>
                                <?php else: ?>
                                    <td></td>
                                <?php endif;
                            endfor; ?>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="course_id" value="<?php echo $quiz['course_id']; ?>">
                                    <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
                                    <button type="submit" name="delete_quiz" class="btn btn-danger px-4">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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