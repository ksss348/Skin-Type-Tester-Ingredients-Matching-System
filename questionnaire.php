<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session before anything else
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include language file (check if it exists)
if (!file_exists('language.php')) {
    die('Critical error: language.php not found.');
}
include 'language.php';

// Verify $text is set
if (!isset($text) || empty($text)) {
    die('Critical error: Language array $text is not defined.');
}

// Capture answers and step from URL if present (for theme/lang switches)
if (isset($_GET['step'])) {
    $_SESSION['quiz_step'] = (int)$_GET['step'];
}
for ($i = 1; $i <= 8; $i++) {
    if (isset($_GET["q$i"])) {
        $_SESSION['quiz_answers']["q$i"] = (int)$_GET["q$i"];
    }
}

// Handle reset
if (isset($_GET['reset']) && $_GET['reset'] == 'true') {
    unset($_SESSION['username']);
    unset($_SESSION['quiz_answers']);
    unset($_SESSION['quiz_step']);
}

if (isset($_GET['name'])) {
    $_SESSION['username'] = $_GET['name'];
}

// Theme handling
$theme = isset($_GET['theme']) ? $_GET['theme'] : ($_SESSION['theme'] ?? 'light');
$_SESSION['theme'] = $theme;
$lang = $_SESSION['lang'] ?? 'en';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkinMatch · AI Skin Analysis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Your existing CSS here (copy from previous version) */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            transition: background 0.3s, color 0.2s;
        }
        html[data-theme="light"] body {
            background: linear-gradient(145deg, #fff9e6 0%, #fef3d9 100%);
            color: #3b2e24;
        }
        html[data-theme="dark"] body {
            background: linear-gradient(145deg, #1a1f2e 0%, #2a2533 100%);
            color: #eae3db;
        }

        .app-wrapper { width: 100%; max-width: 720px; }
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
            background-clip: text;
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

        .card {
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(18px);
            border-radius: 48px;
            padding: 2.5rem 2rem;
            box-shadow: 0 30px 50px -20px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,240,230,0.6);
        }
        html[data-theme="dark"] .card {
            background: rgba(25,22,35,0.6);
            border-color: #4d4055;
        }

        .step-progress {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2.5rem;
        }
        .step-bubbles { display: flex; gap: 0.5rem; }
        .bubble {
            width: 38px;
            height: 38px;
            border-radius: 38px;
            background: rgba(210,180,160,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #7a5f4b;
            border: 2px solid transparent;
            transition: 0.2s;
        }
        html[data-theme="dark"] .bubble {
            background: #3a3145;
            color: #cbb9d0;
        }
        .bubble.active {
            background: #cfa48b;
            color: white;
            border-color: white;
            box-shadow: 0 0 0 3px rgba(207,164,139,0.3);
        }
        html[data-theme="dark"] .bubble.active {
            background: #b294c0;
            color: #1a1120;
        }
        .step-counter {
            font-size: 1rem;
            font-weight: 500;
            background: rgba(255,255,255,0.4);
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            border: 1px solid rgba(255,215,180,0.6);
        }
        html[data-theme="dark"] .step-counter {
            background: #342d3d;
            border-color: #6b5b78;
        }

        .step { display: none; animation: fade 0.3s; }
        .step.active { display: block; }
        @keyframes fade { from { opacity: 0.3; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .question-text {
            font-size: 1.8rem;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 2rem;
            display: block;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-bottom: 2rem;
        }
        .option-item {
            background: rgba(255,250,245,0.5);
            border: 1.5px solid rgba(200,170,150,0.5);
            border-radius: 50px;
            padding: 1.2rem 1.8rem;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: 0.2s;
        }
        html[data-theme="dark"] .option-item {
            background: #2d2838;
            border-color: #5f5368;
        }
        .option-item:hover {
            background: white;
            border-color: #b88d72;
            transform: scale(1.01);
        }
        .option-item input[type="radio"] {
            appearance: none;
            width: 24px;
            height: 24px;
            border: 2px solid #bc9d89;
            border-radius: 50%;
            margin-right: 1.2rem;
            position: relative;
        }
        html[data-theme="dark"] .option-item input[type="radio"] {
            border-color: #b294c0;
        }
        .option-item input[type="radio"]:checked {
            border-color: #b88d72;
            background: #b88d72;
            box-shadow: inset 0 0 0 5px white;
        }
        html[data-theme="dark"] .option-item input[type="radio"]:checked {
            border-color: #cfa48b;
            background: #cfa48b;
        }
        .option-item span {
            font-size: 1.15rem;
            font-weight: 500;
        }

        .nav-btns {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn {
            flex: 1;
            padding: 1.2rem;
            border: none;
            border-radius: 60px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.2s;
            background: white;
            color: #5e4b3c;
            border: 1px solid #e3cdbc;
        }
        html[data-theme="dark"] .btn {
            background: #332e40;
            color: #e3d7e6;
            border-color: #655673;
        }
        .btn-primary {
            background: #cfa48b;
            color: white;
            border: none;
            box-shadow: 0 12px 24px -12px #cfa48b;
        }
        html[data-theme="dark"] .btn-primary {
            background: #9f86b0;
            color: #0e0b16;
            box-shadow: 0 12px 24px -12px #9f86b0;
        }
        .btn-primary:hover {
            background: #b88d72;
            transform: translateY(-2px);
        }
        .btn-prev:hover {
            background: #f2e2d6;
        }

        .name-input {
            width: 100%;
            padding: 1.3rem 2rem;
            font-size: 1.2rem;
            border: 2px solid #edd5c2;
            border-radius: 60px;
            background: rgba(255,255,255,0.6);
            margin-bottom: 2rem;
            outline: none;
        }
        html[data-theme="dark"] .name-input {
            background: #312b3b;
            border-color: #665a70;
            color: #f0e6f0;
        }
        .name-input:focus {
            border-color: #cfa48b;
            box-shadow: 0 0 0 4px rgba(207,164,139,0.25);
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">🧪</div>
                <span class="logo-text">SkinMatch<span style="font-weight:400; background:none; -webkit-text-fill-color:currentColor; color:#9f8a7a;">·AI</span></span>
            </div>
            <div class="action-buttons">
                <!-- Theme toggle with state preservation -->
                <a href="#" class="icon-btn" id="themeToggle" title="Toggle theme">
                    <i class="fas fa-<?= $theme == 'light' ? 'moon' : 'sun' ?>"></i>
                </a>
                <!-- Language toggle with state preservation -->
                <a href="#" class="icon-btn" id="langToggle" title="Switch language">
                    <i class="fas fa-globe"></i>
                </a>
            </div>
        </div>

        <div class="card">
            <div class="step-progress">
                <div class="step-bubbles" id="stepBubbles"></div>
                <span class="step-counter" id="stepCounter">1/9</span>
            </div>

            <form id="skinForm" action="analysis.php" method="POST" autocomplete="off" onsubmit="return validateFinalStep()">
                <!-- Step 0: Name -->
                <div class="step active">
                    <span class="question-text"><?= htmlspecialchars($text['name_label']) ?></span>
                    <input type="text" name="username" id="username" class="name-input" value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" placeholder="e.g. Sophia" required>
                    <div class="nav-btns">
                        <button type="button" class="btn btn-primary" onclick="nextStep()">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Steps 1-8 -->
                <?php foreach ($text['questions'] as $num => $q): ?>
                <div class="step">
                    <span class="question-text"><?= $num ?>. <?= htmlspecialchars($q[0]) ?></span>
                    <div class="options">
                        <?php for ($i = 1; $i <= 4; $i++): 
                            $saved_val = $_SESSION['quiz_answers']["q$num"] ?? '';
                            $is_checked = ($saved_val == $i) ? 'checked' : '';
                        ?>
                        <label class="option-item">
                            <input type="radio" name="q<?= $num ?>" value="<?= $i ?>" onclick="handleOptionClick()" <?= $is_checked ?>>
                            <span><?= htmlspecialchars(($lang == 'en') ? $q[$i] : $q[$i+4]) ?></span>
                        </label>
                        <?php endfor; ?>
                    </div>
                    <div class="nav-btns">
                        <button type="button" class="btn btn-prev" onclick="prevStep()"><i class="fas fa-arrow-left"></i> Back</button>
                        <?php if($num < 8): ?>
                            <button type="button" class="btn btn-primary" onclick="nextStep()">Next <i class="fas fa-arrow-right"></i></button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary">Finish <i class="fas fa-check"></i></button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </form>
        </div>
    </div>

    <script>
        // Ensure currentStep is defined
        let currentStep = <?= (int)($_SESSION['quiz_step'] ?? 0) ?>;
        const steps = document.querySelectorAll(".step");
        const bubbleContainer = document.getElementById("stepBubbles");
        const stepCounter = document.getElementById("stepCounter");

        function updateProgress() {
            let bubblesHtml = '';
            for (let i = 0; i < steps.length; i++) {
                bubblesHtml += `<span class="bubble ${i === currentStep ? 'active' : ''}">${i+1}</span>`;
            }
            bubbleContainer.innerHTML = bubblesHtml;
            stepCounter.innerText = `${currentStep+1}/${steps.length}`;
        }

        function showStep(n) {
            if (n < 0 || n >= steps.length) return;
            steps.forEach(s => s.classList.remove("active"));
            steps[n].classList.add("active");
            currentStep = n;
            updateProgress();
        }

        function nextStep() {
            if (currentStep === 0) {
                const nameInput = document.getElementById("username").value.trim();
                if (nameInput === "") {
                    alert("<?= addslashes($lang=='en' ? 'Please enter your name' : 'နာမည်ထည့်ပါ') ?>");
                    return;
                }
            } else {
                const currentOptions = steps[currentStep].querySelectorAll('input[type="radio"]');
                let checked = false;
                currentOptions.forEach(opt => { if(opt.checked) checked = true; });
                if (!checked) {
                    alert("<?= addslashes($lang=='en' ? 'Please select an answer' : 'အဖြေရွေးပါ') ?>");
                    return;
                }
            }
            if (currentStep < steps.length - 1) {
                showStep(currentStep + 1);
            }
        }

        function prevStep() {
            if (currentStep > 0) showStep(currentStep - 1);
        }

        function handleOptionClick() {
            setTimeout(() => { if (currentStep < steps.length - 1) nextStep(); }, 180);
        }

        function validateFinalStep() {
            if (currentStep !== steps.length - 1) return true;
            const lastOptions = steps[currentStep].querySelectorAll('input[type="radio"]');
            let checked = false;
            lastOptions.forEach(opt => { if(opt.checked) checked = true; });
            if (!checked) {
                alert("<?= addslashes($lang=='en' ? 'Please answer the final question' : 'နောက်ဆုံးမေးခွန်းအတွက် အဖြေရွေးပါ') ?>");
                return false;
            }
            return true;
        }

        // Enter key on name field
        document.getElementById('username').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
            e.preventDefault(); // Enter ခေါက်ရင် ဘာမှမလုပ်အောင် တားဆီးပေးခြင်း
            return false;
        }
    });

        // Global Enter key handler
        document.getElementById("skinForm")?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (currentStep === 0) {
                    nextStep();
                } else if (currentStep < steps.length - 1) {
                    nextStep();
                } else {
                    if (validateFinalStep()) {
                        document.getElementById("skinForm").submit();
                    }
                }
                return false;
            }
        });

        // State preservation for theme/lang
        function buildStateUrl(baseUrl, newLang, newTheme) {
            let url = baseUrl + '?';
            let params = [];
            if (newLang) params.push('lang=' + newLang);
            if (newTheme) params.push('theme=' + newTheme);
            params.push('step=' + currentStep);
            for (let i = 1; i <= 8; i++) {
                let radios = document.getElementsByName('q' + i);
                let selected = null;
                for (let r of radios) {
                    if (r.checked) {
                        selected = r.value;
                        break;
                    }
                }
                if (selected) {
                    params.push('q' + i + '=' + selected);
                }
            }
            let name = document.getElementById('username')?.value.trim() || '';
            if (name) {
                params.push('name=' + encodeURIComponent(name));
            }
            return url + params.join('&');
        }

        document.getElementById('themeToggle')?.addEventListener('click', function(e) {
            e.preventDefault();
            let newTheme = '<?= $theme == 'light' ? 'dark' : 'light' ?>';
            window.location.href = buildStateUrl(window.location.pathname, null, newTheme);
        });

        document.getElementById('langToggle')?.addEventListener('click', function(e) {
            e.preventDefault();
            let newLang = '<?= $lang == 'en' ? 'mm' : 'en' ?>';
            window.location.href = buildStateUrl(window.location.pathname, newLang, null);
        });

        // Initialize
        showStep(currentStep);
    </script>
</body>
</html>