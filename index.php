<?php
  require_once 'functions.php';

  /* All course details are stored in one array. Each course is its own array. */
  $featuredCourses = [
    [
      "title"       => "Mathematics",
      "description" => "Algebra and geometry basics.",
      "image"       => "image/Glossy Mathematics Course Emblem.png",
      "alt"         => "Glossy emblem for the Mathematics course",
      "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title"       => "Science",
      "description" => "Physics, chemistry and biology.",
      "image"       => "image/Screenshot 2026-11-26 230008.png",
      "alt"         => "Picture representing the Science course",
      "category"    => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
      "title"       => "English",
      "description" => "Reading and writing skills.",
      "image"       => "image/Screenshot 2026-11-26 230202.png",
      "alt"         => "Picture representing the English course",
      "category"    => ["Level" => "Beginner", "Length" => "5 weeks"]
    ]
  ];

  /* Function calls (the functions live in functions.php) */
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AbhiEdu</title>
<link rel="stylesheet" href="design.css">
</head>
<body>

<header>
  <div class="brand">
    <img src="image\AbhiEdu Glossy Education Badge.png" alt="EduSphere logo: a graduation cap above an open book with a play button">
    <h1>AbhiEdu</h1>
  </div>
  <p>Free learning resources for students</p>
  <nav>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Videos &amp; Audio</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<div class="layout">
  <main>

    <section id="courses">
      <h2>Courses</h2>
      <p>Choose a subject and start learning today.</p>
      <div class="cards">
        <article class="card">
          <img alt="Green chart representing mathematics" src="image\Glossy Mathematics Course Emblem.png">
          <h3>Mathematics</h3>
          <p>Algebra and geometry basics.</p>
        </article>
        <article class="card">
          <img alt="Orange circles representing science" src="image\Screenshot 2026-11-26 230008.png">
          <h3>Science</h3>
          <p>Physics, chemistry and biology.</p>
        </article>
        <article class="card">
          <img alt="Purple book representing English" src="image\Screenshot 2026-11-26 230202.png">
          <h3>English</h3>
          <p>Reading and writing skills.</p>
        </article>
      </div>
    </section>

    <section id="resources">
      <h2>Study Resources</h2>
      <div class="resources">
        <article class="wide">
          <h3>Exam Revision Guide</h3>
          <p>Summary notes and practice questions for all subjects.</p>
          <a href="#">Open guide</a>
        </article>
        <article>
          <h3>Formula Sheet</h3>
          <a href="#">Download</a>
        </article>
        <article>
          <h3>Essay Tutorial</h3>
          <a href="#">Read</a>
        </article>
        <article>
          <h3>Practice Quiz</h3>
          <a href="#">Start</a>
        </article>
        <article>
          <h3>Lab Template</h3>
          <a href="#">Download</a>
        </article>
      </div>
    </section>

    <section id="media">
      <h2>Videos &amp; Audio</h2>
      <figure>
        <video controls>
          <source src="image\17132288_640_360_30fps.mp4" type="video/mp4">
          Your browser does not support video.
        </video>
        <figcaption>Video lesson: how to write a story(English).</figcaption>
      </figure>
      <h3>Audio Lesson</h3>
      <audio controls>
        <source src="image\abhedu_audio_2_seconds.mp3" type="audio/mpeg">
        Your browser does not support audio.
      </audio>
    </section>

  </main>

  <aside>
    <article>
      <h2>Announcements</h2>
      <ul>
        <li>Dec 1: New science modules</li>
        <li>Dec 10: Live revision class</li>
        <li>Dec 20: Term-end quiz</li>
      </ul>
    </article>
    <article>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="https://www.abhiacademy.org" target="_blank">Abhi Academy</a></li>
      </ul>
    </article>
  </aside>
</div>

<footer id="contact">
  <p>Contact: <a href="mailto:help@learnsphere.example">help@abhiedu.example</a></p>
  <p>&copy; 2026 AbhiEdu</p>
</footer>

</body>
</html>