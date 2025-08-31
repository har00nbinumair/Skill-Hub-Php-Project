<?php
session_start();
if (!isset($_SESSION['studentId'])) {
    header("Location: login.php");
    exit(); // Redirect to login page if not logged in yet
} else {
    // Get student's information
    $studentId = $_SESSION['studentId'];
}
$servername = "YOUR_DB_HOST";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DB_NAME";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['course_id'])) {
    $courseId = $_POST['course_id'];
    // echo $courseId;
} else {
    header("Location: student_courses.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quiz_submit'])) {
    $score = 0;
    $totalQuestions = 0;

    // Fetch questions for the quiz
    $quizId = $_POST['quiz_id']; // Get the quiz ID from the form
    $sql_questions = "SELECT * FROM `questions` WHERE `quiz_id` = '$quizId'";
    $result_questions = mysqli_query($conn, $sql_questions);

    while ($questionrow = mysqli_fetch_assoc($result_questions)) {
        $totalQuestions++;
        $questionId = $questionrow['id'];
        $correctAnswer = $questionrow['correct_answer']; // Fetch the correct answer from the column

        // Check if the answer was provided
        if (isset($_POST["question_$questionId"]) && $_POST["question_$questionId"] == $correctAnswer) {
            $score++;
        }
    }

    // Show the result in an alert
    echo "<script>alert('You scored $score out of $totalQuestions');</script>";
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

    <link rel="stylesheet" href="css/watch_course.css">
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
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="course.php" class="nav-item nav-link">Courses</a>
                    <a href="student_courses.php" class="nav-item nav-link">My Courses</a>
                </div>
                <?php
                if (!isset($_SESSION['login'])) {
                    echo '<a href="login.php" class="btn btn-primary py-2 px-4 d-none d-lg-block">LogIn</a>';
                } else {
                    echo '<a href="logout.php" class="btn btn-primary py-2 px-4 d-none d-lg-block">LogOut</a>';
                }
                ?>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
    <section>
        <h1 class="text-center my-5">Watch Course</h1>
        <?php
        if (isset($_POST['assignment_submit'])) {
            $assignmentId = $_POST['assignment_id'];

            // Fetch the assignment deadline from the database
            $sql_deadline = "SELECT deadline FROM assignments WHERE id = '$assignmentId'";
            $result_deadline = mysqli_query($conn, $sql_deadline);
            $assignmentRow = mysqli_fetch_assoc($result_deadline);
            $deadline = $assignmentRow['deadline'];

            // Get the current date
            $currentDate = date('Y-m-d');

            // Check if the current date is after the deadline
            if ($currentDate > $deadline) {
                echo '<div class="alert alert-danger border-radius-0 text-center" role="alert">
                You cannot upload your answers after the deadline: ' . $deadline . '.</div> ';
            } else {
                $targetDir = "submissions/"; // Directory where files will be uploaded
                $targetFile = $targetDir . basename($_FILES["answer_file"]["name"]);

                // Try to upload file
                move_uploaded_file($_FILES["answer_file"]["tmp_name"], $targetFile);
                // Save the file path in the database
                $sql = "INSERT INTO submissions (assignment_id, student_id, file_path) VALUES ('$assignmentId', '{$_SESSION['studentId']}', '$targetFile')";
                mysqli_query($conn, $sql);
            }
        }

        if (isset($_POST['exam_submit'])) {
            $examId = $_POST['exam_id'];

            // Fetch the exam deadline from the database
            $sql_deadline = "SELECT deadline FROM exams WHERE id = '$examId'";
            $result_deadline = mysqli_query($conn, $sql_deadline);
            $examRow = mysqli_fetch_assoc($result_deadline);
            $deadline = $examRow['deadline'];

            // Get the current date
            $currentDate = date('Y-m-d');

            // Check if the current date is after the deadline
            if ($currentDate > $deadline) {
                echo '<div class="alert alert-danger border-radius-0 text-center" role="alert">
                You cannot upload your answers after the deadline: ' . $deadline . '.</div> 
              </div>';
            } else {
                $targetDir = "submissions/"; // Directory where files will be uploaded
                $targetFile = $targetDir . basename($_FILES["answer_file"]["name"]);

                // Try to upload file
                move_uploaded_file($_FILES["answer_file"]["tmp_name"], $targetFile);
                // Save the file path in the database
                $sql = "INSERT INTO exam_submissions (exam_id, student_id, file_path) VALUES ('$examId', '{$_SESSION['studentId']}', '$targetFile')";
                mysqli_query($conn, $sql);
            }
        }
        ?>
        <div class="watch_container">
            <aside class="sidebar">
                <h2>Lessons</h2>
                <ul id="topicList">
                    <?php
                    $sql = "SELECT * FROM `assignments` WHERE `course_id` ='$courseId'";
                    $result2 = mysqli_query($conn, $sql);
                    $sql_quizzes = "SELECT * FROM `quizzes` WHERE `course_id` = '$courseId'";
                    $result_quizzes = mysqli_query($conn, $sql_quizzes);
                    $sql = "SELECT * FROM `lessons` WHERE `course_id` = '$courseId'";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                    $i = 0;
                    $assignment = 3;
                    $quiz = 1;
                    if (mysqli_num_rows($result)) {
                        while ($i < mysqli_num_rows($result)) {
                            echo '<li data-target="topic_' . $i . '">' . $row['lesson_title'] . '</li>';
                            if ($i == $quiz && mysqli_num_rows($result_quizzes) > 0) {
                                $quizrow = mysqli_fetch_assoc($result_quizzes);
                                echo '<li data-target="quiz_' . $i . '">' . $quizrow['quiz_title'] . '</li>';
                                $quiz += 4;
                            }
                            if ($i == $assignment && mysqli_num_rows($result2) > 0) {
                                $row2 = mysqli_fetch_assoc($result2);
                                echo '<li data-target="assignment_' . $i . '">' . $row2['assignment_title'] . '</li>';
                                $assignment += 4;
                            }
                            $i++;
                        }
                    }
                    $examSql = "SELECT * FROM `exams` WHERE `course_id` = '$courseId'";
                    $examResult = mysqli_query($conn, $examSql);
                    $examRow = mysqli_fetch_assoc($examResult);
                    if (mysqli_num_rows($examResult) > 0) {
                        echo '<li data-target="exam">' . $examRow['exam_title'] . '</li>';
                    }
                    ?>
                </ul>
            </aside>
            <?php
            $sql2 = "SELECT * FROM `assignments` WHERE `course_id` ='$courseId'";
            $result2 = mysqli_query($conn, $sql2);
            // print_r($row2);
            $sql = "SELECT * FROM `lessons` WHERE `course_id` = '$courseId'";
            $result = mysqli_query($conn, $sql);
            $sql_quizzes = "SELECT * FROM `quizzes` WHERE `course_id` = '$courseId'";
            $result_quizzes = mysqli_query($conn, $sql_quizzes);
            $i = 0;
            $quizRow = 1;
            $assignment = 3;
            if (mysqli_num_rows($result) > 0) {
                while ($i < mysqli_num_rows($result)) {
                    $row = mysqli_fetch_assoc($result);

                    ?>
                    <div class="content" id="topic_<?php echo $i; ?>">
                        <?php
                        if (!$row['lesson_video'] == "") {
                            echo '<video id="videoPlayer" width="600" controls>
                       <source id="videoSource" src="course-videos\ ' .$row['lesson_video'] . '"
                           type="video/mp4">
                       Your browser does not support the video tag.
                   </video> ';
                        }
                        ?>
                        <?php
                        if (!$row['lesson_presentation'] == "") {
                            echo '<div id="presentation" class="presentation">' .
                                '<h2>Lesson Presentation</h2>' .
                                '<h4><a href="" class="btn btn-primary" download="' . 'course-presentation/' . $row['lesson_presentation'] . '">Download Presentation</a></h4>' .
                                '</div>';
                        }
                        ?>
                        <?php
                        if (!$row['lesson_reading_material'] == "") {
                            echo '<div id="material" class="material">' .
                                '<h2>Lesson Material</h2>' .
                                '<h4><a target="_blank" class="btn btn-primary" href="' . 'course-materials\ ' . $row['lesson_reading_material'] . '">Reading Material</a></h4>' .
                                '</div>';
                        }
                        ?>
                        <div id="description" class="description">
                            <h2>Lesson Description</h2>
                            <p><?php echo $row['lesson_description']; ?></p>
                        </div>
                    </div>

                    <?php
                    if ($i == $quizRow && mysqli_num_rows($result_quizzes) > 0) {
                        $quizrow = mysqli_fetch_assoc($result_quizzes);

                        // Display quiz title and description
                        echo '<div class="content" id="quiz_' . $i . '">';
                        echo '<h2>' . $quizrow['quiz_title'] . '</h2>';
                        echo '<p>' . $quizrow['quiz_description'] . '</p>';

                        // Start the form
                        // Start the form
            
                        echo '<form method="POST" action="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">'; // Submit to the same page
                        echo '<input type="hidden" name="course_id" value="' . $courseId . '">'; // Hidden input for course ID
                        echo '<input type="hidden" name="quiz_id" value="' . $quizrow['id'] . '">'; // Hidden input for quiz ID
            
                        // Fetch questions for the quiz
                        $quizId = $quizrow['id']; // Get the quiz ID
                        $sql_questions = "SELECT * FROM `questions` WHERE `quiz_id` = '$quizId'";
                        $result_questions = mysqli_query($conn, $sql_questions);

                        // Initialize a counter for option letters
                        $optionCounter = ['a', 'b', 'c', 'd'];

                        while ($questionrow = mysqli_fetch_assoc($result_questions)) {
                            // Display the question
                            echo '<div class="question">';
                            echo '<h3>' . $questionrow['question_text'] . '</h3>'; // Display the question text
            
                            // Fetch options for the question
                            $questionId = $questionrow['id']; // Get the question ID
                            $sql_options = "SELECT * FROM `options` WHERE `question_id` = '$questionId'";
                            $result_options = mysqli_query($conn, $sql_options);

                            // Display the options
                            echo '<ul class="options">';
                            $index = 0; // Initialize index for option letters
                            while ($optionrow = mysqli_fetch_assoc($result_options)) {
                                // Use the index to get the corresponding letter
                                $optionLetter = $optionCounter[$index]; // Get the letter (a, b, c, d)
                                echo '<li>';
                                echo '<input type="radio" name="question_' . $questionId . '" value="' . $optionLetter . '"> '; // Use letter as value
                                echo $optionrow['option_text']; // Display the option text
                                echo '</li>';
                                $index++; // Increment index for the next option
                            }
                            echo '</ul>'; // Close options list
                            echo '</div>'; // Close question div
                        }

                        // Add a submit button
                        echo '<button type="submit" name="quiz_submit" class="btn btn-primary">Submit Quiz</button>';
                        echo '</form>'; // Close the form
                        echo '</div>'; // Close quiz content div
                        $quizRow += 4;
                    }


                    if ($i == $assignment && mysqli_num_rows($result2) > 0) {
                        $row2 = mysqli_fetch_assoc($result2);
                        $assignmentId = $row2['id'];
                        $checkSql = "SELECT * FROM `submissions` WHERE `assignment_id`='$assignmentId' AND `student_id`='{$_SESSION['studentId']}'";
                        $checkResult = mysqli_query($conn, $checkSql);
                        echo '<div class="content" id="assignment_' . $i . '">
                    <div id="description" class="description">
                    <h2>' . $row2['assignment_title'] . '</h2>
                        <h3>Assignment Description</h3>
                        <p>' . $row2['assignment_description'] . '</p>
                        <h3>Deadline: <small>' . $row2['deadline'] . '</small></h3>
                        <h3>Total Marks: <small>' . $row2['marks'] . '</small></h3>';
                        if (mysqli_num_rows($checkResult) > 0) {
                            $checkRow = mysqli_fetch_assoc($checkResult);
                            echo '<h3>Obtained Marks: <small>' . $checkRow['marks'] . '</small></h3>';
                        } else {
                            echo '<a href="" class="btn btn-primary" download="assignment-material\ ' .$row2['material'] . '">Download Questionnaire</a>
                     <form method="POST"  class="mt-3" enctype="multipart/form-data">
                        <h3>Submit Answers</h3>
            <input type="hidden" name="course_id" value="' . $courseId . '">
            <input type="hidden" name="assignment_id" value="' . $row2['id'] . '">
            <input type="file" name="answer_file" required>
            <button type="submit" name="assignment_submit" class="btn btn-primary">Upload Answers</button>
        </form>';
                        }
                        echo '</div>
                </div>';
                        $assignment += 4;
                    }
                    $i++;
                }
            }
            $examSql = "SELECT * FROM `exams` WHERE `course_id` = '$courseId'";
            $examResult = mysqli_query($conn, $examSql);
            if (mysqli_num_rows($examResult) > 0) {
                while ($examRow = mysqli_fetch_assoc($examResult)) {
                    $examId = $examRow['id'];
                    $checkSql = "SELECT * FROM `exam_submissions` WHERE `exam_id`='$examId' AND `student_id`='{$_SESSION['studentId']}'";
                    $checkResult = mysqli_query($conn, $checkSql);
                    echo '<div class="content" id="exam">
                    <div id="description" class="description">
                    <h2>' . $examRow['exam_title'] . '</h2>
                        <h3>Assignment Description</h3>
                        <p>' . $examRow['exam_description'] . '</p>
                        <h3>Deadline: <small>' . $examRow['deadline'] . '</small></h3>
                        <h3>Total Marks: <small>' . $examRow['marks'] . '</small></h3>';
                    if (mysqli_num_rows($checkResult) > 0) {
                        $checkRow = mysqli_fetch_assoc($checkResult);
                        echo '<h3>Obtained Marks: <small>' . $checkRow['marks'] . '</small></h3>';
                    } else {
                        echo '<a href="" class="btn btn-primary" download="exam-material\ ' .$examRow['exam_material'] . '">Download Questionnaire</a>
                        <form method="POST"  class="mt-3" enctype="multipart/form-data">
                        <h3>Submit Answers</h3>
            <input type="hidden" name="course_id" value="' . $courseId . '">
            <input type="hidden" name="exam_id" value="' . $examRow['id'] . '">
            <input type="file" name="answer_file" required>
            <button type="submit" name="exam_submit" class="btn btn-primary">Upload Answers</button>
        </form>';
                    }
                    '</div>
                </div>';
                }
            }
            ?>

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
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Privacy
                            Policy</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Terms &
                            Condition</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Regular
                            FAQs</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Help &
                            Support</a>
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
    <script>
        // Show the first topic by default
        document.getElementById('topic_0').style.display = 'block';

        // Get all the topic list items
        const topics = document.querySelectorAll('#topicList li');

        // Add click event listener to each topic
        topics.forEach(topic => {
            topic.addEventListener('click', () => {
                console.log(`Clicked on: ${topic.textContent}`); // Log the clicked topic
                const targetId = topic.getAttribute('data-target');

                // Hide all content divs
                const contents = document.querySelectorAll('.content');
                contents.forEach(content => {
                    content.style.display = 'none';
                });

                // Show the selected content div
                const targetContent = document.getElementById(targetId);
                targetContent.style.display = 'block';
            });
        });

    </script>
</body>

</html>