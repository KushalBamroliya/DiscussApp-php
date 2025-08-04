<?php
session_start();

include("../common/db.php");
// print_r($_POST)
if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    $user = $conn->prepare("insert into users 
    (`id`, `username`, `email`, `password`, `address`) 
    values (NULL, '$username', '$email', '$password', '$address')");

    $result = $user->execute();
    // $user->insert_id;
    if ($result) {
        $_SESSION['user'] = ['username' => $username, "email" => $email, "userid" => $user->insert_id];
        header("location: /discuss");
    } else {
        echo "data not insert, fail";
    }
} else if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "select * from users where email='$email' && password='$password'";

    $result = $conn->query($query);
    // echo $result->num_rows;
    $username = "";
    $userid = "";
    if ($result->num_rows == 1) {
        foreach ($result as $row) {
            $username = $row['username'];
            $userid = $row['id'];
        }
        $_SESSION['user'] = ['username' => $username, "email" => $email, "userid" => $userid];
        header("location: /discuss");
    } else {
        echo "data not insert, fail";
    }
} else if (isset($_GET['logout'])) {
    session_unset();
    header("location: /discuss");
} else if (isset($_POST['ask'])) {
    echo "<pre>";
    // print_r($_POST);
    // print_r($_SESSION);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $categoryid = $_POST['category'];
    $userid = $_SESSION['user']['userid'];

    $question = $conn->prepare("insert into questions 
    (`id`, `title`, `description`, `categoryid`, `userid`) 
    values (NULL, '$title', '$description', '$categoryid', '$userid')");

    $result = $question->execute();
    // $user->insert_id;
    if ($result) {
        header("location: /discuss");
    } else {
        echo "question not insert, fail";
    }
} else if (isset($_POST['answer'])){
    echo "<pre>";
    // print_r($_POST);
    $answer = $_POST['answer'];
    $questionid = $_POST['questionid'];
    $userid = $_SESSION['user']['userid'];

    $answer = $conn->prepare("insert into answers 
    (`id`, `answer`, `questionid`, `userid`) 
    values (NULL, '$answer', '$questionid', '$userid')");

    $result = $answer->execute();
    // $user->insert_id;
    if ($result) {
        header("location: /discuss/?q-id=$questionid");
        echo "msg send,  Thank you";
    } else {
        echo "answer not insert, fail";
    }
}
