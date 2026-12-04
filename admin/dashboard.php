<?php
session_start();
$email_address = !empty($_SESSION['email']) ? $_SESSION['email'] : '';
include('config/database.php');
if (empty($email_address)) {
    header("location:index.php");
    exit;
}

$cat    = !empty($_GET['cat'])    ? $_GET['cat']    : '';
$subcat = !empty($_GET['subcat']) ? $_GET['subcat'] : '';

if ($cat == 'website-setting' && $subcat == 'add-website-menu') {
    include('scripts/multilevel-script.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Dessie City Admin — Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
</head>
<body>
<?php include('partials/header.php'); ?>
<div id="confirmBox">
  <p>Are You Sure You Want to Delete?</p>
  <button value="1">Yes</button>
  <button value="0">No</button>
</div>
<div id="alertBox"></div>
<div class="container-fluid">
  <div class="row">
    <div class="col-sm-2">
      <?php include('partials/sidebar.php'); ?>
    </div>
    <div class="col-sm-10">
      <div id="dynamic-page">
        <?php
        if (!empty($cat) && !empty($subcat)) {
            $cat    = preg_replace('/[^a-zA-Z0-9\-_]/', '', $cat);
            $subcat = preg_replace('/[^a-zA-Z0-9\-_]/', '', $subcat);

            $allowedCats = ['contact', 'website-setting', 'website-admin', 'setting'];

            if (!in_array($cat, $allowedCats)) {
                echo "<div class='alert alert-danger'>Access denied.</div>";
            } else {
                $sub = explode('-', $subcat);
                if ($sub[0] == 'add') {
                    $val = [];
                    foreach ($sub as $key => $value) {
                        if ($value == $sub[0]) continue;
                        $val[] = $value;
                    }
                    $filePath = 'modules/' . $cat . '/' . implode('-', $val) . '.php';
                } else {
                    $filePath = 'modules/' . $cat . '/' . $subcat . '.php';
                }

                $resolved    = realpath($filePath);
                $projectRoot = realpath(__DIR__);

                if ($resolved && strpos($resolved, $projectRoot) === 0 && file_exists($resolved)) {
                    include($resolved);
                } else {
                    echo "<div class='alert alert-warning'>Page not found: " . htmlspecialchars($subcat) . "</div>";
                }
            }
        } else {
            echo "<h1 class='text-success text-center mt-4'>Welcome To Dessie City Mayor&rsquo;s Admin Panel</h1>";
        }
        ?>
      </div>
    </div>
  </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="scripts/ajax-script.js"></script>
<script>
var acontent = document.querySelectorAll('.accordion-content');
var atitle = document.querySelectorAll('.accordion-content .title');
for (i = 0; i < atitle.length; i++) {
    atitle[i].onclick = function() {
        var contentClass = this.parentNode.className;
        for (i = 0; i < acontent.length; i++) {
            acontent[i].className = 'accordion-content hide';
        }
        if (contentClass == 'accordion-content hide') {
            this.parentNode.className = 'accordion-content show';
        }
    }
}

// File upload preview
$(document).on("change", ".custom-file-input", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});
</script>
<script src='https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js' referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: 'textarea',
    height: 300,
    plugins: [
      'advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker',
      'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
      'table emoticons template paste help'
    ],
    toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons | help',
    menu: {
      favs: { title: 'My Favorites', items: 'code visualaid | searchreplace | spellchecker | emoticons' }
    },
    menubar: 'favs file edit view insert format tools table help'
  });

  $(document).ready(function() {
    $('body').find('.tox-notifications-container').hide();
  });
</script>
</body>
</html>
