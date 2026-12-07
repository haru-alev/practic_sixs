<?php
$dataFile = __DIR__ . '/votes.json';
$options = ['bat' => 'летучая мышь', 'silverfish' => 'аксолотль', 'cat' => 'котик'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['choice'])) {
    $choice = $_POST['choice'];
    
    if (array_key_exists($choice, $options)) {
        $data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : ['votes' => []];
        if (!isset($data['votes'])) $data['votes'] = [];
        
        $data['votes'][$choice] = ($data['votes'][$choice] ?? 0) + 1;
        
        file_put_contents($dataFile, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
        
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : ['votes' => []];
$votes = $data['votes'] ?? [];
$total = array_sum($votes);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>maincraft</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Space+Grotesk:wght@400;700&family=Unbounded:wght@900&display=swap" rel="stylesheet">
</head>
<body>

    <div class="page-wrapper">
        <header class="hero-section">
            <div class="scribble scribble-1">твой голос</div>
            <h1 class="main-title">MAIN<br>ОПРОС</h1>
            <div class="title-badge">Minecraft Edition</div>
            <div class="scribble scribble-2">выбери лучшего!</div>
        </header>

        <section class="poll-section">
            <div class="starburst">САМЫЙ<br>КРАСИВЫЙ?</div>
            
            <div class="question-box">
                <div class="question-label">Вопрос дня:</div>
                <h2 class="question-title">Какой моб в Minecraft<br>самый красивый?</h2>
            </div>

            <form action="" method="POST">
                <div class="options-grid">
                    <label class="brutal-radio">
                        <input type="radio" name="choice" value="bat" required>
                        <div class="radio-card">
                            <div class="radio-img" style="background-image: url('bat.jpg');"></div>
                            <div class="radio-info">
                                <span class="radio-name">летучая мышь</span>
                                <div class="tag purple-tag">*</div>
                            </div>
                        </div>
                    </label>

                    <label class="brutal-radio">
                        <input type="radio" name="choice" value="silverfish" required>
                        <div class="radio-card">
                            <div class="radio-img" style="background-image: url('aksolt.jpg');"></div>
                            <div class="radio-info">
                                <span class="radio-name">аксолотль</span>
                                <div class="tag pink-tag">*</div>
                            </div>
                        </div>
                    </label>

                    <label class="brutal-radio">
                        <input type="radio" name="choice" value="cat" required>
                        <div class="radio-card">
                            <div class="radio-img" style="background-image: url('cat.jpg');"></div>
                            <div class="radio-info">
                                <span class="radio-name">котик</span>
                                <div class="tag green-tag">*</div>
                            </div>
                        </div>
                    </label>
                </div>

                <button type="submit" class="brutal-btn">
                    <span>ЗАПИСАТЬ ГОЛОС</span>
                    <span>→</span>
                </button>
            </form>
        </section>
    </div>

    <div class="page-wrapper">
        <header class="hero-section">
            <div class="scribble scribble-1">результаты</div>
            <h1 class="main-title">ИТОГИ</h1>
            <div class="title-badge">Minecraft Edition</div>
            <div class="scribble scribble-2">всего: <?= $total ?></div>
        </header>

        <section class="poll-section">
            <div class="question-box">
                <div class="question-label">Статистика:</div>
                <h2 class="question-title">Какой моб в Minecraft<br>самый красивый?</h2>
            </div>

            <?php foreach ($options as $key => $label): ?>
                <?php 
                    $count = $votes[$key] ?? 0; 
                    $percent = $total > 0 ? round($count / $total * 100, 1) : 0;
                ?>
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; color: var(--white); font-weight: bold; margin-bottom: 5px;">
                        <span><?= e($label) ?></span>
                        <span><?= $count ?> (<?= $percent ?>%)</span>
                    </div>
                    <div style="height: 25px; background: #333; border: 2px solid var(--white);">
                        <div style="height: 100%; width: <?= $percent ?>%; background: var(--pink);"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

</body>
</html>