<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Grade Ranking</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      background: #f0faf4;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 40px 16px;
    }

    .wrapper { width: 100%; max-width: 400px; }

    .deco {
      position: fixed;
      border-radius: 50%;
      opacity: 0.15;
      z-index: 0;
    }
    .deco1 { width: 200px; height: 200px; background: #2ecc71; top: -50px; right: -60px; }
    .deco2 { width: 130px; height: 130px; background: #f39c12; bottom: 60px; left: -40px; }
    .deco3 { width: 70px; height: 70px; background: #2ecc71; top: 200px; left: 30px; }

    .tri {
      position: fixed;
      width: 0; height: 0;
      opacity: 0.12;
      z-index: 0;
      border-left: 60px solid transparent;
      border-right: 60px solid transparent;
      border-bottom: 100px solid #2ecc71;
      bottom: 100px; right: 30px;
    }

    .container {
      position: relative;
      z-index: 1;
      background: #fff;
      border-radius: 16px;
      padding: 30px 28px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.10);
    }

    .title-shape {
      background: #27ae60;
      border-radius: 12px;
      padding: 16px 20px;
      text-align: center;
      margin-bottom: 20px;
    }
    .title-shape h1 {
      font-family: 'Fredoka One', cursive;
      font-size: 1.8rem;
      color: #ffffff;
      margin: 0;
    }

    .instruction {
      font-size: 0.88rem;
      color: #555;
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-size: 0.85rem;
      color: #444;
      margin-bottom: 5px;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px 12px;
      border: 2px solid #b8eacb;
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
      outline: none;
      margin-bottom: 14px;
      transition: border 0.2s;
    }
    input:focus { border-color: #2ecc71; }

    button[type="submit"] {
      width: 100%;
      padding: 12px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      cursor: pointer;
      font-family: 'Fredoka One', cursive;
      letter-spacing: 0.5px;
      transition: background 0.2s;
    }
    button[type="submit"]:hover { background: #1e8449; }

    .result-card {
      margin-top: 22px;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      background: #eafaf2;
      border: 2px solid #a9dfbf;
    }
    .result-card.fail {
      background: #fdf3f2;
      border-color: #f5b7b1;
    }

    .sname { font-size: 1rem; color: #555; margin-bottom: 10px; }

    .grade-num {
      font-family: 'Fredoka One', cursive;
      font-size: 3.5rem;
      color: #27ae60;
      line-height: 1;
    }
    .fail .grade-num { color: #e74c3c; }

    .out-of { font-size: 0.78rem; color: #aaa; margin-bottom: 12px; }

    .badge {
      display: inline-block;
      padding: 6px 24px;
      background: #27ae60;
      color: white;
      border-radius: 20px;
      font-family: 'Fredoka One', cursive;
      font-size: 1.4rem;
      letter-spacing: 1px;
    }
    .fail .badge { background: #e74c3c; }

    .error {
      margin-top: 18px;
      background: #fff3f3;
      border-left: 4px solid #e74c3c;
      border-radius: 8px;
      padding: 12px 16px;
      color: #c0392b;
      font-size: 0.9rem;
    }

    .cat {
      text-align: center;
      margin-top: 24px;
    }
    .cat img { width: 80px; }
  </style>
</head>
<body>

<div class="deco deco1"></div>
<div class="deco deco2"></div>
<div class="deco deco3"></div>
<div class="tri"></div>

<div class="wrapper">
  <div class="container">

    <div class="title-shape">
      <h1>Grade Ranking</h1>
    </div>

    <p class="instruction">Enter your name and your grade (0–100) to see your letter rank.</p>

    <form method="POST" action="">
      <label for="sname">Student Name:</label>
      <input type="text" id="sname" name="sname" placeholder="e.g. Vice Ganda"
             value="<?php echo isset($_POST['sname']) ? htmlspecialchars($_POST['sname']) : ''; ?>">

      <label for="grade">Grade:</label>
      <input type="number" id="grade" name="grade" min="0" max="100"
             placeholder="e.g. 92"
             value="<?php echo isset($_POST['grade']) ? htmlspecialchars($_POST['grade']) : ''; ?>">

      <button type="submit" name="submit">Check Rank</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {

      $sname = isset($_POST['sname']) ? trim($_POST['sname']) : '';
      $grade = isset($_POST['grade']) ? $_POST['grade'] : '';

      // simple validation
      if ($sname === '') {
        echo '<div class="error">Please enter the student name.</div>';

      } elseif ($grade === '' || !is_numeric($grade)) {
        echo '<div class="error">Please enter a valid grade.</div>';

      } elseif ($grade < 0 || $grade > 100) {
        echo '<div class="error">Grade must be between 0 and 100.</div>';

      } else {
        $grade = intval($grade);

        // if/elseif/else to check what letter rank the grade falls under
        if ($grade >= 93) {
          $rank = "A";
        } elseif ($grade >= 90) {
          $rank = "A-";
        } elseif ($grade >= 87) {
          $rank = "B+";
        } elseif ($grade >= 83) {
          $rank = "B";
        } elseif ($grade >= 80) {
          $rank = "B-";
        } elseif ($grade >= 77) {
          $rank = "C+";
        } elseif ($grade >= 73) {
          $rank = "C";
        } elseif ($grade >= 70) {
          $rank = "C-";
        } elseif ($grade >= 67) {
          $rank = "D+";
        } elseif ($grade >= 63) {
          $rank = "D";
        } elseif ($grade >= 60) {
          $rank = "D-";
        } else {
          $rank = "F"; // below 60 is failing
        }

        // add fail class if F so the card turns red
        $failClass = ($rank == "F") ? ' fail' : '';

        echo '<div class="result-card' . $failClass . '">';
        echo '<div class="sname">' . htmlspecialchars($sname) . '</div>';
        echo '<div class="grade-num">' . $grade . '</div>';
        echo '<div class="out-of">out of 100</div>';
        echo '<span class="badge">' . $rank . '</span>';
        echo '</div>';
      }
    }
    ?>

  </div>

  <div class="cat">
    <img src="https://s3.getstickerpack.com/storage/uploads/sticker-pack/mochi-cat-animated/sticker_2.webp?e880619b04d1c3bc40d31ec638aaee0c&d=200x200" alt="cat">
  </div>

</div>

</body>
</html>
