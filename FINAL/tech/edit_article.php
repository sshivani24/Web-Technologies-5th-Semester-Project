<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid article ID.'); }
header('Location: addedit.php?id=' . $id);
exit;
?>
