<?php
session_start();
session_unset();
session_destroy();

header('Location: ../index.html');
exit();

?>
<!-- cleaned duplicate block; logout redirects to project index -->
