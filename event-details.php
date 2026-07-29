<?php
$event = $_GET['event'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Details</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>

<div class="container">

<?php if($event == "Tech Conference 2026"){ ?>

    <h2>Tech Conference 2026</h2>
    <p>Date: 15 March 2026</p>
    <p>Location: Delhi</p>
    <p>Time: 10 AM - 5 PM</p>
    <h3>Description</h3>
   <p>Tech Conference 2026 is a premier event bringing together industry experts, developers, and tech enthusiasts to explore the latest advancements in technology. The conference will cover topics like Artificial Intelligence, Cloud Computing, Cybersecurity, and Internet of Things (IoT). Participants will gain valuable insights through keynote sessions, panel discussions, and networking opportunities.</p>

<p><h3>Highlights:</h3></p>
<ul>
<li>Keynote speeches by industry leaders</li>
<li>Live demos of emerging technologies</li>
<li>Networking with professionals</li>
<li>Career guidance sessions</li>
</ul>

    <a href="register.php?event=Tech Conference 2026" class="btn">Register</a>

<?php } ?>

<?php if($event == "AI Workshop"){ ?>

    <h2>AI Workshop</h2>
    <p>Date: 25 March 2026</p>
    <p>Location: Mumbai</p>
    <p>Time: 11 AM - 4 PM</p>
    <h3>Description</h3>
    <p> The AI Workshop is a hands-on training program designed for students and professionals who want to learn the fundamentals of Artificial Intelligence and Machine Learning. Participants will work on real-world datasets and build simple AI models using modern tools and techniques.</p>

<p><h3>Highlights:</h3></p>
<ul>
<li>Introduction to Machine Learning concepts</li>
<li>Hands-on coding sessions</li>
<li>Working with real datasets</li>
<li>Certificate of participation</li>
</ul>

    <a href="register.php?event=AI Workshop" class="btn">Register</a>

<?php } ?>

<?php if($event == "Hackathon 2026"){ ?>

    <h2>Hackathon 2026</h2>
    <p>Date: 10 April 2026</p>
    <p>Location: Bangalore</p>
    <p>Duration: 24 Hours</p>
    <p>Team Size: 2-4 Members</p>
    <p>Prize: ₹50,000</p>
    <h3>Description</h3>
    <p> Hackathon 2026 is an exciting 24-hour coding competition where teams collaborate to build innovative solutions to real-world problems. Participants will showcase their creativity, technical skills, and teamwork while competing for exciting prizes.</p>

<p><h3>Highlights:</h3></p>
<ul>
<li>24-hour non-stop coding challenge</li>
<li>Team-based participation (2-4 members)</li>
<li>Exciting prizes worth ₹50,000</li>
<li>Mentorship from industry experts</li>
</ul>

    <a href="register.php?event=Hackathon 2026" class="btn">Register</a>

<?php } ?>

<?php if($event == "Startup Meetup"){ ?>

    <h2>Startup Meetup</h2>
    <p>Date: 20 April 2026</p>
    <p>Location: Delhi</p>
    <p>Guests: Startup Founders & Investors</p>
    <p>Networking: Yes</p>
    <h3>Description</h3>
    <p>Startup Meetup is a networking event designed for aspiring entrepreneurs, startup founders, and investors. It provides a platform to share ideas, gain insights into the startup ecosystem, and build meaningful connections.</p>

<p><h3>Highlights:</h3></p>
<ul>
<li>Interaction with successful founders</li>
<li>Investor networking opportunities</li>
<li>Startup pitch sessions</li>
<li>Business growth strategies</li>
</ul>
    <a href="register.php?event=Startup Meetup" class="btn">Register</a>

<?php } ?>

</div>

</body>
</html>