<?php
  // $conn is available from config/database.php already included in dashboard.php
  $colorQuery = "SELECT * FROM color_setting ORDER BY id DESC LIMIT 1";
  $colorResult = $conn->query($colorQuery);
  $colorData   = $colorResult ? $colorResult->fetch_assoc() : [];

  $navbarBackground  = !empty($colorData['navbar_background'])  ? $colorData['navbar_background']  : '#0763c5';
  $sidebarBackground = !empty($colorData['sidebar_background']) ? $colorData['sidebar_background'] : '#0f40b3';
  $textColor         = !empty($colorData['text_color'])         ? $colorData['text_color']         : '#dad7d7';
  $saveButtonColor   = !empty($colorData['save_button_color'])  ? $colorData['save_button_color']  : '#049a2a';
  $editButtonColor   = !empty($colorData['edit_button_color'])  ? $colorData['edit_button_color']  : '#11ac2b';
  $deleteButtonColor = !empty($colorData['delete_button_color'])? $colorData['delete_button_color']: '#c60c0c';
  $viewButtonColor   = !empty($colorData['view_button_color'])  ? $colorData['view_button_color']  : '#6c6a6a';
  $labelTextColor    = !empty($colorData['label_text_color'])   ? $colorData['label_text_color']   : '#434242';

  // Fetch logged-in admin name
  $adminEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';
  $fullName   = '';
  if (!empty($adminEmail)) {
    $safeEmail = $conn->real_escape_string($adminEmail);
    $adminRes  = $conn->query("SELECT full_name FROM admin_profile WHERE email='$safeEmail' LIMIT 1");
    if ($adminRes && $adminRes->num_rows > 0) {
      $adminRow = $adminRes->fetch_assoc();
      $fullName = htmlspecialchars($adminRow['full_name']);
    }
  }
?>
<style type="text/css">
  .sidebar {
    background-color: <?php echo htmlspecialchars($sidebarBackground); ?> !important;
  }
  a.nav-link, h3.title, h4.text-light {
    color: <?php echo htmlspecialchars($textColor); ?> !important;
  }
  .btn-secondary {
    background-color: <?php echo htmlspecialchars($saveButtonColor); ?> !important;
    border: 0px;
  }
  a.text-success {
    color: <?php echo htmlspecialchars($editButtonColor); ?> !important;
  }
  a.delete {
    color: <?php echo htmlspecialchars($deleteButtonColor); ?> !important;
  }
  label {
    color: <?php echo htmlspecialchars($labelTextColor); ?> !important;
  }
</style>

<div class="container-fluid menu sticky-top" style="background-color: <?php echo htmlspecialchars($navbarBackground); ?>">
  <div class="row align-items-center py-1">
    <div class="col-sm-2">
      <ul class="nav">
        <li class="nav-item">
          <a class="navbar-brand" href="dashboard.php">
            <i class='fas fa-user-secret' style='font-size:36px; margin-left:10px; color:<?php echo htmlspecialchars($textColor); ?>'></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" style="color:<?php echo htmlspecialchars($textColor); ?>"><?php echo $fullName; ?></a>
        </li>
      </ul>
    </div>
    <div class="col-sm-6">
      <ul class="nav">
        <li class="nav-item">
          <h4 style="color:<?php echo htmlspecialchars($textColor); ?>; margin:0; padding: 8px 0;">Dessie City Mayor Admin Panel</h4>
        </li>
      </ul>
    </div>
    <div class="col-sm-4">
      <ul class="nav justify-content-end">
        <li class="nav-item">
          <a href="dashboard.php?cat=website-admin&subcat=admin-profile" class="nav-link content-link" title="Profile" style="color:<?php echo htmlspecialchars($textColor); ?>">
            <i class='fas fa-user-cog'></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php" title="Logout" style="color:<?php echo htmlspecialchars($textColor); ?>">
            <i class='fas fa-sign-out-alt'></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
