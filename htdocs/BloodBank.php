 <?php
 if (isset($_POST['search'])) {
 $bloodgroup = $_POST['bloodgroup'];
$servername = "localhost";
 $username = "root";
 $password_db = "";
 $database = "phpdb";
 $conn = mysqli_connect($servername, $username, $password_db,
 $database);
 if (!$conn) {
 die("Connection failed: " . mysqli_connect_error());
 }
 $bloodgroup = mysqli_real_escape_string($conn, $bloodgroup);
 $sql = "SELECT * FROM blood_bank WHERE _bloodgroup =
 '$bloodgroup'";
 $result = mysqli_query($conn, $sql);
 echo '<!DOCTYPE html>
 <html>
 <head>
 <title>Blood Donor Search Results</title>
 </head>
 <body>';
 echo "<h2>Search Results for Blood Group: $bloodgroup</h2>";
if (mysqli_num_rows($result) > 0) {
 echo "<table border='1'>
 <tr>
 <th>Mobile No</th>
 <th>Name</th>
 <th>Blood Group</th>
 </tr>";
 while ($row = mysqli_fetch_assoc($result)) {
 echo "<tr>
 <td>" . $row['_mobno'] . "</td>
 <td>" . $row['_name'] . "</td>
 <td>" . $row['_bloodgroup'] . "</td>
 </tr>";
 }
 echo "</table>";
 } else {
 echo "<p>No donors found with blood group:
 $bloodgroup.</p>";
 }
 mysqli_close($conn);
 }
 ?>