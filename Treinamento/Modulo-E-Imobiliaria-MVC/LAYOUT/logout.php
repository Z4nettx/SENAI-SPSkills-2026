<?php

session_start();

session_unset();
session_destroy();

header('Location: index.php');
echo "Foi um prazer. Volte sempre.";
exit();