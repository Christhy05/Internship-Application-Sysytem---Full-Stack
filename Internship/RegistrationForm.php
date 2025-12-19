<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="Registration.css">
    
</head>
<body>
    <form method="post" action='insertdata.php'>
        <h3>Registration Form</h3>
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required placeholder=' Enter your name'><br><br>

        <label for="Email">Email:</label><br>
        <input type="email" id="Email" name="Email" required placeholder=' Enter your E-mail'><br><br>

        <label for="password">Password :</label><br>
        <input type="password" id="pw" name="password" required placeholder=' Enter your Password'><br><br>

        <input type="submit" value="Register">
        <input type="reset" value="Clear">
        

    </form>

</body>
</html>