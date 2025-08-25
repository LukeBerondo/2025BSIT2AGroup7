<html>
    <head>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel = "stylesheet" href="assets/STYLE.css"/>
    </head>
    <body>
        <?php require "views/nav.php"; ?>
        
    <div class="hero-section">
        <div class="hero-background"></div>
        <div class="hero-overlay"></div>
       
        <div class="hero-logo">
        <img src="pic1.png" alt="Sample Image">
         <a href="#location" class="hero-btn" >Your Location</a>
</div>
    </div>
  
<div class="container1" id="next-step">
  <div class="nextstep-wrapper">
    <div class="left-side">
  
      What are the SDG?
      <hr>
    </div>
    <div class="right-side container-SDG">
    
      <div class="flip-card">
        <div class="flip-card-inner">
          <div class="flip-card-front">
            <img src="assets/SDG9.png" alt="SDG 9"/>
          </div>
          <div class="flip-card-back">
            <h1>Goal 9: Industry, Innovation, and Infrastructure.</h1>
            <p>Digital innovation will be present as it will be used to inform people to relocate efficiently and without confusion.</p>
          </div>
        </div>
      </div>

      <div class="flip-card">
        <div class="flip-card-inner">
          <div class="flip-card-front">
            <img src="assets/SDG11.png" alt="SDG 11"/>
          </div>
          <div class="flip-card-back">
            <h1>Goal 11: Sustainable Cities and Communities.</h1>
            <p>Helps relocate the squatters from illegal and private property into much safer, legal, and better-planned areas.</p>
          </div>
        </div>
      </div>

      <div class="flip-card">
        <div class="flip-card-inner">
          <div class="flip-card-front">
            <img src="assets/SDG16.png" alt="SDG 16"/>
          </div>
          <div class="flip-card-back">
            <h1>Goal 16: Peace, Justice, and Strong Institutions.</h1>
            <p>Promotes a peaceful relocation of land disputes by informing squatters more efficiently and avoiding forced evictions.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="nextstep-wrapper">
    <div class="left-side">
     
      What is Next Step?
      <hr>
    </div>
    <div class="right-side">
      <p>Our goal is to make every step after relocation easier, more transparent, and more human-centered. Through record-keeping, progress tracking, and support features, NextStep empowers both communities and decision-makers to create sustainable.</p>
    </div>
  </div>
</div>


    <div class="container" id="location">
        <div class="card">
            <h2>Relocation Center</h2>
            <a href="location.php">
            <img src="assets/MAPS.png" alt="Our Location" class="map-image">
        </a>
            <p>Click the Map to see where you are</p>
        </div>


        <div class="card">
            <h2>We’re Located at</h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4662.894452537445!2d122.96861965887047!3d10.656235055583029!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33aed1c01cd1290b%3A0x7714a5824cd897ee!2sBacolod%20City%20Government%20Center!5e0!3m2!1sen!2sph!4v1754926796434!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p>Click the Map to see where it is located</p>
        </div>
    </div>

    <div class = "container2">
<div class="statements">

    <div class="statement">
      <img src="mission.png" alt="Target Icon" class="statement-icon" />
      <h3>Mission Statement</h3>
      <hr>
      <p>
        To provide a reliable and accessible platform that tracks the progress of
        relocated informal settlers, ensuring transparency, accountability, and
        continued support for their long-term welfare and integration into safe,
        sustainable communities.
      </p>
      </div>

    <div class="statement">
      <img src="vision.png" alt="Eye Icon" class="statement-icon" />
      <h3>Vision Statement</h3>
       <hr>
      <p>
        A future where every relocated family is not just moved, but meaningfully
        supported, with dignified housing, documented progress, and empowered
        communities built on data, trust, and care.
      </p>
  </div>
  

</div>
</div>

    <?php require 'views/footer.php';?>
    </body>

    <script src="javascrip.js"></script> 
</html>
