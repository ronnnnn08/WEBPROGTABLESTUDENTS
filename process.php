<?php

include "connection.php";

if(isset($_POST["register"])){
    $student_no = $_POST["student_no"];
    $student_name = $_POST["student_name"];
    $course = $_POST["course"];

    if($student_no == ""){
        header("Location: index.php?info=Student Number is required!");
        exit();
    }
    else if($student_name == ""){
        header("Location: index.php?info=Student Name is required!");
        exit();
    }
    else if($course == ""){
        header("Location: index.php?info=Course is required!");
        exit();
    }
    else{
        $sql = "INSERT INTO students(student_no, student_name, course)VALUES('$student_no','$student_name','$course')";

        if(mysqli_query($conn, $sql)){
            header("Location: index.php?info=Student registered successfully!");
            exit();
        }
        else{
            header("Location: index.php?info=".urlencode(mysqli_error($conn)));
            exit();
        }
    }
}

?>