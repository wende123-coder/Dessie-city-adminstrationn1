<?php
$colorResult = $conn->query("SELECT * FROM color_setting ORDER BY id DESC LIMIT 1");
$colorData   = $colorResult ? $colorResult->fetch_assoc() : [];

$navbarBg    = !empty($colorData['navbar_background'])   ? $colorData['navbar_background']   : '#0763c5';
$sidebarBg   = !empty($colorData['sidebar_background'])  ? $colorData['sidebar_background']  : '#0f40b3';
$textColor   = !empty($colorData['text_color'])          ? $colorData['text_color']           : '#dad7d7';
$saveBtnClr  = !empty($colorData['save_button_color'])   ? $colorData['save_button_color']   : '#049a2a';
$editBtnClr  = !empty($colorData['edit_button_color'])   ? $colorData['edit_button_color']   : '#11ac2b';
$delBtnClr   = !empty($colorData['delete_button_color']) ? $colorData['delete_button_color'] : '#c60c0c';
$labelClr    = !empty($colorData['label_text_color'])    ? $colorData['label_text_color']    : '#434242';

$adminEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';
$fullName   = '';
if (!empty($adminEmail)) {
    $safe    = $conn->real_escape_string($adminEmail);
    $res     = $conn->query("SELECT full_name FROM admin_profile WHERE email='$safe' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $fullName = htmlspecialchars($res->fetch_assoc()['full_name']);
    }
}
?>
<style>
  .sidebar { background-color: <?php echo $sidebarBg; ?> !important; }
  a.nav-link, h3.title { color: <?php echo $textColor; ?> !important; }
  .btn-secondary { background-color: <?php echo $saveBtnClr; ?> !important; border: 0; }
  a.text-success { color: <?php echo $editBtnClr; ?> !important; }
  a.delete { color: <?php echo $delBtnClr; ?> !important; }
  label { color: <?php echo $labelClr; ?> !important; }
</style>
<div class="container-fluid menu sticky-top" style="background-color:<?php echo $navbarBg; ?>">
  <div class="row align-items-center py-1">
    <div class="col-sm-2">
      <ul class="nav">
        <li class="nav-item">
          <a class="navbar-brand" href="dashboard.php">
            <i class='fas fa-user-secret' style='font-size:34px; margin-left:8px; color:<?php echo $textColor; ?>'></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" style="color:<?php echo $textColor; ?>"><?php echo $fullName; ?></a>
        </li>
      </ul>
    </div>
    <div class="col-sm-6">
      <h4 style="color:<?php echo $textColor; ?>; margin:0; padding:8px 0;">Dessie City Mayor Admin Panel</h4>
    </div>
    <div class="col-sm-4">
      <ul class="nav justify-content-end">
        <li class="nav-item">
          <a href="dashboard.php?cat=website-admin&subcat=admin-profile" class="nav-link content-link" title="Profile" style="color:<?php echo $textColor; ?>">
            <i class='fas fa-user-cog'></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php" title="Logout" style="color:<?php echo $textColor; ?>">
            <i class='fas fa-sign-out-alt'></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
