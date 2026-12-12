<?php include('views delete,modify.php');?>
<?php include('conn.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>read</title>
</head>
<body>
    <table>
        <thead>
        <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>password</th>
        </tr>
</thead>
<tbody>
    <?php
$query = "select * from 'students'";
$result = mysqli_query($connection,$query);
if($result){
    die("query failed".mysqli_error());
    }
    else{
        while($row =mysqli_fetch_assoc($result)){
            ?>
            <tr>
        <td><?php echo $row['id'];?></td>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['email'];?></td>
       <td><?php echo $row['password'];?></td>
       </tr>
       <?php
        }
    }
?>
   
</tbody>
    </table>
</body>
</html>
