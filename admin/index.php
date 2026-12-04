<?php
session_start();
$email_address = !empty($_SESSION['email']) ? $_SESSION['email'] : '';
if (!empty($email_address)) {
    header("location:dashboard.php");
    exit;
}

include('config/database.php');
include('scripts/admin-login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Dessie City Admin — Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <style>
    .login-wrapper { background:#f7f7f7; padding:20px; margin:100px 0; }
    .login-wrapper form { border:1px solid #e8e8e8; padding:20px; background:#f3f3f3; }
    .err-msg { color:red; font-size:13px; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-sm-4">
      <div class="login-wrapper">
        <h4 class="text-center">Dessie City Admin Panel</h4>
        <p class="text-danger text-center"><?php echo htmlspecialchars((string)$call_login); ?></p>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
          <div class="form-group">
            <label>Email</label>
            <input type="text" class="form-control" placeholder="Enter Email"
                   name="email" value="<?php echo htmlspecialchars((string)$set_email); ?>">
            <p class="err-msg"><?php if ($emailErr !== true) echo htmlspecialchars((string)$emailErr); ?></p>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" class="form-control" placeholder="Enter Password" name="password">
            <p class="err-msg"><?php if ($passErr !== true) echo htmlspecialchars((string)$passErr); ?></p>
          </div>
          <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
