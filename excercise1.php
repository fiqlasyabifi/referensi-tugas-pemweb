<?php
echo "Nama: Fiqla Syabifi<br>";
echo "NIM: 1519624003<br>";
echo "<br>";
/**
 * ============================================
 * PUZZLE 1: Temperature Converter
 * ============================================
 * 
 * Convert temperatures between Celsius and Fahrenheit.
 * 
 * RULES:
 * - If $from is "C", convert Celsius to Fahrenheit: F = (C × 9/5) + 32
 * - If $from is "F", convert Fahrenheit to Celsius: C = (F - 32) × 5/9
 * - Round result to 1 decimal place
 * - If $from is not "C" or "F", return "Invalid unit"
 * - Return format: "75.0F" or "23.9C" or "Invalid unit"
 * 
 * @param float $temperature - Temperature value
 * @param string $from - Unit to convert from: "C" or "F"
 * @return string - Converted temperature with unit
 */
function convertTemperature($temperature, $from)
{
    if ($from === "C") {
        $result = ($temperature * 9/5) + 32;
        return round($result, 1) . "F";
    } elseif ($from === "F") {
        $result = ($temperature - 32) * 5/9;
        return round($result, 1) . "C";
    } else {
        return "Invalid unit";
    }
}

// TEST CASES
echo "- PUZZLE 1 - <br>";
echo convertTemperature(0, "C") . "<br>";       // Expected: "32.0F"
echo convertTemperature(100, "C") . "<br>";     // Expected: "212.0F"
echo convertTemperature(32, "F") . "<br>";      // Expected: "0.0C"
echo convertTemperature(98.6, "F") . "<br>";    // Expected: "37.0C"
echo convertTemperature(25, "C") . "<br>";      // Expected: "77.0F"
echo convertTemperature(50, "K") . "<br>";      // Expected: "Invalid unit"
echo convertTemperature(-40, "C") . "<br>";     // Expected: "-40.0F" (special case: -40C = -40F)

/**
 * ============================================
 * PUZZLE 2: Vowel Counter
 * ============================================
 * 
 * Count the number of vowels in a given string.
 * 
 * RULES:
 * - Count both uppercase and lowercase vowels: A, E, I, O, U
 * - Return total count as an integer
 * - Ignore numbers, spaces, and special characters
 * - Empty string returns 0
 * 
 * BONUS (optional): Return an array with individual vowel counts
 * Format: ["a" => 2, "e" => 1, "i" => 0, "o" => 3, "u" => 1]
 * 
 * @param string $text - Input string
 * @return int - Total number of vowels
 */
function countVowels($text)
{
    $text = strtolower($text);
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0;
    
    for ($i = 0; $i < strlen($text); $i++) {
        if (in_array($text[$i], $vowels)) {
            $count++;
        }
    }
    
    return $count;
}

// TEST CASES
echo "- PUZZLE 2 - <br>";
echo "Vowels 1: " . countVowels("Hello World") . "<br>";           // Expected: 3 (e, o, o)
echo "Vowels 2: " . countVowels("Programming") . "<br>";           // Expected: 3 (o, a, i)
echo "Vowels 3: " . countVowels("AEIOU") . "<br>";                 // Expected: 5
echo "Vowels 4: " . countVowels("xyz") . "<br>";                   // Expected: 0
echo "Vowels 5: " . countVowels("") . "<br>";                      // Expected: 0
echo "Vowels 6: " . countVowels("Beautiful Day!") . "<br>";        // Expected: 6 (e, a, u, i, u, a)
echo "Vowels 7: " . countVowels("12345 !@#$%") . "<br>";           // Expected: 0

// BONUS: Detailed vowel count (optional challenge)
function countVowelsDetailed($text)
{
    // YOUR CODE HERE (optional)
}

// Uncomment to test bonus function:
// print_r(countVowelsDetailed("Beautiful Day"));
// Expected: ["a" => 2, "e" => 1, "i" => 1, "o" => 0, "u" => 2]

/**
 * ============================================
 * PUZZLE 3: Shopping Cart Calculator
 * ============================================
 * 
 * Calculate the total price of items in a shopping cart with discounts.
 * 
 * RULES:
 * - Each item has a price and quantity
 * - If total quantity of all items >= 10, apply 10% discount
 * - If total price (before discount) >= $100, apply additional 5% discount
 * - Discounts are cumulative (both can apply)
 * - Round final price to 2 decimal places
 * 
 * @param array $cart - Format: [["name" => "Item", "price" => 10.50, "qty" => 2], ...]
 * @return float - Total price after discounts
 */
function calculateCartTotal($cart)
{
    $totalPrice = 0;
    $totalQuantity = 0;
    
    // Menghitung Total
    foreach ($cart as $item) {
        $totalPrice += $item["price"] * $item["qty"];
        $totalQuantity += $item["qty"];
    }
    
    // Tambah diskon 10% jika qty >= 10
    if ($totalQuantity >= 10) {
        $totalPrice = $totalPrice * 0.90;
    }
    
    // Tambah diskon 5% jika total >= $100
    // Note: Cek jumlah dulu sebelum diskon qty
    $originalTotal = 0;
    foreach ($cart as $item) {
        $originalTotal += $item["price"] * $item["qty"];
    }
    
    if ($originalTotal >= 100) {
        $totalPrice = $totalPrice * 0.95;
    }
    
    return round($totalPrice, 2);
}

// TEST CASES
echo "- PUZZLE 3 - <br>";
$cart1 = [
    ["name" => "Apple", "price" => 1.50, "qty" => 5],
    ["name" => "Banana", "price" => 0.75, "qty" => 3]
];
echo "Cart 1 Total: $" . calculateCartTotal($cart1) . "<br>";
// Expected: $9.75 (no discounts: qty=8, total=$9.75)

$cart2 = [
    ["name" => "Laptop", "price" => 80.00, "qty" => 2],
    ["name" => "Mouse", "price" => 25.00, "qty" => 1]
];
echo "Cart 2 Total: $" . calculateCartTotal($cart2) . "<br>";
// Expected: $176.63 (5% discount only: qty=3, total=$185>$100, 185*0.95=175.75)

$cart3 = [
    ["name" => "Book", "price" => 15.00, "qty" => 10]
];
echo "Cart 3 Total: $" . calculateCartTotal($cart3) . "<br>";
// Expected: $128.25 (both discounts: qty=10, total=$150, 150*0.90*0.95=128.25)