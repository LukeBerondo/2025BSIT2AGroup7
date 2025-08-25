<!-- Start of admin -->

<html>
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css"/>
</head>

<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="assets/STYLE.css">

<body class="ad">
    <?php require "views/nav.php"; ?>


    <!-- Progress Bar -->
    <div class="progress">
        <div class="step">
            <div class="label-top">Application</div>
            <div class="circle">1</div>
            <div class="label-bottom">Confirmed</div>
            <div class="line"></div>
        </div>

        <div class="step">
            <div class="label-top">Verification</div>
            <div class="circle">2</div>
            <div class="label-bottom">Confirmed</div>
            <div class="line"></div>
        </div>

        <div class="step">
            <div class="label-top">Relocation</div>
            <div class="circle activeprog">3</div>
            <div class="label-bottom">Ongoing</div>
            <div class="line"></div>
        </div>

        <div class="step">
            <div class="label-top">Completed</div>
            <div class="circle activeprog">4</div>
            <div class="label-bottom">Pending</div>
        </div>
    </div>

        <div class="info-container">
            <div class="infobox">
                <i class="material-icons" style="font-size:200px;color:black;">person</i>           
            <h3>User: U823KD</h3>
                <p>Egg Yhoke<br>
                Address: Los Angeles, Canada<br>
                Phone No.: +1 5863998276</p>
            </div>

            <div class="mapbox">
                <h3>Location: University of St La Salle</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7841.404490352809!2d122.95680297192774!3d10.680204029956132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33aed10b2f7ade09%3A0x73c444aeb939e122!2sUniversity%20of%20St.%20La%20Salle!5e0!3m2!1sen!2sph!4v1756052577876!5m2!1sen!2sph"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>



<?php require "views/logfoot.php"; ?>
</body>
</html>

<!-- End of admin -->
