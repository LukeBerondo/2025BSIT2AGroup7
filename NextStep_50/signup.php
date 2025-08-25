<html>

<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href="assets/STYLE.css"/>    
</head>

<?php require "views/lognav.php"; ?>

<body class="gen">

    <div class="sign-up">
            <a href="index.php" class ="back-btn">&#8592</a>
    <img class="flogo" src="finalogo.png" alt="logo">
      
           <div class="input-field">
                <input type="text" id="signupName" placeholder="">
                   <label for="name">Name</label>
                </div>
                 <div class="input-field">
                <input type="email" id="signupEmail" placeholder="">
            <label for="email">Email</label>
                    </div>
            <div class="input-field">
                <input type="password" id="signupPassword" placeholder="">
            <label for="password">Password</label>
                  </div>
            <div class="input-field">
                <input type="password" id="signupConfirmPassword" placeholder="">
            <label for="password">Confirm Password</label>
                </div>
            <button type="button" class="btn" onclick="validateSignup()">Signup</button> 
          <div class="conditions-box">
            <p id="condition"></p>
            <p id="condition1"></p>
            <p id="condition2"></p>
</div>
    <div class="gov">
        <img src="LPP.png" alt="LPP logo">
        <img src="DHSUD.png" alt="DHSUD logo">
        <img src="VP.png" alt="VP logo">
    </div>
            
    </div>     

    <?php require "views/logfoot.php"; ?>
    
    </body>
    <script src="javascrip.js"></script> 
</html>

