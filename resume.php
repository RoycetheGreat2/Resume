<?php
session_start();

// If not logged in, redirect back to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$name = "Royce Gabriel G. de Gala";
$email = "23-05755@g.batstate-u.edu.ph";
$phone = "+63 960 576 0388";
$location = "Batangas City, Philippines";
$objective = "Aspiring AI Engineer seeking opportunities to work on innovative AI and software projects.";

$education = [
    ["level" => "Primary", "school" => "San Pablo Central School", "year" => "2012 - 2017"],
    ["level" => "High School", "school" => "San Pablo City National High School", "year" => "2017 - 2021"],
    ["level" => "Senior High School", "school" => "San Pablo City Science High School", "year" => "2021 - 2023"],
    ["level" => "College", "school" => "Bachelor of Science in Computer Science - Batangas State University (Alangilan)", "year" => "2023 - 2027"]
];

$achievements = [
    ["title" => "Technofusion Competitive Programming - 1st Place", "year" => "2025", "description" => "Championed a university-level competitive programming contest by solving algorithmic problems efficiently."],
    ["title" => "ISITE Programming Competition - 3rd Place", "year" => "2025", "description" => "Ranked among the top 3 out of multiple participants, showcasing strong logical thinking and coding expertise."],
    ["title" => "CodeChum National Programming Competition - 5th Place", "year" => "2024", "description" => "Our team placed in the top 5 nationwide against elite student programmers across the Philippines."]
];

