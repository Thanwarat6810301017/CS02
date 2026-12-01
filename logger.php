<?php
// logger.php - ฟังก์ชันบันทึก Application Authentication Log
function writeAuthLog($pageUrl, $username, $status, $reason) {
    $logFile = __DIR__ . '/auth_app.log';
    $timestamp = date('Y-m-d H:i:s');
    // ดึง IP จริงของเครื่องที่ส่ง Request เข้ามา
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN_IP';
    
    // จัดรูปแบบให้ครบทั้ง 6 ฟิลด์ตามเกณฑ์คะแนนข้อ 3
    $logEntry = sprintf(
        "[%s] | IP: %s | PAGE: %s | USER: %s | STATUS: %s | REASON: %s" . PHP_EOL,
        $timestamp,
        $ip,
        $pageUrl,
        $username ?: 'EMPTY',
        $status, // 'SUCCESS' หรือ 'FAILED'
        $reason
    );
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}
?>