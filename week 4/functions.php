
<?php

// 1. Format course duration
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


// 2. Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["level"] === $level
    );
}


// 3. Get course summaries
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["length"] . ")",
        $courses
    );
}


// 4. Calculate total study time
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["length"],
        0
    );
}

?>


