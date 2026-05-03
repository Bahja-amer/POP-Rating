
<?php

echo "<h2> Destroying session and logging out from the system. <h2>";


session_start();

// Clear session variable
unset($_SESSION['username']);


session_destroy();

//Redirect to login page after 2 seconds..
echo "<meta http-equiv='refresh' content='2;url=Main.php'>";
exit();
?>
