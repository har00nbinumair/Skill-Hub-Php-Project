<?php 
session_start();

session_unset();
session_destroy();
header("Location: /SkillHub/online-education-website-template/login.php");