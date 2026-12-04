<?php
$call_login = $set_email = $emailErr = $passErr = '';

extract($_POST);

if (isset($login)) {
    $validEmail = "/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";

    if (empty($email)) {
        $emailErr = "Email is required";
    } elseif (!preg_match($validEmail, $email)) {
        $emailErr = "Invalid email address";
    } else {
        $emailErr = true;
    }

    if (empty($password)) {
        $passErr = "Password is required";
    } else {
        $passErr = true;
    }

    if ($emailErr === true && $passErr === true) {
        $email    = legal_input($email);
        $password = legal_input(md5($password));
        $call_login = login($conn, $email, $password);
    } else {
        $set_email = $email;
    }
}

function legal_input($value) {
    return htmlspecialchars(stripslashes(trim($value)));
}

function login($db, $email, $password) {
    $safeEmail = $db->real_escape_string($email);
    $safePwd   = $db->real_escape_string($password);

    $checkActive = $db->query("SELECT email FROM admin_profile WHERE email='$safeEmail' AND status=1");
    if (!$checkActive) return "Database error.";

    if ($checkActive->num_rows === 0) return "Email does not exist or account is inactive.";

    $checkPwd = $db->query("SELECT email FROM admin_profile WHERE email='$safeEmail' AND password='$safePwd'");
    if ($checkPwd->num_rows > 0) {
        $_SESSION['email'] = $email;
        header("location:dashboard.php");
        exit;
    }
    return "Incorrect password.";
}
