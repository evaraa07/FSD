<?php

// Format the duration of a course
function formatDuration($weeks) {

    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }

}


// Filter courses according to difficulty level
function getCoursesByLevel($courses, $level) {

    return array_filter($courses, fn($course) =>
        $course["CourseLevel"] == $level
    );

}


// Generate course summaries
function getCourseSummaries($courses) {

    return array_map(fn($course) =>
        $course["CourseTitle"] . " (" .
        formatDuration($course["CourseWeeks"]) . ")",
        $courses
    );

}


// Calculate total duration of all courses
function getTotalWeeks($courses) {

    return array_reduce($courses, fn($total, $course) =>
        $total + (int) $course["CourseWeeks"],
        0
    );

}

?>