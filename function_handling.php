<?php

// Function to add two numbers
// This function accepts two parameters ($a and $b)
// It returns the sum of those numbers
function addNumbers($a, $b)
{
    // Check if both inputs are numeric to avoid errors
    if (!is_numeric($a) || !is_numeric($b)) {
        return "Error: Both inputs must be numbers.";
    }
    return $a + $b; 
}

// Function to check even or odd
// This function accepts one parameter ($num)
// It returns "Even" if the number is even, otherwise "Odd"
function checkEven($num)
{
    // Check if input is numeric before performing modulus operation
    if (!is_numeric($num)) {
        return "Error: Input must be a number.";
    }

    // Use modulus (%) to check if remainder is 0
    if ($num % 2 == 0) {
        return "Even";
    } else {
        return "Odd";
    }
}

// Call functions and display results

// Call the addNumbers() function with sample values
$sum = addNumbers(10, 5);

// Display the sum result
echo "Sum: $sum<br>";

// Call the checkEven() function with the sum value
echo "Sum is: " . checkEven($sum) . "<br>";

?>