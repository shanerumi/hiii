<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="Registration.css">
    <script>
        function clrfrm()
        {
            document.querySelector('Form').reset();
        }
    </script>       
    
</head>
<body>
    <h1> REGISTRATION FORM </h1>
    <form action="gatdulaInsert.php" method="post"> 
        <table> 
            <h2>
             <tr>
                   <td><label for="gatdulaFullName"> Full Name</label></td>
                   <td><input type="text" name="gatdulaFirstName" id="gatdulaFirstName" required> <br>
                   <label>First Name </label>
                   </td>

                   <td><input type="text" name="gatdulaLastName" id="gatdulaLastName" required><br>
                   <label>Last Name </label>
                   </td>
             </tr>

             <tr>
                   <td><label for="gatdulaEmail"> Email </label></td>
                   <td><input type="mail" name="gatdulaMail" id="gatdulaMail" required></td>
            </tr>

             <tr>
                   <td><label for="gatdulaUSername">Username</label></td>
                   <td><input type="text" name="gatdulaUsername" id="gatdulaUsername" required></td>
            </tr>

            <tr>
                   <td><label for="gatdulaPassword">Password</label></td>
                   <td><input type="password" name="gatdulaPassword" id="gatdulaPassword" required></td>
            </tr>
            
            <tr>
                   <td><label for="gatdulaConfirmedPassword">Confirmed Password</label></td>
                   <td><input type="password" name="gatdulaConfirmedPassword" id="gatdulaConfirmedPassword" required></td>
            </tr>

             <tr>
                   <td><label for="gatdulaPhoneNumber">Phone Number</label></td>
                   <td><input type="number" name="gatdulaNumber" id="gatdulaNumber" required></td>
            </tr>

             <tr>
                   <td><label for="gatdulaAddress">Address</label></td>
                   <td><input type="text" name="gatdulaStreetAddress" id="gatdulaStreetAddress" required><br>
                   <label>Street Address</label>
                   </td>
                   <td><input type="text" name="gatdulaBarangay" id="gatdulaBarangay" required><br>
                   <label>Barangay</label>
                   </td>
            </tr>
             <tr>
                   <td></td>
                   <td><input type="text" name="gatdulaCity" id="gatdulaCity" required><br>
                   <label>City</label>
                   </td>
                   <td><input type="text" name="gatdulaStateProvince" id="gatdulaStateProvince" required><br>
                   <label>State/Province</label>
                   </td>
            </tr>
             <tr>
                   <td></td>
                   <td><input type="text" name="gatdulaZipCode" id="gatdulaZipCode" required><br>
                   <label>Zip Code</label>
                   </td>
                   <td><input type="text" name="gatdulaCountry" id="gatdulaCountry" required><br>
                   <label>Country</label>
                   </td>
            </tr>
            </tr>

            <tr>
                <td>
                    <button type="submit" name="gatdulaSubmit" class="gatdulaSubmit" id="btn1">Register</button>
                    <button type="button" id="gatdulaBtn2" onclick="clrfrm()">Clear</button>
                </td>
            </tr> 
    </h2>
    </table>
    </form>
</body>
</html>