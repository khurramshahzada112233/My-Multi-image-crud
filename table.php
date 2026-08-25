<?php
include('./connection.php');
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table class="table" border="1px">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Email</th>
                <!-- <th>Date OF Birth</th> -->
                <th>phone</th>
                <th>password</th>
                <th>Address</th>
                <th>image</th>
                <th>operation</th>
               
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM `form1`";
            $run = mysqli_query($conn, $sql);
            while ($fet = mysqli_fetch_assoc($run)) {

            
            ?>
                <tr>
                    <td><?php echo $fet['id'] ?></td>
                    <td><?php echo $fet['fname'] ?></td>
                    <td><?php echo $fet['email'] ?></td>
                    <td><?php echo $fet['phone'] ?></td>
                    <td><?php echo $fet['password'] ?></td>
                    <td><?php echo $fet['address'] ?></td>
                    <td>
                    <?php
                      $pic=unserialize($fet['image']);
                      foreach($pic as $pix){
                      ?>
                    <img src="<?php echo './img/'.$pix?>" width="100px" alt="">
                    <?php   
                      }
                    ?>
                    </td>
                    <td><a href="./update.php?upid=<?php echo $fet['id']?>"><button>Update</button></a>
                    <a href="./delete.php?delid=<?php echo $fet['id']?>"><button>Delete</button></a></td>
                </tr>
            <?php
            }
            ?>

        </tbody> <img src="<?php echo './img/'.$fet['image']?>" width="100px" alt="">
    </table>
</body>

</html>