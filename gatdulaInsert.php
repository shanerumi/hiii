<?php
// Connect to the database
$shane = mysqli_connect("localhost", "root", "", "gatdula_act2acalcu");

// Check connection
if (!$shane) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Collect data from the form
$gatdulaFirstName = $_POST['gatdulaFirstName'];
$gatdulaLastName = $_POST['gatdulaLastName'];
$gatdulaMail = $_POST['gatdulaMail'];
$gatdulaUsername = $_POST['gatdulaUsername'];
$gatdulaPassword = $_POST['gatdulaPassword'];
$gatdulaConfirmedPassword = $_POST['gatdulaConfirmedPassword'];
$gatdulaNumber = $_POST['gatdulaNumber'];
$gatdulaStreetAddress = $_POST['gatdulaStreetAddress'];
$gatdulaBarangay = $_POST['gatdulaBarangay'];
$gatdulaCity = $_POST['gatdulaCity'];
$gatdulaStateProvince = $_POST['gatdulaStateProvince'];
$gatdulaZipCode = $_POST['gatdulaZipCode'];
$gatdulaCountry = $_POST['gatdulaCountry'];

if ($gatdulaPassword != $gatdulaConfirmedPassword) {
    die("ERROR: Passwords do not match.");
}

$gatdula = "INSERT INTO gatdula_Registration 
            (gatdulaFirstName, gatdulaLastName, gatdulaMail, gatdulaUsername, gatdulaPassword, gatdulaConfirmedPassword, 
            gatdulaNumber, gatdulaStreetAddress, gatdulaBarangay, gatdulaCity, gatdulaStateProvince, 
            gatdulaZipCode, gatdulaCountry) 
            VALUES ('$gatdulaFirstName', '$gatdulaLastName', '$gatdulaMail', '$gatdulaUsername', '$gatdulaPassword', 
            '$gatdulaConfirmedPassword', '$gatdulaNumber', '$gatdulaStreetAddress', '$gatdulaBarangay', 
            '$gatdulaCity', '$gatdulaStateProvince', '$gatdulaZipCode', '$gatdulaCountry')";

if (mysqli_query($shane, $gatdula)) {
    echo "<h1>Registration Successful!</h1>";
    echo "$gatdulaFirstName<br>$gatdulaLastName<br>$gatdulaMail<br>$gatdulaUsername<br>$gatdulaPassword<br>$gatdulaConfirmedPassword<br>$gatdulaNumber<br>$gatdulaStreetAddress<br>$gatdulaBarangay<br>$gatdulaCity<br>$gatdulaStateProvince<br>$gatdulaZipCode<br>$gatdulaCountry";
} else {
    echo "ERROR: Could not execute query. " . mysqli_error($shane);
}

mysqli_close($shane);
?>
