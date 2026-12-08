<?php
session_start();
$_SESSION = []; // Kosongkan data session
session_destroy(); // Hapus session
header("Location: formlogin.php?pesan=logout");
exit;
