<?php
$config = require('config.php');
$db = new Database($config['database']);

$heading = "Notes";


$notes = $db->query("select * from notes where id = 2")->fetch(PDO::FETCH_ASSOC);


require "views/note.view.php";
