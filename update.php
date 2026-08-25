<?php
include('./connection.php');
$upid = $_GET['upid'];
$usql = "SELECT * FROM `form1` WHERE `id`='$upid'";
$urun = mysqli_query($conn, $usql);
$fet = mysqli_fetch_assoc($urun);
$pix = unserialize($fet['image']);

if (isset($_POST['update'])) {
	$fname = mysqli_real_escape_string($conn, $_POST['fname']);

	$email = mysqli_real_escape_string($conn, $_POST['email']);
	$phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	if (empty($fname) || empty($email) || empty($phone) || empty($password) || empty($address)) {
		$msg = "Fill all Input Fields";
	} else {
		$files = $_FILES['image'] ?? null;
		$hasNewImages = is_array($files['name'] ?? null)
			&& count(array_filter($files['name'], fn($name) => $name !== '')) > 0;
		$new_pic = [];
		$uploadValid = true;

		if ($hasNewImages) {
			foreach ($files['name'] as $key => $pic) {
				if ($pic === '') {
					continue;
				}

				$exe = strtolower(pathinfo($pic, PATHINFO_EXTENSION));
				if (($files['error'][$key] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !in_array($exe, ['png', 'jpg', 'jpeg'], true)) {
					$uploadValid = false;
					break;
				}

				$new_pic[$key] = bin2hex(random_bytes(12)) . '.' . $exe;
			}
		}

		if (!$uploadValid) {
			$msg = "Please upload only valid PNG, JPG, or JPEG images.";
		} else {
			$uploadedFiles = [];
			if ($hasNewImages) {
				foreach ($new_pic as $key => $newName) {
					if (!move_uploaded_file($files['tmp_name'][$key], './img/' . $newName)) {
						foreach ($uploadedFiles as $uploadedFile) {
							unlink('./img/' . $uploadedFile);
						}
						$msg = "Image upload failed.";
						$uploadValid = false;
						break;
					}
					$uploadedFiles[] = $newName;
				}
			}

			if ($uploadValid) {
				$pic11 = $hasNewImages ? serialize(array_values($new_pic)) : $fet['image'];
				$sql = "UPDATE `form1` SET `fname`='$fname',`email`='$email',`phone`='$phone',`password`='$password',`address`='$address',`image`='$pic11' WHERE `id`='$upid'";
				$run = mysqli_query($conn, $sql);

				if ($run) {
					if ($hasNewImages && is_array($pix)) {
						foreach ($pix as $pix1) {
							if (is_file('./img/' . $pix1)) {
								unlink('./img/' . $pix1);
							}
						}
					}
					header('Location: ./table.php');
					exit();
				}

				foreach ($uploadedFiles as $uploadedFile) {
					unlink('./img/' . $uploadedFile);
				}
				$msg = "Data update failed.";
			}
		}
	}
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> Update Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
  <h2 class="text-center mb-4">Update Form</h2>
  <form  method="post" enctype="multipart/form-data">
    <!-- Full Name -->
    <div class="mb-3">
      <label for="fullName" class="form-label">Full Name</label>
      <input type="text" name="fname" value="<?php echo $fet['fname']?> " class="form-control" id="fullName" placeholder="Enter your full name"  >
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email"  name="email" value="<?php echo $fet['email']?>" class="form-control" id="email" placeholder="Enter your email"  >
    </div>

    <!-- Phone Number -->
    <div class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
      <input type="tel" name="phone" class="form-control" value="<?php echo $fet['phone']?>" id="phone" placeholder="Enter your phone number"  >
    </div>

    <!-- Course -->
    <div class="mb-3">
      <label for="course" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" value="<?php echo $fet['password']?>" id="password" placeholder="Enter password"  >
      
    </div>

    <!-- Address -->
    <div class="mb-3">
      <label for="address" class="form-label">Address</label>
      <textarea class="form-control" name="address" id="address" rows="3"  placeholder="Enter your address"  >
      <?php echo $fet['address']?>
      </textarea>
    </div>
     <!-- image -->
     <div class="mb-3">
    
      <label for="course" class="form-label">images</label>
      <input type="file" name="image[]" multiple class="form-control" id="password" >
      
    </div>

    <!-- Submit Button -->
    <div class="text-center">
      <button type="submit" name="update" class="btn btn-custom">Update Application</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


