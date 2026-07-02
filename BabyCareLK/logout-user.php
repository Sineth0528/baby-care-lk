<script>
alert("You are Log Out! Thank you!")
<?php
session_start();
session_unset();
session_destroy();
header('location: index.php');
?>
</script>


