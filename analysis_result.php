<?php
// analysis_result.php - Side-by-side layout, fixed translation
include 'db_connect.php';
session_start();

// Update language/theme from GET
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'];
}

$lang = $_SESSION['lang'] ?? 'en';
$theme = $_SESSION['theme'] ?? 'light';
$user_id = $_SESSION['user_id'] ?? null;
$skin = $_SESSION['skin_type'] ?? "Normal Skin";

// Fetch tip from DB
$sql = "SELECT * FROM skincare_tips WHERE skin_type = '$skin' LIMIT 1";
$result = $conn->query($sql);
$row = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;

$display_image = $row['image_url'] ?? "normal.jpg";

// Icons per skin type
$skinIcons = [
    'Dry Skin' => '💧',
    'Oily Skin' => '✨',
    'Combination Skin' => '⚖️',
    'Normal Skin' => '🌸',
    'Sensitive Skin' => '🌿'
];
$icon = $skinIcons[$skin] ?? '🧴';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Result · SkinMatch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            transition: background 0.3s;
        }
        html[data-theme="light"] body {
            background: linear-gradient(145deg, #fff9e6 0%, #fef3d9 100%);
            color: #3b2e24;
        }
        html[data-theme="dark"] body {
            background: linear-gradient(145deg, #1a1f2e 0%, #2a2533 100%);
            color: #eae3db;
        }

        .app-wrapper { width: 100%; max-width: 1000px; }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            border: 2px solid rgba(255,215,180,0.6);
        }
        html[data-theme="dark"] .logo-icon {
            border-color: #9f8ab0;
            background: #2d2638;
        }
        .logo-text {
            background: linear-gradient(135deg, #b88d72, #9f7a5f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        html[data-theme="dark"] .logo-text {
            background: linear-gradient(135deg, #cfa48b, #b294c0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .action-buttons { display: flex; gap: 0.8rem; }
        .icon-btn {
            background: rgba(255,255,255,0.3);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,215,180,0.4);
            width: 48px;
            height: 48px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            cursor: pointer;
            transition: 0.2s;
            color: inherit;
            text-decoration: none;
        }
        html[data-theme="dark"] .icon-btn {
            background: #2e2a3a;
            border-color: #6f5e7a;
        }
        .icon-btn:hover {
            transform: scale(1.06);
            background: white;
            border-color: #b88d72;
        }

        .result-card {
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(18px);
            border-radius: 48px;
            padding: 2.5rem;
            border: 1px solid rgba(255,240,230,0.6);
            box-shadow: 0 30px 50px -20px rgba(0,0,0,0.3);
        }
        html[data-theme="dark"] .result-card {
            background: rgba(25,22,35,0.6);
            border-color: #4d4055;
        }

        .hero {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
        }
        .skin-visual {
            width: 140px;
            height: 140px;
            background: #ffede3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4.8rem;
            box-shadow: 0 20px 30px -10px #dbbca5;
            border: 4px solid white;
        }
        html[data-theme="dark"] .skin-visual {
            background: #322d40;
            border-color: #6c5d7a;
        }
        .greeting h1 {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .skin-badge {
            background: white;
            padding: 0.8rem 2rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1.4rem;
            color: #7c5f4b;
            display: inline-block;
            border: 2px solid #f5dac8;
        }
        html[data-theme="dark"] .skin-badge {
            background: #3b3147;
            color: #e7d7f0;
            border-color: #8b79a0;
        }

        /* Two-column layout */
        .columns {
            display: flex;
            gap: 2rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .column {
            flex: 1 1 250px;
            background: rgba(255,250,240,0.3);
            border-radius: 30px;
            padding: 1.8rem;
            backdrop-filter: blur(4px);
        }
        html[data-theme="dark"] .column {
            background: rgba(20,15,25,0.5);
        }
        .column-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px dashed #cfa48b;
            padding-bottom: 0.5rem;
        }
        .ingredients-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
        }
        .ing-tag {
            background: white;
            padding: 0.7rem 1.4rem;
            border-radius: 40px;
            font-weight: 500;
            color: #4f3f33;
            border: 1px solid #f0cfbb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            font-size: 1rem;
        }
        html[data-theme="dark"] .ing-tag {
            background: #332e40;
            color: #eae3db;
            border-color: #6c5b78;
        }
        .tip-box {
            line-height: 1.7;
            white-space: pre-line;
        }
        .retake-link {
            text-align: center;
            margin-top: 2rem;
        }
        .retake-btn {
            background: white;
            border: 2px solid #cfa48b;
            color: #cfa48b;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }
        html[data-theme="dark"] .retake-btn {
            background: transparent;
            border-color: #b294c0;
            color: #e2c7ff;
        }
        .retake-btn:hover {
            background: #cfa48b;
            color: white;
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">🧪</div>
                <span class="logo-text">SkinMatch · AI</span>
            </div>
            <div class="action-buttons">
                <a href="?theme=<?= $theme == 'light' ? 'dark' : 'light' ?>&lang=<?= $lang ?>" class="icon-btn">
                    <i class="fas fa-<?= $theme == 'light' ? 'moon' : 'sun' ?>"></i>
                </a>
                <a href="?lang=<?= $lang == 'en' ? 'mm' : 'en' ?>&theme=<?= $theme ?>" class="icon-btn">
                    <i class="fas fa-globe"></i>
                </a>
            </div>
        </div>

        <div class="result-card">
            <div class="hero">
                <div class="skin-visual"><?= $icon ?></div>
                <div class="greeting">
                    <h1><?= htmlspecialchars($_SESSION['username'] ?? 'Beautiful Guest') ?></h1>
                    <div class="skin-badge"><?= htmlspecialchars($skin) ?></div>
                </div>
            </div>

            <!-- Two columns: Ingredients & Tips -->
            <div class="columns">
                <!-- Left: Ingredients -->
                <div class="column">
                    <div class="column-title">
                        <i class="fas fa-flask" style="color: #cfa48b;"></i> 
                        <?= $lang=='en' ? 'Recommended ingredients' : 'အကြံပြုပစ္စည်းများ' ?>
                    </div>
                    <div class="ingredients-grid">
                        <?php 
                        if(isset($_SESSION['skin_ingredients']) && !empty($_SESSION['skin_ingredients'])) {
                            foreach($_SESSION['skin_ingredients'] as $ing) {
                                $clean_ing = htmlspecialchars(trim($ing, " '\"[]"));
                                echo "<span class='ing-tag'>✨ " . $clean_ing . "</span>";
                            }
                        } else {
                            echo "<p>".($lang=='en'?'No specific ingredients found.':'ပါဝင်ပစ္စည်းများ မရှိပါ။')."</p>";
                        }
                        ?>
                    </div>
                </div>

                <!-- Right: Expert Strategy -->
                <div class="column">
                    <div class="column-title">
                        <i class="far fa-lightbulb" style="color: #cfa48b;"></i>
                        <?= $lang=='en' ? 'Expert strategy' : 'ကျွမ်းကျင်သူ အကြံပြုချက်' ?>
                    </div>
                    <div class="tip-box">
                        <?= $lang == 'mm' ? ($row['tip_text_mm'] ?? 'အချက်အလက်မရှိပါ။') : ($row['tip_text_en'] ?? 'No tips available.') ?>
                    </div>
                </div>
            </div>

            <div class="retake-link">
                <a href="questionnaire.php?reset=true&theme=<?= $theme ?>&lang=<?= $lang ?>" class="retake-btn">
                    <i class="fas fa-redo-alt"></i> <?= $lang=='en' ? 'Retake test' : 'ပြန်စမ်းမည်' ?>
                </a>
            </div>
        </div>
    </div>
</body>
</html>