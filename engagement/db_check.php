<?php
$p = new PDO("mysql:host=127.0.0.1;port=3306;dbname=royal", "root", "");
echo "USERS\n";
foreach ($p->query("select id, email, level from users") as $r) { echo json_encode($r) . "\n"; }
echo "ARTICLES\n";
foreach ($p->query("select id, slug, title, status from article_posts") as $r) { echo json_encode($r) . "\n"; }
echo "SETTING\n";
foreach ($p->query("select id, code from setting_website") as $r) { echo json_encode($r) . "\n"; }
