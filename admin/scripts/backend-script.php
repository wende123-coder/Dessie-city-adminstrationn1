<?php
require_once('../config/database.php');
$db = $conn;

// ============= color setting ============ //
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'color_setting') {
    extract($_POST);
    $data = [
        'navbar_background'   => $navbar_background,
        'sidebar_background'  => $sidebar_background,
        'text_color'          => $text_color,
        'save_button_color'   => $save_button_color,
        'edit_button_color'   => $edit_button_color,
        'delete_button_color' => $delete_button_color,
        'view_button_color'   => $view_button_color,
        'label_text_color'    => $label_text_color
    ];
    $tableName  = $_GET['name'];
    $id         = $_GET['id'];
    $updateData = update_data($data, $tableName, $id);
    echo $updateData
        ? "<span class='success'>Colors updated successfully</span>"
        : "<span class='fail'>Error updating colors</span>";
}

// ============= admin role toggle ============ //
if (!empty($_GET['id']) && !empty($_GET['tableName']) && $_GET['role'] == 'admin') {
    $id        = legal_input($_GET['id']);
    $tableName = legal_input($_GET['tableName']);
    $res       = $db->query("SELECT status FROM admin_profile WHERE id=$id");
    $role      = $res->fetch_assoc();
    $data      = $role['status'] == 1 ? ['status' => 0] : ['status' => 1];
    $return    = $role['status'] == 1 ? 'fas fa-user-alt-slash iconRole' : 'fas fa-user-alt iconRole';
    $updateData = update_data($data, $tableName, $id);
    echo $updateData ? $return : $db->error;
}

// ============= home content ============ //
if (empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'home_content') {
    extract($_POST);
    if (!empty($first_title)) {
        $data      = ['content_section' => $content_section, 'first_title' => $first_title, 'second_title' => $second_title, 'description' => $description];
        $tableName = $_GET['name'];
        $insertData = insert_data($data, $tableName);
        echo $insertData ? "<span class='success'>Home Content saved successfully</span>" : "<span class='fail'>Error saving</span>";
    } else {
        echo "<span class='fail'>Home Content field is empty</span>";
    }
}
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'home_content') {
    extract($_POST);
    if (!empty($first_title)) {
        $data      = ['content_section' => $content_section, 'first_title' => $first_title, 'second_title' => $second_title, 'description' => $description];
        $tableName = $_GET['name'];
        $id        = $_GET['id'];
        $updateData = update_data($data, $tableName, $id);
        echo $updateData ? "<span class='success'>Home Content updated successfully</span>" : "<span class='fail'>Error updating</span>";
    } else {
        echo "<span class='fail'>Home Content field is empty</span>";
    }
}

// ============= change password ============ //
if (!empty($_GET['name']) && $_GET['name'] == 'change_password') {
    if (!empty($_POST['password']) && !empty($_POST['new_password'])) {
        $old     = md5($_POST['password']);
        $new     = md5($_POST['new_password']);
        $safeOld = $db->real_escape_string($old);
        $result  = $conn->query("SELECT id FROM admin_profile WHERE password='$safeOld'");
        if ($result->num_rows > 0) {
            $safeNew = $db->real_escape_string($new);
            $run     = $conn->query("UPDATE admin_profile SET password='$safeNew' WHERE password='$safeOld'");
            echo $run ? "<span class='success'>Password changed successfully</span>" : "<span class='fail'>Error updating password</span>";
        } else {
            echo "<span class='fail'>Old password is incorrect</span>";
        }
    } else {
        echo "<span class='fail'>All fields are required</span>";
    }
}

