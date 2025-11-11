<?php

// Define constants
define("PI", 3.1416); 
define("APP_NAME", "PHP Basics Test"); 

// Declare variables
$num1 = 15; 
$num2 = 10; 

// Perform arithmetic operations
$addition = $num1 + $num2;        
$subtraction = $num1 - $num2;     
$multiplication = $num1 * $num2;  
$division = $num1 / $num2;        

// Print results using printf
echo "<h2>" . APP_NAME . "</h2>"; 
printf("Addition Result: %d<br>", $addition);
printf("Subtraction Result: %d<br>", $subtraction);
printf("Multiplication Result: %d<br>", $multiplication);
printf("Division Result: %.2f<br>", $division); 


// Conditional statements to check which number is greater
if ($num1 > $num2) {
    printf("%d is greater than %d<br>", $num1, $num2);
} elseif ($num1 < $num2) {
    printf("%d is greater than %d<br>", $num2, $num1);
} else {
    printf("Both numbers are equal<br>");
}

// Ternary operator for even/odd check
// The condition checks whether the sum is divisible by 2
$sum_status = ($addition % 2 == 0) ? "even" : "odd";
printf("The sum (%d) is %s.<br>", $addition, $sum_status);

// Displaying the constant PI
printf("The value of PI is %.4f<br>", PI);

?>
