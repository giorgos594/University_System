<?php
session_start();
include("../config/db.php");

/* ===========================
   AUTH CHECK
=========================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role_id = $_SESSION['role_id'];

include("../includes/header.php");

/* ===========================
   CREATE COURSE (PROFESSOR)
=========================== */
if ($role_id == 2 && isset($_POST['create_course'])) {
    $title = trim($_POST['course_title']);
    if (!empty($title)) {
        mysqli_query(
            $conn,
            "INSERT INTO courses (course_title, professor_id)
             VALUES ('$title', $user_id)"
        );
    }
}

/* ===========================
   ADD ASSIGNMENT (PROFESSOR)
=========================== */
if ($role_id == 2 && isset($_POST['add_assignment'])) {
    $course_id = $_POST['course_id'];
    $description = trim($_POST['description']);

    if (!empty($description)) {
        mysqli_query(
            $conn,
            "INSERT INTO assignments (course_id, description, deadline)
             VALUES ($course_id, '$description', CURDATE())"
        );
    }
}

/* ===========================
   SUBMIT ASSIGNMENT (STUDENT)
=========================== */
if ($role_id == 1 && isset($_POST['submit_assignment'])) {
    $assignment_id = $_POST['assignment_id'];

    mysqli_query(
        $conn,
        "INSERT INTO submissions (assignment_id, student_id)
         VALUES ($assignment_id, $user_id)"
    );
}

/* ===========================
   GRADE SUBMISSION (PROFESSOR)
=========================== */
if ($role_id == 2 && isset($_POST['grade_submission'])) {
    $submission_id = $_POST['submission_id'];
    $grade = $_POST['grade'];

    mysqli_query(
        $conn,
        "UPDATE submissions
         SET grade = $grade
         WHERE submission_id = $submission_id"
    );
}
?>

<style>
.dashboard {
    max-width: 1000px;
    margin: 40px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
}

.section {
    margin-top: 40px;
}

.box {
    background: #f4f4f4;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 15px;
}

input, button {
    padding: 8px;
    margin-top: 6px;
}

h2 {
    border-bottom: 2px solid #ddd;
    padding-bottom: 5px;
}
</style>

<div class="dashboard">

<h1>Dashboard</h1>
<p><strong>User:</strong> <?php echo $_SESSION['username']; ?></p>
<p><strong>Role:</strong> <?php echo ($role_id == 1) ? "Student" : "Professor"; ?></p>

<hr>

<!-- =================================================
     STUDENT DASHBOARD
================================================== -->
<?php if ($role_id == 1): ?>

<div class="section">
<h2>Your Assignments & Grades</h2>

<?php
$student_data = mysqli_query(
    $conn,
    "SELECT 
        c.course_title,
        a.assignment_id,
        a.description AS assignment_desc,
        s.submission_id,
        s.grade
     FROM assignments a
     JOIN courses c ON a.course_id = c.course_id
     LEFT JOIN submissions s 
        ON a.assignment_id = s.assignment_id 
        AND s.student_id = $user_id"
);

if (mysqli_num_rows($student_data) == 0):
?>
    <p>No assignments available.</p>
<?php
else:
while ($row = mysqli_fetch_assoc($student_data)):
?>
    <div class="box">
        <strong>Course:</strong> <?php echo $row['course_title']; ?><br>
        <strong>Assignment:</strong> <?php echo $row['assignment_desc']; ?><br>

        <?php if ($row['submission_id']): ?>
            <strong>Status:</strong> Submitted<br>

            <?php if ($row['grade'] !== null): ?>
                <strong>Grade:</strong> <?php echo $row['grade']; ?>
            <?php else: ?>
                <strong>Grade:</strong> Not graded yet
            <?php endif; ?>

        <?php else: ?>
            <strong>Status:</strong> Not submitted<br>
            <form method="post">
                <input type="hidden" name="assignment_id"
                       value="<?php echo $row['assignment_id']; ?>">
                <button name="submit_assignment">Submit Assignment</button>
            </form>
        <?php endif; ?>
    </div>
<?php endwhile; endif; ?>
</div>

<?php endif; ?>

<!-- =================================================
     PROFESSOR DASHBOARD
================================================== -->
<?php if ($role_id == 2): ?>

<div class="section">
<h2>Create Course</h2>
<form method="post">
    <input type="text" name="course_title" required placeholder="Course title">
    <button name="create_course">Create</button>
</form>
</div>

<div class="section">
<h2>Your Courses & Assignments</h2>

<?php
$courses = mysqli_query(
    $conn,
    "SELECT * FROM courses WHERE professor_id = $user_id"
);

while ($course = mysqli_fetch_assoc($courses)):
?>
<div class="box">
    <strong>Course:</strong> <?php echo $course['course_title']; ?>

    <form method="post">
        <input type="hidden" name="course_id"
               value="<?php echo $course['course_id']; ?>">
        <input type="text" name="description"
               placeholder="New assignment description">
        <button name="add_assignment">Add Assignment</button>
    </form>

    <h4>Submissions</h4>

    <?php
    $subs = mysqli_query(
        $conn,
        "SELECT 
            s.submission_id,
            u.username,
            a.description,
            s.grade
         FROM submissions s
         JOIN users u ON s.student_id = u.user_id
         JOIN assignments a ON s.assignment_id = a.assignment_id
         WHERE a.course_id = {$course['course_id']}"
    );

    if (mysqli_num_rows($subs) == 0):
        echo "<p>No submissions yet.</p>";
    else:
        while ($s = mysqli_fetch_assoc($subs)):
    ?>
        <div class="box">
            <strong>Student:</strong> <?php echo $s['username']; ?><br>
            <strong>Assignment:</strong> <?php echo $s['description']; ?><br>

            <?php if ($s['grade'] !== null): ?>
                <strong>Grade:</strong> <?php echo $s['grade']; ?>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="submission_id"
                           value="<?php echo $s['submission_id']; ?>">
                    <input type="number" name="grade" min="0" max="10" required>
                    <button name="grade_submission">Grade</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endwhile; endif; ?>
</div>
<?php endwhile; ?>
</div>

<?php endif; ?>

</div>

<?php include("../includes/footer.php"); ?>
