<html>
    
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href="adminlogin.css"/>
    <link rel="stylesheet" href="assets/STYLE.css">
</head>

<?php require "views/lognav.php"; ?>

<body class="gen">

        <div class="log">
                <a href="index.php" class ="back-btn">&#8592</a>
            <img class="flogo" src="finalogo.png" alt="logo">
                
                <div class="input-field">
                        <input type="text" id="adminName" placeholder="">
                        <label for="name">Admin Name</label>
        </div>

        <div class="input-field">
                        <input type="password" id="adminPassword" placeholder=""><br>
        <label for="password">Password</label>
                    </div>
                    <button type="button" class="btn"  onclick="validateAdminLogin()">Log In</button> <br>
                    <div class="conditions-box">
                    <p id="admincondition"></p>
        </div>

        <div class="gov">
            <img src="LPP.png" alt="LPP logo">
            <img src="DHSUD.png" alt="DHSUD logo">
            <img src="VP.png" alt="VP logo">
        </div>
    </div>

    </body>

    <?php require "views/logfoot.php"; ?>

    <script src="javascrip.js"></script> 

</html>