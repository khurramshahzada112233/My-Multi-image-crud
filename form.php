<?php include("connection.php")?>

<?php
error_reporting(0);
if(isset($_POST['sub']))
{
    $fname2=  $_POST['fname'];
    $email2= $_POST['email'];
    $phone2=            $_POST['phone'];
    $password2=         $_POST['password'];
    $address2=          $_POST['address'];
    $img=$_FILES['image']['name'];
    if($fname2 !="" && $email2 !="" && $phone2 !="" && $password2 !="" && $address2 !="" && $img !="")
    {     
      foreach($img as $pic){

        $exe=strtolower(pathinfo($pic,PATHINFO_EXTENSION)); 
        $arr=array("png","jpg","jpeg");
        if(in_array($exe,$arr)){
          $pic2=rand(1,99999).".".$exe;
          $pix[]=$pic2;
          $msg="right";
        }else{
          $msg="not right";
          break;
        }
      }
     
      if($msg=="right"){
        $pic3=serialize($pix);
     
         $query="INSERT INTO `form1` (`fname`,`email`,`phone`,`password`,`address`,`image`)
        VALUES('$fname2','$email2','$phone2','$password2','$address2','$pic3')";
        
        $data=mysqli_query($conn,$query);   
        if($data)
        {
          foreach($pix as $key=>$pic4){
            move_uploaded_file($_FILES['image']['tmp_name'][$key],'./img/'.$pic4);
          }
            
            echo"<script>alert('Data Inserted');</script>";
        }
        else{
            echo" Data not Insert";
        }


      }












      



      }
else{
    echo"Please Fill the form";
}


    
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stylish Admission Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
      background-color: #ffffff;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      padding: 30px;
      max-width: 600px;
      margin: auto;
      margin-top: 60px;
    }
    .form-control, .form-select, textarea {
      border-radius: 10px;
      box-shadow: none;
      transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus, textarea:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }
    .btn-custom {
      background-color: #6c63ff;
      color: white;
      border-radius: 30px;
      padding: 10px 30px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #574b90;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2 class="text-center mb-4">Admission Form</h2>
  <form  method="post" enctype="multipart/form-data">
    <!-- Full Name -->
    <div class="mb-3">
      <label for="fullName" class="form-label">Full Name</label>
      <input type="text" name="fname" class="form-control" id="fullName" placeholder="Enter your full name"  >
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email"  name="email" class="form-control" id="email" placeholder="Enter your email"  >
    </div>

    <!-- Phone Number -->
    <div class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
      <input type="tel" name="phone" class="form-control" id="phone" placeholder="Enter your phone number"  >
    </div>

    <!-- password -->
    
    <div class="mb-3">
    
    <label for="course" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password" >
    
  </div>
    <!-- Address -->
    <div class="mb-3">
      <label for="address" class="form-label">Address</label>
      <textarea class="form-control" name="address" id="address" rows="3" placeholder="Enter your address"  ></textarea>
    </div>
    <div class="mb-3">
    
      <label for="course" class="form-label">images</label>
      <input type="file" name="image[]" multiple class="form-control" id="password" >
      
    </div>

    <!-- Submit Button -->
    <div class="text-center">
      <button type="submit" name="sub" class="btn btn-custom">Submit Application</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


