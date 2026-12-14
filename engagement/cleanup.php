<?php
$p = new PDO("mysql:host=127.0.0.1;port=3306;dbname=royal", "root", "");
$p->exec("DELETE FROM article_posts WHERE slug IN ('xss-probe', 'xss-probe-2')");
$p->exec("UPDATE setting_website SET code = NULL, social_media = '{\"facebook\": \"https://facebook.com/royalcrown\",\"instagram\": \"https://instagram.com/royalcrown\"}'");
echo "cleaned\n";
foreach ($p->query("select id, slug, title from article_posts") as $r) { echo json_encode($r) . "\n"; }
foreach ($p->query("select id, code from setting_website") as $r) { echo json_encode($r) . "\n"; }
