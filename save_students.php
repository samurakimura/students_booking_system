<?php
    $conn=new mysqli("localhost","root"," ","student_db");
    if($conn->connect_error){
        die("connection_failed:" . $conn->connect_error);
    }

    $full_name=$_POST['full_name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $course=$_POST['course'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
    

    $sql="INSERT INTO students(full_name, email, phone, gender, course, dob, address)
    VALUES('$full_name,$email,$phone, $gender,$course, $dob, $address')";

    if($conn->query($sql)===TRUE)
    {
        echo"Registration Successful";
    } else{
        echo"Error:" . $sql . "<br>" . $conn->error;
    }

    $conn->close();
?>