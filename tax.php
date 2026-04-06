<?php
 
// --- Variable Declarations ---
$phoneModel  = "Samsung Galaxy S25 Ultra";
$basePrice   = 250000;       // Base price in Pakistani Rupees
$isImported  = true;         // This phone is imported
 
// --- Tax Calculation Logic ---
if ($isImported) {
    // Apply 20% PTA tax on imported phones
    $ptaTax    = $basePrice * 0.20;
    $finalPrice = $basePrice + $ptaTax;
} else {
    // No tax for locally available phones
    $ptaTax    = 0;
    $finalPrice = $basePrice;
}
 
// --- Output: Clean HTML sentence sent to the browser ---
echo "<h1>The final price for the " . $phoneModel . " is Rs. " . number_format($finalPrice) . "</h1>";
 
?>
 