<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } elseif ($username === "student" && $password === "1234") {
        $_SESSION['username'] = $username;
        header("Location: resume.php"); // redirect to Activity 1
        exit();
    } else {
        $error = "Invalid login credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { 
            font-family: Arial; 
            background: #FFBFCC; 
        }
        .container { 
            width: 300px; 
            margin: 100px auto; 
            padding: 20px; 
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px; 
            border: 2px solid #fecdd3;
        }
        .error { 
            color: rgba(244, 63, 94, 1); 
        }
        #person {
            display: block;        
            margin: 0 auto 10px;   
            width: 70px;          
            height: 70px;         
            border-radius: 50%;    
        }
        #person-frame {
            display: block;
            width: fit-content;       /* makes margin auto work */
            margin: 0 auto 0px;   /* centers horizontally + space below */
            padding: 10px 5px 0.2px 5px;
            background-color: rgba(255, 228, 230, 1);
            border-radius: 11px;
        }
        .to-center{
            text-align: center;
        }
        .to-center h3 {
            margin-bottom: 5px; /* reduces space below heading */
            color: #374151;
        }

        .to-center p {
            margin-top: 0;
            color: #4b5563;
        }
        label {
            color:#1f2937;
        }
        input {
            width: 100%;                           
            border: 2px solid #d1d5db;
            border-radius: 5px;
            padding: 5px;                        
            color: white;                           
            box-sizing: border-box;                 
            margin-bottom: 0.05px;                    
        }

        input::placeholder {
            color: #ccc;                            
        }
        button  {
            width: 100%;                           
            border: 2px solid #d1d5db;
            border-radius: 10px;
            padding: 10px;                        
            color: white;                           
            box-sizing: border-box;                 
            background-color: rgba(244, 63, 94, 0.5);
        }
        input[type="text"],
        input[type="password"] {
            color: rgba(244, 63, 94, 1);              
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="person-frame">
            <img src="cinnamoroll.PNG" alt="person" id ="person">
        </div>
        <div class = "to-center">
            <h3>Sign In</h3>
            <p>Access your professional portfolio</p>
        </div>
        <form method="POST">
            <label>✉ Username:</label><br>
            <input type="text" name="username"><br><br>
            <label>⚷ Password:</label><br>
            <input type="password" name="password"><br><br>
            <button type="submit">Login</button>
        </form>
        <p class="error"><?php echo $error; ?></p>
    </div>
</body>
</html>
