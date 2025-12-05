<?php
$config = require('config.php');
$db = new Database($config['database']);

$heading = "Notes";

$notes = $db->query("select * from notes where user_id = 2")->fetchAll(PDO::FETCH_ASSOC);


require "views/notes.view.php";
