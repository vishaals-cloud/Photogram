<?php

$pass=isset($_GET['pass'])? $_GET['pass']:'This is a test';
echo md5($pass);