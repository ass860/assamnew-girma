<?php
$conn =mysqli_connect("localhost","root","","du");
if(isset($_POST['register']))
    {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql ="INSERT INTO students(name,email,password) VALUES('$name','$email','$pass')";

    $data=mysqli_query($conn,$sql);
    if($data){
        echo "<script> alert('data insert succesfully');</script>";
    
    }else{
echo "<script> alert('data is not insert succesfully');</script>";

    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create php page</title>
    <style>
        body{
    border:2px solid;
    background-color: bisque;
}
h1{
    background-color: black;
    color: white;
    text-align: center;
}
.j{
    background:grey;
    border:2px solid;
}

    </style>
</head>
<body>
    <div class="j">
<h1>CREATE FILE STUDENT MANAGMENT</h1>
<div>
    <form action="#" method="POST">
        <div>
            <label>name</label>
            <input type="text" name="username">
        </div>
        <br>
        <div>
            <label>email</label>
            <input type="email" name="email">
        </div>
        <br>
         <div>
            <label>password</label>
            <input type="password" name="password">
        </div>
        <br>
        <div>
            <input type="submit" name="register" value="register">
        </div>

    </form>
</div>
</div>


</body>
</html>