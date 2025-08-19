<?php
include_once 'database.php';
session_start();

if (!(isset($_SESSION['email']))) {
    header("location:login.php");
}

$email = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eid = $_GET['eid'];
    $qid = $_GET['qid'];
    $answer = $_POST['ans'];

    // Check if the answer is correct
    $query = mysqli_query($con, "SELECT * FROM questions WHERE qid='$qid' AND eid='$eid'");
    $question = mysqli_fetch_array($query);
    $correctAnswer = $question['correct_answer']; // Assuming there's a column for the correct answer

    if ($answer == $correctAnswer) {
        // Update score in history
        $updateQuery = mysqli_query($con, "UPDATE history SET score = score + 1 WHERE eid='$eid' AND email='$email'");
    }

    // Move to the next question
    $nextQuestion = $_GET['n'] + 1;
    $totalQuestions = $_GET['t'];

    if ($nextQuestion <= $totalQuestions) {
        header("location:welcome.php?q=quiz&step=2&eid=$eid&n=$nextQuestion&t=$totalQuestions");
    } else {
        // Redirect to results page
        header("location:welcome.php?q=result&eid=$eid");
    }
}
?>