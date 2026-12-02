<?php
// ---------- Business data (from the Group 6 proposal) ----------
$price    = 30;
$capital  = 500;
$expenses = ['Materials / Ingredients' => 350, 'Packaging' => 40, 'Marketing' => 20];
$sales    = 600;
$totalExp = array_sum($expenses);
$profit   = $sales - $totalExp;
$breakEven = (int) ceil($totalExp / $price);   // pizzas needed to cover expenses
$target    = (int) ($sales / $price);          // pizzas behind the ₱600 sales goal
$team = ['Renz Marvin Osinsao', 'Alexis Jay Manangan', 'Marian Allison Baluyo', 'Aaron John Villarin'];
$marketing = [
    ['📱', 'Social media', 'Photos and short posts that make people hungry.'],
    ['🗣️', 'Word of mouth', 'Classmates and coworkers tell each other.'],
    ['💯', 'Discounts and promos', 'Small deals that bring people back.'],
    ['🤤', 'Attractive presentation', 'Neat packaging that looks good on camera.'],
];
$reasons = [
    'Affordable' => 'Budget-friendly for students and other customers.',
    'Practical' => 'Perfect for quick snacks.',
    'Profitable' => 'Has potential to generate income.',
    'Easy to manage' => 'Simple ingredients and preparation.',
    'Meets customer needs' => 'Satisfies pizza cravings at a lower price.',
];
function peso($n) { return '₱' . number_format($n); }

// ---------- Pre-order handler (AJAX POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $name    = trim(strip_tags($_POST['name'] ?? ''));
    $contact = trim(strip_tags($_POST['contact'] ?? ''));
    $qty     = (int) ($_POST['qty'] ?? 0);
    $note    = trim(strip_tags($_POST['note'] ?? ''));
    if ($name === '' || $contact === '' || $qty < 1 || $qty > 50) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please enter your name, a contact number or email, and 1 to 50 pizzas.']);
        exit;
    }
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $row = [date('Y-m-d H:i:s'), $name, $contact, $qty, $qty * $price, $note];
    $fh  = @fopen($dir . '/orders.csv', 'a');
    if (!$fh) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'We could not save your order. Check that the data folder is writable.']);
        exit;
    }
    flock($fh, LOCK_EX); fputcsv($fh, $row); flock($fh, LOCK_UN); fclose($fh);
    echo json_encode(['ok' => true, 'message' => 'Thanks, ' . htmlspecialchars($name) . '! We saved your pre-order of ' . $qty . ' mini-pizza' . ($qty > 1 ? 's' : '') . ' (' . peso($qty * $price) . ').']);
    exit;
}

