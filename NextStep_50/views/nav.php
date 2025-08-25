<nav class="navbar">

  <div class="navbar-left">
 
    <div class="profile-link">    
   <div id="currentUser" onclick="toggleProfile()" ></div>
      </div>
</div>
          <div class="navbar-profile">
            <button class="close-profile-btn" onclick="closeProfile()">X</button>
          <div class ="profile-align">
          <img src="assets/profilelogo.jpg" alt="Profile">
          <div class="profile-text">
            <span id = "profileUser" class="username"></span>
            <span id = "profileEmail" class="email"></span>
            <span class="userid">User ID: 12353S</span>
          </div>
        </div>
          <a href="index.php">Sign Out</a>
        </div>
    </div>
  </div>

  <div class="navbar-right">
    <a href="home.php" >Home</a>
    <a href="Location.php">Location</a>
    <a href="help.php">Help</a>
    <a id = "adminonlytab1" href="adminrecord.php">Records</a>
  </div>


    <div class="hamburger-icon" onclick = "toggleMenu()">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
  </div>

</nav>

<script>
  let username = localStorage.getItem("loggedInUser");
  let email = localStorage.getItem("loggedInUserEmail");
  let profilePic = localStorage.getItem("loggedInUserPhoto") || "assets/profilelogo.jpg";
  if (username && email) {
    document.getElementById("currentUser").innerHTML = `
     <img src="${profilePic}" alt="Profile Picture">
          
<span>${username}</span>
    `;



    document.getElementById("profileUser").textContent = username;
    document.getElementById("profileEmail").textContent = email;
  }

    function toggleMenu() {
    document.querySelector('.navbar-right').classList.toggle('active');
  }

      function toggleProfile() {
    document.querySelector('.navbar-profile').classList.toggle('active');
  }

  function closeProfile() {
  document.querySelector('.navbar-profile').classList.remove('active');
}

function toggleProfile() {
  const user = document.getElementById("currentUser");
  const profile = document.querySelector('.navbar-profile');

  // toggle profile panel
  profile.classList.toggle('active');

  // highlight current user if panel is open
  if (profile.classList.contains('active')) {
    user.classList.add("highlighted");
  } else {
    user.classList.remove("highlighted");
  }
}

function closeProfile() {
  document.querySelector('.navbar-profile').classList.remove('active');
  document.getElementById("currentUser").classList.remove("highlighted");
}

document.addEventListener("DOMContentLoaded", function() {
  const links = document.querySelectorAll(".navbar-right a");
  const currentPage = window.location.pathname.split("/").pop(); 

  links.forEach(link => {
    if (link.getAttribute("href") === currentPage) {
      link.classList.add("active");
    }
  });
});

</script>