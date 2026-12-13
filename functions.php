<?php

/* Returns "1 week" or "6 weeks" from a number */
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/* Keeps only the courses that match one level */
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

/* Builds a list of "Title" text lines */
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

/* Adds up the length of all courses and returns a number */
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}