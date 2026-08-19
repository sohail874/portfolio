<?php
require_once "includes/db.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sohail Khan | Portfolio</title>

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar">

    <div class="nav-container">

        <a href="#home" class="logo">
          
        </a>

        <ul class="nav-links">

            <li>
                <a href="#home">Home</a>
            </li>

            <li>
                <a href="#about">About</a>
            </li>

            <li>
                <a href="#skills">Skills</a>
            </li>

            <li>
                <a href="#projects">Projects</a>
            </li>

            <li>
                <a href="#contact">Contact</a>
            </li>

        </ul>

    </div>

</nav>


<!-- ================= HERO ================= -->

<section class="hero" id="home">

    <div class="container">

        <div class="hero-content">
     <img src="images/profile.jpg"
     alt="Sohail Khan"
     class="profile-photo">

            <div class="hero-subtitle">
                WELCOME TO MY PORTFOLIO
            </div>

            <h1>
                Hi, I'm
                <span>Sohail Khan</span>
            </h1>

            <h2>
                BCA Student & Aspiring Software Developer
            </h2>

            <p>
                I am passionate about web development,
                programming, databases and building useful
                digital solutions.
            </p>

            <a href="#projects"
               class="btn btn-primary">
                View My Projects
            </a>

            <a href="#contact"
               class="btn btn-outline">
                Contact Me
            </a>

        </div>

    </div>

</section>


<!-- ================= ABOUT ================= -->

<section class="about" id="about">

    <div class="container">

        <h2 class="section-title">
            About Me
        </h2>

        <div class="about-content">

            <p>
                I am a BCA student interested in software
                development, web technologies, Python, PHP,
                MySQL and data science.
            </p>

            <br>

            <p>
                I enjoy learning new technologies and
                developing practical projects that solve
                real-world problems.
            </p>

        </div>

    </div>

</section>


<!-- ================= SKILLS ================= -->

<section id="skills">

    <div class="container">

        <h2 class="section-title">
            My Skills
        </h2>

        <div class="skills-grid">

            <div class="skill-card">

                <h3>HTML</h3>

                <p>
                    Web Structure
                </p>

            </div>


            <div class="skill-card">

                <h3>CSS</h3>

                <p>
                    Web Design
                </p>

            </div>


            <div class="skill-card">

                <h3>JavaScript</h3>

                <p>
                    Interactive Websites
                </p>

            </div>


            <div class="skill-card">

                <h3>PHP</h3>

                <p>
                    Backend Development
                </p>

            </div>


            <div class="skill-card">

                <h3>MySQL</h3>

                <p>
                    Database Management
                </p>

            </div>


            <div class="skill-card">

                <h3>Python</h3>

                <p>
                    Programming & Data Science
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= PROJECTS ================= -->

<section class="projects" id="projects">

    <div class="container">

        <h2 class="section-title">
            My Projects
        </h2>

        <div class="projects-grid">


            <div class="project-card">

                <h3>
                    E-Commerce Website
                </h3>

                <p>
                    An online shopping website developed
                    using HTML, CSS, PHP and MySQL.
                </p>

            </div>


            <div class="project-card">

                <h3>
                    Real Estate Analysis
                </h3>

                <p>
                    A Python-based project for analyzing
                    and predicting real estate prices.
                </p>

            </div>


            <div class="project-card">

                <h3>
                    Portfolio Website
                </h3>

                <p>
                    A personal portfolio website developed
                    using HTML, CSS, PHP and MySQL.
                </p>

            </div>


        </div>

    </div>

</section>


<!-- ================= CONTACT ================= -->

<section class="contact-section"
         id="contact">

    <div class="container">

        <h2 class="section-title">
            Contact Me
        </h2>

        <form method="POST"
              action="contact.php"
              class="contact-form">

            <label for="name">
                Your Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your name"
                required
            >


            <label for="email">
                Your Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >


            <label for="subject">
                Subject
            </label>

            <input
                type="text"
                id="subject"
                name="subject"
                placeholder="Enter subject"
                required
            >


            <label for="message">
                Message
            </label>

            <textarea
                id="message"
                name="message"
                rows="6"
                placeholder="Write your message..."
                required
            ></textarea>


            <button type="submit">
                Send Message
            </button>

        </form>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <p>
        © <?php echo date("Y"); ?>
        Sohail Khan. All Rights Reserved.
    </p>

</footer>


</body>
</html>