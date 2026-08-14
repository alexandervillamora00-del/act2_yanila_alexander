<?php

// Nickname: Alex

/*
Name: Alexander V. Yanila
Age: 19
Address: Guiguinto, Bulacan
Hobbies: Playing games, coding, and listening to music
Dream Job: IT Support Specialist
Course: Bachelor of Science in Information Systems
School: Bulacan Polytechnic College
*/

// Associative Array
$me = [
    "name" => "Alexander V. Yanila",
    "age" => 19,
    "address" => "Guiguinto, Bulacan",
    "hobbies" => "Playing games, coding, and listening to music",
    "dream_job" => "IT Support Specialist",
    "course" => "BSIS",
    "school" => "Bulacan Polytechnic College"
];

echo "<h1>My Basic Information</h1>";

echo "<div>";

foreach ($me as $key => $value) {
    echo "<p><strong>" . ucfirst(str_replace("_", " ", $key)) . ":</strong> " . $value . "</p>";
}

echo "</div>";

print "I am " . $me["name"] . ", a " . $me["course"] . " student of " . $me["school"] . ".";

?>