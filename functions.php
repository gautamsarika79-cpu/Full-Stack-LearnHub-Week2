
<?php

// Format course duration
function formatDuration($weeks) {
    $weeks = (int) $weeks;

    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Filter courses by level using array_filter
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Generate course summaries using array_map
function getCourseSummaries($courses) {
    return array_map(
        fn($course) =>
            $course["title"] . " (" .
            formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

// Calculate total course duration using array_reduce
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) =>
            $total + (int) $course["category"]["Length"],
        0
    );
}
