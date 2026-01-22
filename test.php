<?php
// page title
$title = "💜 BTS 💜";

// members
$members = array("RM", "Jin", "Suga", "J-Hope", "Jimin", "V", "JungKook", "RM", "Jimin");

// SHORT lyric/quotes lines
$quotes = array(
    "You’ve got your own voice — don’t lose it.",
    "Even if I fall, I still believe myself.",
    "The dawn right before sunrise is the darkest.",
    "Hope is something you create.",
    "I’m learning how to love myself.",
    "Sometimes silence says everything.",
    "I won’t run away anymore.",
    "Haters gon' hate, players gon' play, Live a life.",
    "If you can't fly, then run."
);

// vibe
$emoji = "💜 ✨ 💜 ✨ 💜 ✨ 💜 ✨ 💜 ✨ 💜 ✨ 💜 ✨ 💜";
?>

<!DOCTYPE html>
<html>
<head>
    <title>BTS Core</title>

    <!-- favicon -->
    <link rel="icon" href="/php-practice/test_imgs/bt21.webp?v=123">

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #1a0626, #4b1366, #1a0626);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial;
        }

        .card {
            background: rgba(255,255,255,0.08);
            padding: 32px;
            width: 444px;
            border-radius: 24px;
            box-shadow: 0 0 45px rgba(190, 100, 255, 0.6);
            color: white;
        }

        h1 {
            text-align: center;
            margin: 0;
            letter-spacing: 1px;
        }

        .emoji {
            text-align: center;
            margin-bottom: 12px;
        }

        .line {
            margin: 20px 0;
            padding-left: 14px;
            border-left: 3px solid #d9a5ff;
        }

        .line span {
            font-weight: bold;
            color: #e7c6ff;
            font-size: 14px;
        }

        .line p {
            margin: 6px 0 0;
            font-size: 15px;
            color: #f4ecff;
        }
    </style>
</head>

<body>

<!-- background music -->
<audio autoplay loop muted>
    <source src="/php-practice/test_music/bts.mp3" type="audio/mpeg">
</audio>

<div class="card">

<!--    <div class="emoji"><?php echo $emoji; ?></div>             -->

    <br> <!-- Line-breaker -->

    <h1><?php echo $title; ?></h1>

    <br> <!-- Line-breaker -->

    <?php
    // loop through members + lyrics/quotes
    for ($m = 0; $m < count($members); $m++) {
        echo "<div class='line'>";

        // member name
        echo "<span>" . $members[$m] . "</span>";

        // lyric/quote line
        echo "<p>“" . $quotes[$m] . "”</p>";

        echo "</div>";
    }
    ?>

</div>

</body>
</html>
