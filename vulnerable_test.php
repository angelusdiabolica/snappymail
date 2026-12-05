<?php
// This is a classic Command Injection (OS Command Injection)
// Semgrep's OWASP ruleset is guaranteed to catch this.
$command = $_GET['cmd'];
system($command);
?>