// ============= admin profile ============ //
if (empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'admin_profile') {
    extract($_POST);
    if (!empty($full_name) && !empty($password)) {
        if ($password == $cpassword) {
            $data      = ['full_name' => $full_name, 'email' => $email, 'mobile' => $mobile, 'address' => $address, 'password' => md5($password)];
            $tableName = $_GET['name'];
            $insertData = insert_data($data, $tableName);
            echo $insertData ? "<span class='success'>Admin Profile saved successfully</span>" : "<span class='fail'>Error saving</span>";
        } else {
            echo "<span class='fail'>Passwords do not match</span>";
        }
    } else {
        echo "<span class='fail'>Required fields are empty</span>";
    }
}
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'admin_profile') {
    extract($_POST);
    if (!empty($full_name) && !empty($password)) {
        if ($password == $cpassword) {
            $data      = ['full_name' => $full_name, 'email' => $email, 'mobile' => $mobile, 'address' => $address, 'password' => md5($password)];
            $tableName = $_GET['name'];
            $id        = $_GET['id'];
            $updateData = update_data($data, $tableName, $id);
            echo $updateData ? "<span class='success'>Admin Profile updated successfully</span>" : "<span class='fail'>Error updating</span>";
        } else {
            echo "<span class='fail'>Passwords do not match</span>";
        }
    } else {
        echo "<span class='fail'>Required fields are empty</span>";
    }
}

// ============= categories / website menu ============ //
if (!empty($_GET['name']) && $_GET['name'] == 'categories' && empty($_GET['id'])) {
    extract($_POST);
    if (!empty($category_name)) {
        $data      = ['parent_id' => $parent_id, 'category_name' => $category_name, 'menu_link' => $menu_link, 'header_menu' => (!empty($header_menu) ? $header_menu : 0), 'footer_menu' => (!empty($footer_menu) ? $footer_menu : 0), 'description' => $description];
        $tableName = $_GET['name'];
        $insertData = insert_data($data, $tableName);
        echo $insertData ? "<span class='success'>Menu saved successfully</span>" : "<span class='fail'>Error saving menu</span>";
    } else {
        echo "<span class='fail'>Menu name is required</span>";
    }
}
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'categories') {
    extract($_POST);
    if (!empty($category_name)) {
        $data      = ['parent_id' => $parent_id, 'category_name' => $category_name, 'menu_link' => $menu_link, 'header_menu' => (!empty($header_menu) ? $header_menu : 0), 'footer_menu' => (!empty($footer_menu) ? $footer_menu : 0), 'description' => $description];
        $tableName = $_GET['name'];
        $id        = $_GET['id'];
        $updateData = update_data($data, $tableName, $id);
        echo $updateData ? "<span class='success'>Menu updated successfully</span>" : "<span class='fail'>Error updating menu</span>";
    } else {
        echo "<span class='fail'>Menu name is required</span>";
    }
}

// ============= theme setting ============ //
if (!empty($_GET['name']) && $_GET['name'] == 'theme_setting' && !empty($_GET['id'])) {
    extract($_POST);
    $data      = ['header_background' => $header_background, 'footer_background' => $footer_background, 'downloader_box_background' => $downloader_box_background, 'downloader_box_button' => $downloader_box_button, 'first_title' => $first_title, 'second_title' => $second_title, 'third_title' => $third_title, 'footer_menu_link' => $footer_menu_link, 'header_menu_link' => $header_menu_link, 'icon' => $icon, 'paragraph' => $paragraph, 'logo_name' => $logo_name];
    $tableName = $_GET['name'];
    $id        = $_GET['id'];
    $updateData = update_data($data, $tableName, $id);
    echo $updateData ? "<span class='success'>Theme updated successfully</span>" : "<span class='fail'>Error updating theme</span>";
}

