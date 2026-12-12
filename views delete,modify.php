//views,delete and update from php
<?php

$conn =mysqli_connect("localhost","root","","du");
if(isset($_GET['id']))
    {
    $s_id = $_GET['id'];
    $del_sql= "delete from students where id='$s_id'";
    $data = mysqli_query($conn,$del_sql);
   }
$sql ="select * from students";
$result=mysqli_query($conn,$sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table ,tr,th,td{
            border:2px solid;
        }
        th{
            background:grey;
        }
        a{
            color:black;
            border:2px solid;
            border-radues:3px;
            background:red
        }
        h1,a{
            background:black;
            color:white;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1><a href="create.php"> INSERT DATA FROM DATABASE SERVER</a></h1>
    <table>
        <tr>
            <th>ID</th>
            <th>name</th>
            <th>email</th>
            <th>password</th>
            <th>delete</th>
            <th>modify</th>
        </tr>
        <?php

        while($row=mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['name'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['password'] ?></td>
            <td><a href="views delete,modify.php?id=<?php echo $row['id'] ?>">delete</a></td>
            <div id="m">
                <td><a href="update.php?id=<?php echo $row['id'] ?>">modify</a></td>
            </div>
        </tr>

      <?php
            }
            ?>
    </table>
</body>
</html>