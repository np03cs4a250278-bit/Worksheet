<?php
// functions.php - only functions here (no HTML, no data, no output)

// Turns a number into text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (filter = keep some)
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds a list of lines like "Football Basics (6 weeks)" (map = change each one)
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// Adds up all the course lengths (reduce = add up into one value)
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

// Extra helper: returns the HTML for one card, so we can reuse it in two sections
function renderCourseCard($course) {
    $image = htmlspecialchars($course["image"]);
    $fallback = htmlspecialchars($course["fallback"]);
    $alt = htmlspecialchars($course["alt"]);
    $title = htmlspecialchars($course["title"]);
    $description = htmlspecialchars($course["description"]);
    $level = htmlspecialchars($course["category"]["Level"]);
    $length = htmlspecialchars(formatDuration((int) $course["category"]["Length"]));
    $link = htmlspecialchars($course["link"]);

    return "
          <article class=\"card\">
            <img src=\"$image\" onerror=\"this.onerror=null;this.src='$fallback'\" alt=\"$alt\">
            <h3>$title</h3>
            <p>$description</p>
            <ul>
              <li>Level: $level</li>
              <li>Length: $length</li>
            </ul>
            <a href=\"$link\">Learn more</a>
          </article>
";
}
