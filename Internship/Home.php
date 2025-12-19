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
    <div class="hero">
        <h2>Smartly<br> connect 
          with<br> your next <br>
          opportunity.</h2> 
        <p><span class="typed" data-typed-items="?,Fast, Apply, Achieve ">
        ?</span>
        <span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span>
        <span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
    <div class="btn">
        <button onclick="window.location.href='RegistrationForm.php'">Register</button>
        <button onclick="window.location.href='login.php'">Login </button>
    </div>
</div>
    
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

<script>
  var typed = new Typed('.typed', {
    strings: document.querySelector('.typed').getAttribute('data-typed-items').split(','),
    typeSpeed: 120,
    backSpeed: 90,
    loop: true
  });
</script>
</body>
</html>