$technical_skills = ["Python", "C++", "C#", "Java", "HTML", "CSS", "Flutter", "PHP"];
$personal_skills = ["Problem Solving", "Critical Thinking", "Team Collaboration", "Adaptability", "Time Management"];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $name; ?> - Resume</title>
    <style>
        body {
            background-color: #fcd5dd; /* pink background */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding: 50px;
            flex-direction: column; /* add this */
            align-items: center;    /* center horizontally */
        }
        .profile-card {
            display: flex;
            align-items: flex-start;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 20px;
            width: 70%;
            margin: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            object-fit: cover;
            margin-right: 20px;
        }

        .profile-info h2 {
            margin: 0;
            font-size: 22px;
            color: #111827;
        }

        .profile-info h4 {
            margin: 5px 0;
            font-weight: normal;
            color: #374151;
        }

        .profile-info p {
            margin: 10px 0;
            color: #4b5563;
            line-height: 1.5;
        }

        .contact {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 14px;
        }

        .contact span {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #6b7280;
        }
        .skills-container, .achievements-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 10px;
        }

        .skill-card, .achievements-card {
            background-color: #fff;
            border-radius: 12px;
            padding: 20px;
            width: 413px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .skill-card h3 {
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            width: 70%;
            margin-bottom: 50px;
        }

        .skill {
            margin-bottom: 12px;
        }

        .skill-name {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .progress-bar {
            background-color: #f5d4dc;
            border-radius: 8px;
            height: 10px;
            overflow: hidden;
        }

        .progress {
            background-color: #ff2d6f;
            height: 100%;
            border-radius: 8px;
        }

        .achievements-card h3 {
            display: flex;
            align-items: center;
            font-size: 18px;
            margin-bottom: 50px;
        }

        .achievements-card h3 svg {
            margin-right: 8px;
        }

        .achievements-card h4 {
            font-size: 16px;
            margin: 10px 0 5px;
        }

        .achievements-card p {
            font-size: 14px;
            color: #555;
            margin: 0 0 10px 0;
        }

        .achievements-card .year {
            display: inline-block;
            background-color: #ffd6dd;
            color: #be123c;
            font-size: 12px;
            padding: 5px 8px;
            border-radius: 7px;
            margin-bottom: 10px;
            font-weight: bold;
            border: 0.07px solid #be123c;
        }

        .achievements-card ul {
            list-style: disc;
            padding-left: 20px;
            margin: 0;
        }
        hr {
            border: none;              /* Remove default border */
            height: 0.07px;               /* Set thickness */
            background-color: #d94f6b; /* Your color */
        }
        .tech-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 865px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 10px;
        }

        .tech-container h3 {
            margin-bottom: 50px;
        }

        .tech-container h4 {
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tech-tags span {
            display: inline-block;
            padding: 5px 12px;
            border: 1px solid #be123c;
            border-radius: 12px;
            color: #be123c;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .header-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            width: 75%; /* ensure full width */
            padding: 10px; /* optional spacing from edges */
            box-sizing: border-box; /* include padding in width */
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background-color: #fff;
            color: #be123c;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
            border: 0.07px solid #be123c;
        }

        .btn:hover {
            background-color: #ff7a90;
        }

    </style>
</head>
<body>
<div class="header-buttons">
    <a href="download.php" class="btn">🗐 Download PDF</a>
    <a href="logout.php" class="btn">➜] Logout</a>
</div>
<div class="profile-card">
    <img src="profile.jpg" alt="Royce de Gala" class="profile-image">
    <div class="profile-info">
        <h2>Royce Gabriel G. de Gala</h2>
        <h4>Undergraduate Student</h4>
        <p>Aspiring AI Engineer seeking opportunities to work on innovative AI and software projects, where I can apply my skills in machine learning, data analysis, and software development to solve challenging real-world problems.</p>
        <div class="contact">
            <a href="mailto:23-05755@g.batstate-u.edu.ph" style="text-decoration: none; "><span>✉ 23-05755@g.batstate-u.edu.ph</span></a>
            <a href = "tel:+639123456789" style="text-decoration: none; "><span>☏ 09605760388</span></a>
            <span>🏠︎ Poblacion, Batangas City</span>
        </div>
    </div>
</div>
<div class="skills-container">
  <!-- Technical Skills -->
  <div class="skill-card">
    <h4><> Technical Skills</h4>
    <div class="skill">
      <div class="skill-name"><span>Python</span><span>95%</span></div>
      <div class="progress-bar"><div class="progress" style="width:95%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>HTML/CSS</span><span>90%</span></div>
      <div class="progress-bar"><div class="progress" style="width:90%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Kotlin</span><span>85%</span></div>
      <div class="progress-bar"><div class="progress" style="width:85%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>C++</span><span>80%</span></div>
      <div class="progress-bar"><div class="progress" style="width:80%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Java</span><span>75%</span></div>
      <div class="progress-bar"><div class="progress" style="width:75%;"></div></div>
    </div>
  </div>

  <!-- Personal Skills -->
  <div class="skill-card">
    <h4>૮ ˶ᵔ ᵕ ᵔ˶ ა Personal Skills</h4>
    <div class="skill">
      <div class="skill-name"><span>Adaptability</span><span>92%</span></div>
      <div class="progress-bar"><div class="progress" style="width:92%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Critical Thinking</span><span>88%</span></div>
      <div class="progress-bar"><div class="progress" style="width:88%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Problem Solving</span><span>95%</span></div>
      <div class="progress-bar"><div class="progress" style="width:95%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Team Collaboration</span><span>85%</span></div>
      <div class="progress-bar"><div class="progress" style="width:85%;"></div></div>
    </div>
    <div class="skill">
      <div class="skill-name"><span>Time Management</span><span>90%</span></div>
      <div class="progress-bar"><div class="progress" style="width:90%;"></div></div>
    </div>
  </div>
</div>
<div class="achievements-container">
  
  <div class="achievements-card">
    <h3>✎ Education</h3>

    <h4>Batangas State University - Alangilan</h4>
    <p>Bachelor of Science in Computer Science </p>
    <span class="year">2023 - 2027</span>
    <hr>

    <h4>San Pablo City Science High School</h4>
    <p>Senior High School</p>
    <span class="year">2021 - 2023</span>
    <hr>

    <h4>San Pablo City National High School</h4>
    <p>Junior High School</p>
    <span class="year">2017 - 2021</span>
    <hr>

    <h4>San Pablo City Central School</h4>
    <p>Primary School</p>
    <span class="year">2012 - 2017</span>

  </div>

  <div class="achievements-card">
    <h3>🜲 Achievements</h3>

    <h4>Technofusion Competitive Programming</h4>
    <p>Championed a university-level competitive programming contest by solving algorithmic problems efficiently.</p>
    <span class="year">2025</span>
    <hr>

    <h4>ISITE Programming Competition</h4>
    <p>Ranked among the top 3 out of multiple participants, showcasing strong logical thinking and coding expertise.</p>
    <span class="year">2025</span>
    <hr>

    <h4>CodeChum National Programming Competition</h4>
    <p>Our team placed in the top 5 nationwide against elite student programmers across the Philippines.</p>
    <span class="year">2024</span>

  </div>

</div>
<div class = "tech-container">
  <h3>Technology Stack & Tools</h3>

  <h4>Frontend Technologies</h4>
  <div class="tech-tags">
    <span>HTML</span>
    <span>CSS</span>
    <span>Flutter</span>
    <span>Kotlin</span>
  </div>

  <h4>Backend & Databases</h4>
  <div class="tech-tags">
    <span>Python</span>
    <span>SQL</span>
    <span>Kotlin</span>
  </div>

  <h4>Development Tools</h4>
  <div class="tech-tags">
    <span>Git</span>

  </div>
</div>
</body>