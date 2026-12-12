<?php
$conn = mysqli_connect("localhost","root","","du");
$s_id=$_GET['id'];
$get_sql="select * from students where id='$s_id'";
$query=mysqli_query($conn,$get_sql);
$row= mysqli_fetch_assoc($query);
if(isset($_POST['modify'])){
    $s_id=$_GET['id'];
    $s_name=$_POST['name'];
    $s_email=$_POST['email'];
        $update_sql = "update students set name='$s_name',email='$s_email' where id='$s_id'";
        $data = mysqli_query($conn,$update_sql);
        if($data){
            echo "<script>alert('data modify is secssesflly')</script>";
        }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update page</title>
    <style>
        body{
            border:2px solid;
            height:100px";
            width: 100px;
        }
        h1{
            border:2px solid;
            color:white;
            background:black;
        }
        .c{
            border: 2px solid;
            background:blue;
            color:white;
        }
    </style>
</head>
<body>
<div class="c">
   <h1>UPDATE FORM DATA</h1> 
   <form action="" method="POST">
   <div>
    <label>name</label>
    <input type=" text" name="name" value="<?php echo $row['name'] ?>" >
   </div>
   <br>
   <div>
    <label>email</label>
    <input type=" email" name="email" value="<?php echo $row['email'] ?>">
   </div>
   <br>
   <br>
   <div>
    <input type="submit" name="modify" value="modify">
   </div>
   </div>
</form>
</body>
</html>