<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body>
    <div class="navbar">
        <h3>Smart@ly</h3>
    </div>
        <h4>Smartly connect with your next opportunity.</h4>
    
    <div class="link">
        
        <Button onclick="window.location.href='RegistrationForm.php'">Register</button>
        <Button onclick="window.location.href='login.php'">Login </button>
    </div>
</body>
</html>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
   

   /* display: flex;
    justify-content: center;    center left-right 
    align-items: center;       /* center up-down 
    height: 100vh;             /* full screen height 
     background-color: #fff; 
    flex-direction: column;    keeps navbar at top*/

}
body{
    background-image: url(./pexels-ekaterina-bolovtsova-6077601.jpg);
    background-size: cover;
    background-repeat: no-repeat;
}
.navbar{
   width: 100%;
   min-height: 60px;
   background: linear-gradient(150deg, #153677 , #4e085f);
   padding: 5px; 
   

}
.navbar h3{
    color: white;
    padding-top: 5px;
    padding-left: 10px;
    font-size: 40px;
}
.link{
    /* width: 80%;
    min-height: 50vh;
    background-color: #4e085f;
    opacity: 10;
    align-items: center;
    margin-top: 50px;
    margin-left:55px;
    padding-left: 20px;
    display:flex;
    justify-content: space-between; */

    margin: 150px 0;
    padding: 100px;
    padding-left: 150px;
    margin-left: 250px;
    border-radius: 5px;
    background-color: rgb(225,225 ,225, 0.3);
    display: flex;
    align-items: center;
    box-shadow: 0 0 20px black;
    border: 0;
    outline: 0;
    width: 900px;

}
h4{
    margin: 150px 0;
    padding: 100px;
    padding-left: 150px;
    margin-left: 250px;
    display: flex;
    text-align: center;
    color: palevioletred;
}
.link button{
     flex: 1;
     margin-right: 300px;
     padding: 15px 30px;
     font-size: 15px;
     border-radius: 10px;
     position: relative;
     cursor: pointer;
     border: 0;
     outline: 0;
     background: #ffff;
     padding: 15px 30px;
     font-weight: 500;
}
.link button:hover{
    background: (500deg, #153677 , #4e085f);
    color: white;
}