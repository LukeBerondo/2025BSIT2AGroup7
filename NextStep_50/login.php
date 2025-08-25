<html>
    
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href="assets/STYLE.css"/>
</head>
    
<body class="gen">

<?php require "views/lognav.php"; ?>

    <div class="log">
        <a href="index.php" class ="back-btn">&#8592</a>
    <img class="flogo" src="finalogo.png" alt="logo">
        
        <div class="input-field">
                <input type="text" id="loginName" placeholder="">
                 <label for="name">Name</label>
</div>
<div class="input-field">
                <input type="password" id="loginPassword" placeholder=""><br>
<label for="password">Password</label>
            </div>
            <button type="button" class="btn"  onclick="validateLogin()">Log In</button> <br>
            <div class="conditions-box">
            <p id="logcondition"></p>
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

