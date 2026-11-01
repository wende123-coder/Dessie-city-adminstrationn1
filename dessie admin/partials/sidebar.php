       <!-- A vertical navbar -->
       <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    
  <a onclick="myFunction()" class="okbuttton"><i class='fas fa-angle-double-left' style='font-size:24px;'></i></a>
<script>
function myFunction() {
  var x = document.getElementById("myDIV");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}
</script>
<nav class="navbar bg-light sidebar" id="myDIV">
<ul class="accordion-container navbar-nav sidebar-list" >
<li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php"><i class='fas fa-home'></i> Dashboard</a>
 </li>


<!-- <li class="nav-item accordion-content hide">

<h3 class="title"><i class='fas fa-cog'></i> Website Setting</h3>
<ul class="description navbar-nav">

     <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=website-menu">Website Menu</a>
    </li>
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=website-setting">Website-Setting</a>
    </li>
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=theme-setting">Theme Setting</a>
    </li>

</ul>
</li> -->
<li class="nav-item accordion-content hide">

<h3 class="title"><i class='fas fa-user-tie'></i> vaccancy</h3>
<ul class="description navbar-nav">

<li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-details">New vaccancy</a>
    </li>
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=website-setting">List Of Vaccancy</a>
    <!-- </li>
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=theme-setting">Theme Setting</a>
    </li> -->

</ul>
      </li>

<li class="nav-item accordion-content hide">
<h3 class="title"><i class='fas fa-envelope'></i> Contact</h3>
<ul class="description navbar-nav">
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-us-message">Contact Message</a>
    </li>
      <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-email">Scheduled clients</a>
    </li>
</ul>
</li>
<!--
<li class="nav-item accordion-content hide">
<h3 class="title"><i class='fas fa-file-alt'></i> Website Content</h3>
<ul class="description navbar-nav">
  <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-content&subcat=home-content">Home Content</a>
    </li> 
</ul>
</li>
      -->
<li class="nav-item accordion-content hide">
<h3 class="title"><i class='fas fa-user-cog'></i> Website Admin</h3>
<ul class="description navbar-nav">
  <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php?cat=website-admin&subcat=admin-profile">Admin Profile</a>
    </li>
</ul>
</li>



</ul>
</nav>


