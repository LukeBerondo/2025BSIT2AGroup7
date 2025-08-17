<nav class="navbar">
  <div class="navbar-left">
    <h1 id="currentUser"></h1>
  </div>
  <div class="navbar-right">
    <a href="home.php">Home</a>
    <a href="about.php">About</a>
    <a href="Contact.php">Government</a>
    <a href="index.php">Sign Out</a><br>
  </div>
</nav>

<script>
  let username = localStorage.getItem("loggedInUser");
  if (username) {
    document.getElementById("currentUser").textContent = "Hello " + username;
  }
</script>