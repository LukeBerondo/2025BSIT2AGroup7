<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Record</title>
    <link rel="stylesheet" href="assets/STYLE.css">
</head>
<body>
    <?php require "views/nav.php"; ?>


    <div class="adminrecords-container">

      <div class="records-text">
        RECORDS
      </div>

      <div class ="records-toolbar">
        <div class ="records-toolbar-left">
          <p>123 users</p>
          <p>Sorted by Date</p>
          <p>Last Updated 19 hours ago</p>
        </div>
        <div class ="records-toolbar-right">
          <input type="text" id="records-searchbar" placeholder = "Search...">
          <img src="sort.png">
        </div>
      </div>

      <div class="records-table-container">
        <table class="records-table">
          <thead>
            <tr>
              <th>Info</th>
              <th>Name</th>
              <th>User ID</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><a href="profad.php"><img id="profile1" src="info.png"></a></td>
              <td>Egg Yhoke</td>
              <td>U823KD</td>
              <td>02/15/25</td>
              <td>Pending</td>
            </tr>
            <tr>
              <td><img id="profile2" src="info.png"></td>
              <td>Marcus Lee</td>
              <td>X192BT</td>
              <td>03/02/25</td>
              <td>Pending</td>
            </tr>
            <tr>
              <td><img id="profile3" src="info.png"></td>
              <td>Sofia Cruz</td>
              <td>L453QZ</td>
              <td>01/28/25</td>
              <td>Ongoing</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>Daniel Park</td>
              <td>R776GH</td>
              <td>04/10/25</td>
              <td>Pending</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>Jasmine Torres</td>
              <td>Q315MV</td>
              <td>02/22/25</td>
              <td>Ongoing</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>Carlos Mendoza</td>
              <td>K904PL</td>
              <td>05/01/25</td>
              <td>Relocated</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>Emily Santos</td>
              <td>Z287NC</td>
              <td>03/19/25</td>
              <td>Pending</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>David Kim</td>
              <td>H671AX</td>
              <td>01/12/25</td>
              <td>Ongoing</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>Linda Chen</td>
              <td>M992TY</td>
              <td>06/03/25</td>
              <td>Relocated</td>
            </tr>
            <tr>
              <td><img src="info.png"></td>
              <td>George Smith</td>
              <td>T452QW</td>
              <td>07/14/25</td>
              <td>Pending</td>
            </tr>
          </tbody>
        </table>
      </div>


<div class="table-buttons-wrap">
  <button class="table-buttons">«</button>
  <button class="table-buttons">1</button>
  <button class="table-buttons">2</button>
  <button class="table-buttons">3</button>
  <button class="table-buttons">»</button>
</div>
</div>
    <?php require 'views/footer.php'; ?>
</body>
</html>