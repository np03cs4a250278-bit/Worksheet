<?php
require_once 'functions.php';
require_once 'functions.php'; // second time on purpose: still works, no "already defined" error

// Each course is its own array. Same keys for every item.
$featuredCourses = [
    [
        "title" => "Football",
        "description" => "Two teams of 11 players try to score goals.",
        "image" => "images/football.jpg",
        "fallback" => "images/football.svg",
        "alt" => "Football course picture",
        "link" => "https://en.wikipedia.org/wiki/Association_football",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Basketball",
        "description" => "Two teams shoot a ball through a hoop to score points.",
        "image" => "images/basketball.jpg",
        "fallback" => "images/basketball.svg",
        "alt" => "Basketball course picture",
        "link" => "https://en.wikipedia.org/wiki/Basketball",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "Cricket",
        "description" => "A bat and ball game where teams score runs.",
        "image" => "images/cricket.jpg",
        "fallback" => "images/cricket.svg",
        "alt" => "Cricket course picture",
        "link" => "https://en.wikipedia.org/wiki/Cricket",
        "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title" => "Pickleball",
        "description" => "A paddle game mixing tennis, badminton and table tennis.",
        "image" => "images/pickleball.jpg",
        "fallback" => "images/pickleball.svg",
        "alt" => "Pickleball course picture",
        "link" => "https://en.wikipedia.org/wiki/Pickleball",
        "category" => ["Level" => "Beginner", "Length" => "1 week"]
    ],
    [
        "title" => "Badminton",
        "description" => "Players hit a shuttlecock over a net with rackets.",
        "image" => "images/badminton.jpg",
        "fallback" => "images/badminton.svg",
        "alt" => "Badminton course picture",
        "link" => "https://en.wikipedia.org/wiki/Badminton",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ],
    [
        "title" => "Hockey",
        "description" => "Teams use sticks to hit a ball into the goal.",
        "image" => "images/hockey.jpg",
        "fallback" => "images/hockey.svg",
        "alt" => "Hockey course picture",
        "link" => "https://en.wikipedia.org/wiki/Field_hockey",
        "category" => ["Level" => "Advanced", "Length" => "7 weeks"]
    ]
];

// Function calls
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SportsLearn - Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER: logo on the left, navigation on the right (Flexbox) -->
  <header>
    <h1>SportsLearn</h1>
    <nav>
      <a href="#home">Home</a>
      <a href="#sports">Sports</a>
      <a href="#media">Media</a>
      <a href="#tips">Study Tips</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <!-- MAIN LAYOUT (Grid: main + sidebar) -->
  <div class="layout">

    <main>

      <!-- Intro section -->
      <section id="home">
        <h2>Welcome, Student!</h2>
        <p>This platform helps beginners learn six popular sports: rules, equipment and basic skills.
           Pick a sport below and start learning.</p>
        <figure>
          <img src="images/hero.jpg" onerror="this.onerror=null;this.src='images/hero.svg'" alt="Banner showing the text Learn Sports">
          <figcaption>Figure 1: Start your sports learning journey here.</figcaption>
        </figure>
      </section>

      <!-- All sports cards (Grid) - printed with foreach -->
      <section id="sports">
        <h2>Sports Courses</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <?= renderCourseCard($course) ?>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Beginner courses (array_filter via getCoursesByLevel) -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <?= renderCourseCard($course) ?>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map via getCourseSummaries) -->
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <!-- array_reduce via getTotalWeeks -->
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Multimedia -->
      <section id="media">
        <h2>Watch and Listen</h2>
        <figure>
          <video controls width="100%" poster="images/hero.jpg">
            <source src="media/intro.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Figure 2: Sample intro video about learning sports.</figcaption>
        </figure>
        <h3>Sports Podcast</h3>
        <audio controls>
          <source src="media/podcast.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </section>

      <!-- Study tips -->
      <section id="tips">
        <h2>Study Tips for Beginners</h2>
        <ol>
          <li>Learn the basic rules first.</li>
          <li>Watch videos of matches.</li>
          <li>Practise a little every day.</li>
          <li>Ask your coach or friends for feedback.</li>
        </ol>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>Football trial: Friday</li>
        <li>Cricket workshop: Next week</li>
        <li>Badminton quiz: Monday</li>
      </ul>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#sports">All sports</a></li>
        <li><a href="#media">Video and audio</a></li>
        <li><a href="#tips">Study tips</a></li>
      </ul>
    </aside>

  </div>

  <!-- FOOTER (Grid) -->
  <footer id="contact">
    <div>
      <h3>SportsLearn</h3>
      <p>Student Learning Resource Platform</p>
    </div>
    <div>
      <h3>Contact</h3>
      <p>Email: info@sportslearn.example</p>
    </div>
    <div>
      <h3>Copyright</h3>
      <p>&copy; 2026 SportsLearn. Week 1 Workshop.</p>
    </div>
  </footer>

</body>
</html>
