<?php
// analysis.php - Fixed with reliable fallback for both skin type and ingredients
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Inputs
    $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : 'Guest';
    $q4_value = isset($_POST["q4"]) ? (int)$_POST["q4"] : 0;
    
    $total_score = 0;
    for ($i = 1; $i <= 8; $i++) {
        if (isset($_POST["q$i"])) {
            $total_score += (int)$_POST["q$i"];
        }
    }

    // --- PROLOG INTEGRATION (with fallback) ---
    $skin_type = "Normal Skin"; // default
    $ingredients_array = [];

    // Try Prolog first
    $swipl_path = '"C:\Program Files\swipl\bin\swipl.exe"'; 
    $logic_file = '"' . __DIR__ . '\logic.pl"'; 
    
    // 1. Skin Type from Prolog
    $prolog_skin_cmd = "$swipl_path -q -l $logic_file -g \"determine_skin_type($q4_value, $total_score, _, Type), write(Type), halt.\"";
    $prolog_output = exec($prolog_skin_cmd, $output_lines, $return_var);
    $prolog_skin = trim($prolog_output, "\"' \n\r\t");
    
    if (!empty($prolog_skin) && in_array($prolog_skin, ['Dry Skin','Normal Skin','Combination Skin','Oily Skin','Sensitive Skin'])) {
        $skin_type = $prolog_skin;
    } else {
        // Fallback PHP logic
        if ($q4_value == 4) {
            $skin_type = "Sensitive Skin";
        } elseif ($total_score <= 13) {
            $skin_type = "Dry Skin";
        } elseif ($total_score <= 20) {
            $skin_type = "Normal Skin";
        } elseif ($total_score <= 27) {
            $skin_type = "Combination Skin";
        } else {
            $skin_type = "Oily Skin";
        }
    }

    // 2. Ingredients from Prolog
    $prolog_ing_cmd = "$swipl_path -q -l $logic_file -g \"get_recommendations('$skin_type', List), write(List), halt.\"";
    $ingredients_raw = exec($prolog_ing_cmd, $ing_lines, $ing_return);
    
    if (!empty($ingredients_raw) && $ingredients_raw != '[]') {
        $clean = trim($ingredients_raw, "[]");
        $clean = str_replace("'", "", $clean);
        $ingredients_array = array_map('trim', explode(',', $clean));
        $ingredients_array = array_filter($ingredients_array);
    } 
    
    // Always ensure we have at least the fallback ingredients
    if (empty($ingredients_array)) {
        // Fallback ingredient lists per skin type
        $ingredient_db = [
            'Dry Skin' => ['Hyaluronic Acid', 'Ceramides', 'Glycerin', 'Squalane'],
            'Oily Skin' => ['Salicylic Acid (BHA)', 'Niacinamide', 'Kaolin Clay', 'Tea Tree Oil'],
            'Combination Skin' => ['Hyaluronic Acid', 'Niacinamide', 'Witch Hazel', 'Rosehip Oil'],
            'Normal Skin' => ['Vitamin C', 'Peptides', 'Retinol', 'Vitamin E'],
            'Sensitive Skin' => ['Centella Asiatica (Cica)', 'Aloe Vera', 'Panthenol (Vitamin B5)', 'Allantoin']
        ];
        $ingredients_array = $ingredient_db[$skin_type] ?? [];
    }

    // Store in session
    $_SESSION['skin_type'] = $skin_type;
    $_SESSION['skin_ingredients'] = array_values($ingredients_array);
    $_SESSION['username'] = $username;

    // 3. Database Save
    $sql = "INSERT INTO `users` (`username`, `skin_type`, `total_score`) 
            VALUES ('$username', '$skin_type', '$total_score')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_id'] = $conn->insert_id;
    }
    // Always redirect to result page
    header("Location: analysis_result.php");
    exit();
}
?>