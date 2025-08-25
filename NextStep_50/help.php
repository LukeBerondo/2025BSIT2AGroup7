<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="assets/STYLE.css">
</head>
<body>
    <?php require "views/nav.php"; ?>

 
 
<div class="containergovernment1">

    <div class="government">
     GOVERNMENT OFFICIALS
    <hr class="white-line"></hr>
    </div>
 
     
      
     
    </div>
  

   <div class="agency-container">
  <a href="https://ovp.gov.ph" class="agency-card" target="_blank">
    <img src="VP.png" alt="VP" class="agency-icon">
    <div class="agency-info">
      <h3>Office of the Vice President of the Philippines</h3>
      <p>11F, Robinsons Cybergate Plaza, EDSA cor. Pioneer St., Mandaluyong, 1550, Metro Manila.</p>
      <p><b>Tel: 8532–5942 / 8370–1719</b></p>
    </div>
  </a>

  <a href="https://dhsud.gov.ph" class="agency-card" target="_blank">
    <img src="DHSUD.png" alt="DHSUD" class="agency-icon">
    <div class="agency-info">
      <h3>Department of Human Settlements and Urban Development</h3>
      <p>Kalayaan Ave., Diliman, Quezon City, 1101</p>
      <p><b>Tel: 8424-4070 / 0961-137-0196</b></p>
    </div>
  </a>

 <a href="https://lpp.gov.ph" class="agency-card" target="_blank">
    <img src="LPP.png" alt="LPP" class="agency-icon">
    <div class="agency-info">
      <h3>League of Provinces of the Philippines (LPP)</h3>
      <p>1510 West Tower, Tektite Towers, Ortigas Center, Pasig City, 1605</p>
      <p><b>Tel: (632) 8687-5399 / 8631-0170</b></p>
    </div>
  </a>

</div>



 <div class = "containergovernment2">
      <div class="government-wrapper">
    <div class="governmentleft-side">
   
      What are the benefits after you got relocated?
    </div>
    <div class="governmentright-side">
         <hr class="green-line"></hr>
      <p>Access to safe and permanent housing, clean water, and electricity. Families also receive livelihood support, healthcare access, and community development programs to help them rebuild their lives.</p>
    </div>
  </div>
</div>
   </div>
</div>  

<section class="help-support-section">
  <div class="container">
    <h2 class="section-title">Frequently asked questions</h2>

    <div class="faq-cards">
      <div class="faq-card">
        <h4 class="faq-question" onclick="toggleAnswer(this)">
          How do I ask for relocation assistance?
        </h4>
        <p class="faq-answer">
          You can ask by visiting the nearest government housing office or contact and email us.
        </p>
      </div>

      <div class="faq-card">
        <h4 class="faq-question" onclick="toggleAnswer(this)">
          What documents are required?
        </h4>
        <p class="faq-answer">
          Common documents include proof of residence, identification, family records, and contact info (if there is). Check the detailed list on the application form.
        </p>
      </div>

      <div class="faq-card">
        <h4 class="faq-question" onclick="toggleAnswer(this)">
          Who can I contact if I have questions?
        </h4>
        <p class="faq-answer">
          You can reach out to the designated governments or contact us at <strong>(0929) 824 2625</strong> or email us at gailflores420@gmail.com</a>.
        </p>
      </div>
    </div>
  </div>
</section>


    
<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const answer = button.nextElementSibling;
      const isOpen = answer.style.display === 'block';

      // Close all
      document.querySelectorAll('.faq-answer').forEach(ans => ans.style.display = 'none');

      // Toggle selected
      answer.style.display = isOpen ? 'none' : 'block';
    });
  });

  let admintab = document.getElementById("adminonlytab1");
  let admincheck = localStorage.getItem("loggedInUser"); 

  if (admincheck !== "admin") {
      admintab.style.display = "none";
  }

</script>

    <?php require 'views/footer.php'; ?>
</body>
</html>