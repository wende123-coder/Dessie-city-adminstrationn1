<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
<a onclick="toggleSidebar()" class="okbuttton" title="Toggle Sidebar">
  <i class='fas fa-angle-double-left' style='font-size:22px;'></i>
</a>
<script>
function toggleSidebar() {
  var el = document.getElementById("sidebar");
  el.style.display = el.style.display === "none" ? "block" : "none";
}
</script>
<nav class="navbar bg-light sidebar" id="sidebar">
  <ul class="accordion-container navbar-nav sidebar-list">

    <li class="nav-item">
      <a class="nav-link content-link" href="dashboard.php"><i class='fas fa-home'></i> Dashboard</a>
    </li>

    <li class="nav-item accordion-content hide">
      <h3 class="title"><i class='fas fa-user-tie'></i> Vacancy</h3>
      <ul class="description navbar-nav">
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-details">New Vacancy</a></li>
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=vacancy-list">List of Vacancies</a></li>
      </ul>
    </li>

    <li class="nav-item accordion-content hide">
      <h3 class="title"><i class='fas fa-envelope'></i> Contact</h3>
      <ul class="description navbar-nav">
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-us-message">Contact Messages</a></li>
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=contact&subcat=contact-email">Scheduled Clients</a></li>
      </ul>
    </li>

    <li class="nav-item accordion-content hide">
      <h3 class="title"><i class='fas fa-cog'></i> Website Setting</h3>
      <ul class="description navbar-nav">
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=website-menu">Website Menu</a></li>
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=website-setting">Website Setting</a></li>
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=website-setting&subcat=theme-setting">Theme Setting</a></li>
      </ul>
    </li>

    <li class="nav-item accordion-content hide">
      <h3 class="title"><i class='fas fa-user-cog'></i> Admin</h3>
      <ul class="description navbar-nav">
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=website-admin&subcat=admin-profile">Admin Profile</a></li>
        <li class="nav-item"><a class="nav-link content-link" href="dashboard.php?cat=setting&subcat=color-setting">Color Settings</a></li>
      </ul>
    </li>

  </ul>
</nav>
