<?php

$name        = htmlspecialchars($_POST['name'] ?? '');
$email       = htmlspecialchars($_POST['email'] ?? '');
$phone       = htmlspecialchars($_POST['phone'] ?? '');
$address     = htmlspecialchars($_POST['address'] ?? '');
$position    = htmlspecialchars($_POST['position'] ?? '');
$summary     = nl2br(htmlspecialchars($_POST['summary'] ?? ''));
$school      = htmlspecialchars($_POST['school'] ?? '');
$edu_start   = htmlspecialchars($_POST['edu_start'] ?? '');
$edu_end     = htmlspecialchars($_POST['edu_end'] ?? '');
$edu_details = nl2br(htmlspecialchars($_POST['edu_details'] ?? ''));
$company     = htmlspecialchars($_POST['company'] ?? '');
$exp_start   = htmlspecialchars($_POST['exp_start'] ?? '');
$exp_end     = htmlspecialchars($_POST['exp_end'] ?? '');
$exp_details = nl2br(htmlspecialchars($_POST['exp_details'] ?? ''));
$skills      = nl2br(htmlspecialchars($_POST['skills'] ?? ''));


$profilePicture = '';
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
    $newName = "profile_" . time() . "." . $ext;
    $dest = $uploadDir . $newName;
    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $dest)) {
        $profilePicture = $dest;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $name; ?> - Resume</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');
        body { background: #134367; font-family: 'Inter', sans-serif; margin: 0; padding: 30px 0; }
        .cv-page { 
            width: 160mm; height: 230mm; background: white; margin: 0 auto; 
            display: flex; box-shadow: 0 0 20px rgba(0,0,0,0.5); 
        }
        .sidebar { width: 30%; background: #304363; color: white; padding: 40px 30px; }
        .main { width: 70%; padding: 40px 50px; color: #144385; }
        
        .profile-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #334155; margin-bottom: 20px; }
        
        h1 { margin: 0; font-size: 28px; text-transform: uppercase; color: #1e293b; }
        .job-title { font-size: 18px; color: #2563eb; font-weight: 700; margin-bottom: 30px; }
        
        h3 { border-bottom: 2px solid #233a59; padding-bottom: 8px; margin-top: 30px; font-size: 16px; color: #1e293b; }
        .sidebar h3 { color: #276099; border-color: #0b121e; }
        
        .section-content { font-size: 13px; line-height: 1.6; margin-top: 10px; }
        .contact-item { margin-bottom: 15px; font-size: 13px; }
        .date { font-size: 12px; color: #64748b; font-weight: 700; }
        
        @media print {
            body { background: none; padding: 0; }
            .cv-page { box-shadow: none; margin: 0; }
            .no-print { display: none; }
        }
        .no-print { text-align: center; margin-bottom: 20px; }
        .btn-print { background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Download / Print PDF</button>
    </div>

    <div class="cv-page">
        <div class="sidebar">
            <?php if($profilePicture): ?>
                <img src="<?php echo $profilePicture; ?>" class="profile-img">
            <?php endif; ?>
            
            <h3>CONTACT</h3>
            <div class="contact-item"><strong>Phone</strong><br><?php echo $phone; ?></div>
            <div class="contact-item"><strong>Email</strong><br><?php echo $email; ?></div>
            <div class="contact-item"><strong>Address</strong><br><?php echo $address; ?></div>
            
            <h3>SKILLS</h3>
            <div class="section-content"><?php echo $skills; ?></div>
        </div>

        <div class="main">
            <h1><?php echo $name; ?></h1>
            <div class="job-title"><?php echo $position; ?></div>
            
            <h3>PROFILE SUMMARY</h3>
            <div class="section-content"><?php echo $summary; ?></div>
            
            <h3>WORK EXPERIENCE</h3>
            <div class="section-content">
                <p><strong><?php echo $company; ?></strong></p>
                <div class="date"><?php echo $exp_start; ?> — <?php echo $exp_end; ?></div>
                <p><?php echo $exp_details; ?></p>
            </div>
            
            <h3>EDUCATION</h3>
            <div class="section-content">
                <p><strong><?php echo $school; ?></strong></p>
                <div class="date"><?php echo $edu_start; ?> — <?php echo $edu_end; ?></div>
                <p><?php echo $edu_details; ?></p>
            </div>
            
            <h3>REFERENCES</h3>
            <div class="section-content">Available upon request.</div>
        </div>
    </div>
</body>
</html>