// Pepperoni positions for the hero pizza (x%, y%, size%)
$pepperoni = [[30,26,15],[58,18,13],[44,46,16],[22,56,14],[64,50,13],[40,72,14],[66,72,11]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pizza Bytes – Small pizza, big satisfaction</title>
<meta name="description" content="Pizza Bytes sells affordable mini-pizzas for <?= peso($price) ?> each. Little bites, big flavor.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="top">
  <a class="logo" href="#top">Pizza Bytes</a>
  <nav aria-label="Main">
    <a href="#why">Why us</a>
    <a href="#menu">Menu</a>
    <a href="#numbers">Numbers</a>
    <a class="btn small" href="#order">Pre-order</a>
  </nav>
</header>

<main id="top">
  <section class="hero">
    <div class="hero-copy">
      <h1>Small pizza,<br>big satisfaction.</h1>
      <p class="lead">Mini-pizzas for people who want pizza without spending much. Just <strong><?= peso($price) ?></strong> each.</p>
      <a class="btn" href="#order">Pre-order a mini-pizza</a>
    </div>
    <div class="pizza-wrap" aria-hidden="true">
      <div class="pizza">
        <?php foreach ($pepperoni as [$x, $y, $s]): ?>
          <span style="left:<?= $x ?>%;top:<?= $y ?>%;width:<?= $s ?>%"></span>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="why" class="band">
    <div class="wrap two">
      <div>
        <h2>Regular pizza costs too much for a student budget.</h2>
        <p>A full-sized pizza is hard to justify when you only want a snack. Pizza Bytes offers a smaller, more affordable alternative that is affordable, useful, convenient and accessible.</p>
      </div>
      <div>
        <h3>Who we serve</h3>
        <ul class="chips">
          <li>Students</li><li>Teachers</li><li>Employees</li><li>Residents in the community</li>
        </ul>
      </div>
    </div>
  </section>

  <section id="menu" class="wrap menu">
    <div class="price-tag">
      <span class="amount"><?= peso($price) ?></span>
      <span>per mini-pizza</span>
    </div>
    <div>
      <h2>Byte-sized pizzas with delicious flavors at a budget-friendly price.</h2>
      <p class="lead">Little bites. Big flavor.</p>
      <h3>How we get the word out</h3>
      <ul class="marketing">
        <?php foreach ($marketing as [$icon, $title, $text]): ?>
          <li><span class="icon" aria-hidden="true"><?= $icon ?></span><div><strong><?= htmlspecialchars($title) ?></strong><br><?= htmlspecialchars($text) ?></div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section id="numbers" class="band">
    <div class="wrap two">
      <div>
        <h2>The numbers behind the plan</h2>
        <p>Profit = Sales − Expenses, so <?= peso($sales) ?> − <?= peso($totalExp) ?> = <strong><?= peso($profit) ?></strong>.</p>
        <p>At <?= peso($price) ?> each, selling <?= $breakEven ?> mini-pizzas covers our expenses, and <?= $target ?> reaches the <?= peso($sales) ?> sales goal.</p>
      </div>
      <table class="ledger">
        <caption class="sr">Start-up costs and expected profit</caption>
        <tbody>
          <tr><th scope="row">Capital</th><td><?= peso($capital) ?></td></tr>
          <?php foreach ($expenses as $label => $amt): ?>
            <tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= peso($amt) ?></td></tr>
          <?php endforeach; ?>
          <tr class="sum"><th scope="row">Total expenses</th><td><?= peso($totalExp) ?></td></tr>
          <tr class="gain"><th scope="row">Expected sales</th><td><?= peso($sales) ?></td></tr>
          <tr class="gain strong"><th scope="row">Expected profit</th><td><?= peso($profit) ?></td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="wrap reasons">
    <h2>Why buy from Pizza Bytes?</h2>
    <dl>
      <?php foreach ($reasons as $k => $v): ?>
        <div><dt><?= htmlspecialchars($k) ?></dt><dd><?= htmlspecialchars($v) ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <blockquote>“To provide delicious, affordable, and quality BYTE-sized pizzas that satisfy our customers’ cravings without spending too much money.”</blockquote>
  </section>

  <section id="order" class="band order">
    <div class="wrap two">
      <div>
        <h2>Pre-order your mini-pizza</h2>
        <p>Tell us how many you want and how to reach you. We will confirm your order.</p>
      </div>
      <form id="orderForm" novalidate>
        <label>Your name<input name="name" required autocomplete="name"></label>
        <label>Phone number or email<input name="contact" required autocomplete="email"></label>
        <label>Number of mini-pizzas
          <span class="stepper">
            <button type="button" id="minus" aria-label="One less">−</button>
            <input name="qty" id="qty" type="number" min="1" max="50" value="1" inputmode="numeric">
            <button type="button" id="plus" aria-label="One more">+</button>
          </span>
        </label>
        <label>Note (optional)<textarea name="note" rows="2"></textarea></label>
        <p class="total">Total: <strong id="total" data-price="<?= $price ?>"><?= peso($price) ?></strong></p>
        <button class="btn" type="submit">Send pre-order</button>
        <p id="msg" role="status" aria-live="polite"></p>
      </form>
    </div>
  </section>
</main>

<footer>
  <p><strong>Pizza Bytes</strong> · Group 6</p>
  <p><?= htmlspecialchars(implode(', ', $team)) ?></p>
  <p>© <?= date('Y') ?> Pizza Bytes. Thank you!</p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
