<?php

// Настройки за локалното упражнение. При нужда промени потребителя и паролата.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect("127.0.0.1", "root", "");
mysqli_set_charset($conn, "utf8mb4");
