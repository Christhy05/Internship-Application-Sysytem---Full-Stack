<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background-image:url(./pexels-ekaterina-bolovtsova-6077601.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card{
            background: white;
            width: 600px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        h2{
            text-align: center;
            color: #062e7eff;
        }
        h3{
            color:#153677;
            margin-top: 20px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }
        p{
            margin: 6px 0;
            font-size: 15px;
        }
        span{
            font-weight: bold;
            color: #000;
        }
        .success{
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<?php
include 'connect.php';
echo "<div class='card'>
    <div class='success'>✔ Application submitted successfully!</div>";
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $App_name = $_POST['appname'];
        $App_email = $_POST['appemail'];
        $App_phone = $_POST['appphone'];
        $App_DOB = $_POST['appdob'];
        $App_address = $_POST['appaddress'];
        $App_coll = $_POST['appcollage'];
        $App_degree = $_POST['appdegree'];
        $App_feild = $_POST['appfield'];
        $App_yr = $_POST['appgraduationyear'];
        $App_Intrest = $_POST['appIntrest'];
        $App_available = $_POST['available'];
        // $App_resume = $_POST['resume'];
        // $App_cover = $_POST['coverletter'];

        //where store the uploaded file
        $uploadDir = "CV_files/";

        /*
            is_dir($uploadDir) → checks if the folder CV_files already exists.
            If it does not exist, then mkdir() creates it.
            0777 → permission code (read, write, execute for everyone).
            true → means create parent directories too, if needed.
            👉 This ensures your folder is ready before saving any file.
         */
        if(!is_dir($uploadDir)){
            mkdir($uploadDir,0777,true);
        }
        /*
                $_FILES["resume"] → comes from your HTML <input name="resume">.
                $_FILES["resume"]["name"] → is the original name of the file uploaded by the user (e.g., "MyResume.pdf").
                basename() → removes any path, leaving only the file name itself.
                Example: if user uploaded C:\Users\Me\Desktop\CV.pdf → result will be "CV.pdf".
         */
        //$filename = basename($_FILES["resume"]["name"]);
        $resumeFile = basename($_FILES["resume"]["name"]);
        $coverFile  = basename($_FILES["coverletter"]["name"]);

        $resumeTarget = $uploadDir . $resumeFile;
        $coverTarget  = $uploadDir . $coverFile;

        /*
            This builds the full path where the file will be saved.
            Example: if $uploadDir = "CV_files/" and $fileName = "CV.pdf" →
            $targetFile = "CV_files/CV.pdf".
        */
        //$tragetfile = $uploadDir.$filename;
        $resumeType = strtolower(pathinfo($resumeTarget, PATHINFO_EXTENSION));
        $coverType = strtolower(pathinfo($coverTarget, PATHINFO_EXTENSION));

        //validate file type
        /* ---- Allow only PDF ---- */
    if ($resumeType != "pdf" || $coverType != "pdf") {
        echo "<p style='color:red;'>Only PDF files are allowed.</p></div>";
        exit;
    }

    move_uploaded_file($_FILES['resume']['tmp_name'], $resumeTarget);
    move_uploaded_file($_FILES['coverletter']['tmp_name'], $coverTarget);
    $sql = "insert into candidate values
               ('$App_name','$App_email','$App_phone','$App_DOB','$App_address','$App_coll','$App_degree','$App_feild','$App_yr',
                '$App_Intrest','$App_available')";
    if($conn->query($sql)==true){
    echo   
    "<h2>My Application</h2>

    <h3>Personal Information</h3>
    <p><span>Name:</span> $App_name</p>
    <p><span>Email:</span> $App_email</p>
    <p><span>Phone:</span> $App_phone</p>
    <p><span>Date of Birth:</span> $App_DOB</p>
    <p><span>Address:</span> $App_address</p>

    <h3>Educational Background</h3>
    <p><span>College / University:</span>$App_coll</p>
    <p><span>Degree:</span>$App_degree</p>
    <p><span>Field of Study:</span>$App_feild</p>
    <p><span>Graduation Year:</span>$App_yr</p>

    <h3>Internship Information</h3>
    <p><span>Department:</span> $App_Intrest</p>
    <p><span>Availability:</span> $App_available</p>
   

</div>";
}
    else{
        echo "Error : couldn't store the Application Data";
    }
}
?>
</body>
</html>
