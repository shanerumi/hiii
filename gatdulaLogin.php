<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gatdula Log In</title>
    <link rel="stylesheet" href="Login.css">
    <script>
        function clearForm() {
            document.getElementById("loginForm").reset();
        }
    </script>
</head>
<body>
    <h1>LOGIN FORM</h1>
    <form id="loginForm" action="login.php" method="post">
        <table>
            <tr>
                <td><label for="gatdulaUserName">Username</label></td>
                <td><input type="text" name="gatdulaUserName" id="gatdulaUserName" required></td>
            </tr>
            <tr>
                <td><label for="gatdulaPassword">Password</label></td>
                <td><input type="password" name="gatdulaPassword" id="gatdulaPassword" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <button type="submit" name="gatdulaLogin" id="gatdulabtn1">Login</button>
                    <button type="button" name="gatdulaClear" id="gatdulabtn2" onclick="clearForm()">Clear</button>
                    <button type="button" onclick="window.location.href='gatdulaRegistration.php'">Register</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>