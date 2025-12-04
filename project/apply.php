<?php
mb_internal_encoding('UTF-8');
date_default_timezone_set('Australia/Sydney');

$UPLOAD_DIR = __DIR__ . '/uploads/applications';
$MAX_SIZE = 5 * 1024 * 1024;
$ALLOWED = ['pdf','doc','docx'];

if (!is_dir($UPLOAD_DIR)) {
  mkdir($UPLOAD_DIR, 0775, true);
}

function clean($v){ return trim(filter_var($v, FILTER_SANITIZE_STRING)); }

$name    = clean($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$role    = clean($_POST['role'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  exit('Invalid input');
}

// ---- file ----
function save_file($field, $required, $UPLOAD_DIR, $MAX_SIZE, $ALLOWED) {
  if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
    return $required ? exit("Missing file: $field") : null;
  }

  $f = $_FILES[$field];
  $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $ALLOWED)) exit('Invalid file type');
  if ($f['size'] > $MAX_SIZE) exit('File too large');

  $newname = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  $dest = "$UPLOAD_DIR/$newname";
  move_uploaded_file($f['tmp_name'], $dest);
  return "uploads/applications/$newname";
}

$coverPath  = save_file('cover', false, $UPLOAD_DIR, $MAX_SIZE, $ALLOWED);
$resumePath = save_file('resume', true,  $UPLOAD_DIR, $MAX_SIZE, $ALLOWED);

// ---- store DB ----
$mysqli = new mysqli('localhost', 'root', '', 'project');
if ($mysqli->connect_errno) exit('DB connect failed');
$mysqli->set_charset('utf8mb4');

$stmt = $mysqli->prepare('INSERT INTO careers_applications (name,email,role,message,cover_path,resume_path) VALUES (?,?,?,?,?,?)');
$stmt->bind_param('ssssss', $name, $email, $role, $message, $coverPath, $resumePath);
$stmt->execute();
$stmt->close();
$mysqli->close();


header('Location: applythankyou.php');
exit;
?>



        