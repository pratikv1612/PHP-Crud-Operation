<?php
    session_start();

    require("config.php");

    if(isset($_POST['save_stud'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $course = $_POST['course'];

        $stmt = $conn->prepare("INSERT INTO stud_crud (name, email, number, course) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $email, $number, $course); 

        if($stmt->execute()){
            $_SESSION['status'] = "Student details added successfully!";

        }else{
            $_SESSION['status'] = "Failed to add student details!";
        }       

        $stmt->close();
        header("Location:student_create.php");
        exit();
    }

   if(isset($_POST['update_stud'])){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $course = $_POST['course'];

        $stmt = $conn->prepare("UPDATE stud_crud SET name=?, email=?, number=?, course=? WHERE id=?");
        $stmt->bind_param("ssisi", $name, $email, $number, $course, $id);

        if($stmt->execute()){
            $_SESSION['status'] = "Student details updated successfully!";
        } else {
            $_SESSION['status'] = "Failed to update student details!";
        }

        $stmt->close();
        header("Location: student_create.php");
        exit();
    }

    if(isset($_GET['delete_id'])){
        $id = $_GET['delete_id'];

        $stmt = $conn->prepare("DELETE FROM stud_crud WHERE id=?");
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            $_SESSION['status'] = "Student details deleted successfully!";
        } else {
            $_SESSION['status'] = "Failed to delete student details!";
        }

        $stmt->close();
        header("Location: index.php");
        exit();
    }
?>