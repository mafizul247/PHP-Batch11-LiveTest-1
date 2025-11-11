<?php

// Create array of fruits
$fruits = array("Apple", "Banana", "Orange"); 

// Loop through and display fruits
echo "<h3>List of Fruits:</h3>";
foreach ($fruits as $fruit) {
    echo $fruit . "<br>"; 
}

// Write fruits to a file
$filename = "fruits.txt"; 
$file = fopen($filename, "w"); 

if ($file) {
    foreach ($fruits as $fruit) {
        fwrite($file, $fruit . PHP_EOL); 
    }
    fclose($file); 
    echo "<br> Fruits successfully written to $filename<br>";
} else {
    echo "<br> Error: Unable to open file for writing.<br>";
}

// Read file content and display
if (file_exists($filename)) {
    echo "<h3>Contents of $filename:</h3>";
    $content = file_get_contents($filename); 
    echo nl2br($content); 
} else {
    echo "<br> File not found.<br>";
}

?>