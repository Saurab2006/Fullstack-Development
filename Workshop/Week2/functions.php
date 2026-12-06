
<?php

// Function 1: Format course duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    }

    return $weeks . " weeks";
}


// Function 2: Get courses by level
function getCoursesByLevel($courses, $level) {

    return array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] == $level;
    });

}


// Function 3: Get course summaries
function getCourseSummaries($courses) {

    return array_map(function($course) {
        return $course["title"] . " (" .
            formatDuration((int) $course["category"]["Length"]) . ")";
    }, $courses);

}


// Function 4: Calculate total study weeks
function getTotalWeeks($courses) {

    return array_reduce($courses, function($total, $course) {
        return $total + (int) $course["category"]["Length"];
    }, 0);

}

?>