// ============= website setting ============ //
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'website_setting') {
    extract($_POST);
    if (!empty($website_title) && !empty($meta_keyword) && !empty($meta_description)) {
        $tableName       = legal_input($_GET['name']);
        $id              = legal_input($_GET['id']);
        $uploadTo        = '../assets/images/';
        $websiteLogo     = $_FILES['website_logo']['name'];
        $websiteFavicon  = $_FILES['website_favicon']['name'];
        $allowedFileType = ['jpg','jpeg','png','gif'];
        $logoType        = strtolower(pathinfo($websiteLogo, PATHINFO_EXTENSION));
        $faviconType     = strtolower(pathinfo($websiteFavicon, PATHINFO_EXTENSION));
        if (!in_array($logoType, $allowedFileType) || !in_array($faviconType, $allowedFileType)) {
            echo "<span class='fail'>Only jpg, jpeg, png, gif are allowed</span>";
        } else {
            move_uploaded_file($_FILES['website_logo']['tmp_name'],    $uploadTo . basename($websiteLogo));
            move_uploaded_file($_FILES['website_favicon']['tmp_name'], $uploadTo . basename($websiteFavicon));
            $data = ['website_title' => $website_title, 'website_name' => $website_name, 'website_logo' => $websiteLogo, 'website_favicon' => $websiteFavicon, 'meta_keyword' => $meta_keyword, 'meta_description' => $meta_description, 'google_varification_code' => $google_varification_code, 'google_analytics_code' => $google_analytics_code];
            $updateData = update_data($data, $tableName, $id);
            echo $updateData ? "<span class='success'>Website setting updated successfully</span>" : "<span class='fail'>Error updating</span>";
        }
    } else {
        echo "<span class='fail'>Required fields are empty</span>";
    }
}

// ============= contact details ============ //
if (!empty($_GET['id']) && !empty($_GET['name']) && $_GET['name'] == 'contact_details') {
    $id        = legal_input($_GET['id']);
    $tableName = $_GET['name'];
    extract($_POST);
    if (!empty($email) && !empty($mobile)) {
        $data = ['email' => $email, 'mobile' => $mobile, 'address' => $address, 'google_map' => $google_map, 'facebook' => $facebook, 'google_plus' => $google_plus, 'twitter' => $twitter, 'linkedin' => $linkedin, 'youtube' => $youtube, 'instagram' => $instagram];
        $updateData = update_data($data, $tableName, $id);
        echo $updateData ? "<span class='success'>Contact details updated successfully</span>" : "<span class='fail'>Error updating</span>";
    } else {
        echo "<span class='fail'>Required fields are empty</span>";
    }
}

// ============= delete ============ //
if (!empty($_GET['deleteId']) && !empty($_GET['deleteData'])) {
    $id        = (int) $_GET['deleteId'];
    $tableName = legal_input($_GET['deleteData']);
    $result    = delete_data($tableName, $id);
    echo $result ? "<span class='success'>Record deleted</span>" : "<span class='fail'>Error deleting</span>";
}

// ========= helper functions ========= //
function update_data($data, $tableName, $id) {
    global $db;
    $parts = [];
    foreach ($data as $col => $val) {
        $parts[] = $col . " = '" . $db->real_escape_string($val) . "'";
    }
    $query  = "UPDATE " . $tableName . " SET " . implode(', ', $parts) . " WHERE id=" . (int)$id;
    $result = $db->query($query);
    return $result ? true : false;
}

function insert_data(array $data, string $tableName) {
    global $db;
    $cols = $vals = [];
    foreach ($data as $col => $val) {
        $cols[] = $col;
        $vals[] = "'" . $db->real_escape_string($val) . "'";
    }
    $query  = "INSERT INTO " . $tableName . " (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ")";
    $result = $db->query($query);
    return $result ? true : false;
}

function delete_data($tableName, $id) {
    global $db;
    $result = $db->query("DELETE FROM " . $tableName . " WHERE id=" . (int)$id);
    return $result ? true : false;
}

function legal_input($value) {
    return htmlspecialchars(stripslashes(trim($value)));
}

function check_unique_content($tableName) {
    global $db;
    $result = $db->query("SELECT COUNT(*) as cnt FROM " . $tableName);
    $row    = $result->fetch_assoc();
    return $row['cnt'];
}
