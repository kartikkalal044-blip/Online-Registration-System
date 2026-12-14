<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Invalid application reference.');
}
$stmt = $pdo->prepare('SELECT * FROM application_records WHERE id = :id');
$stmt->execute(['id'=>$id]);
$app = $stmt->fetch();
if (!$app) {
    http_response_code(404);
    exit('Application not found.');
}
$submitted = date('d M Y, h:i A', strtotime($app['submitted_at']));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Successful - <?=e($app['application_code'])?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="receipt-page">
<div class="receipt-shell">
    <div class="success-banner">
        <div class="success-icon">✓</div>
        <div><h1>Registration Successful!</h1>
        <p>Your registration has been submitted successfully. Your details have been saved.</p>
        <span class="completed-pill">Registration Completed</span></div>
    </div>

    <header class="receipt-heading">
        <div class="eyebrow">ORGANIZATION / INSTITUTION NAME</div>
        <h2>ONLINE APPLICATION / REGISTRATION FORM</h2>
        <p>Application acknowledgement copy</p>
    </header>

    <div class="reference-strip">
        <div><small>Registration ID</small><strong><?=e($app['application_code'])?></strong></div>
        <div><small>Submitted on</small><strong><?=e($submitted)?></strong></div>
    </div>

    <section class="receipt-section">
        <h3>Personal information</h3>
        <div class="detail-grid">
            <div><small>Full name</small><strong><?=e($app['full_name'])?></strong></div>
            <div><small>Date of birth</small><strong><?=e($app['date_of_birth'])?></strong></div>
            <div><small>Gender</small><strong><?=e($app['gender'])?></strong></div>
            <div><small>Father's name</small><strong><?=e($app['father_name'])?></strong></div>
            <div><small>Mother's name</small><strong><?=e($app['mother_name'])?></strong></div>
            <div><small>Nationality</small><strong><?=e($app['nationality'])?></strong></div>
        </div>
    </section>

    <section class="receipt-section">
        <h3>Contact information</h3>
        <div class="detail-grid">
            <div><small>Email address</small><strong><?=e($app['email'])?></strong></div>
            <div><small>Mobile number</small><strong><?=e($app['mobile'])?></strong></div>
            <div><small>Alternate mobile</small><strong><?=e($app['alternate_mobile'] ?: '—')?></strong></div>
            <div><small>Address</small><strong><?=e($app['address'])?></strong></div>
            <div><small>City</small><strong><?=e($app['city'])?></strong></div>
            <div><small>State</small><strong><?=e($app['state'])?></strong></div>
            <div><small>PIN code</small><strong><?=e($app['pin_code'])?></strong></div>
        </div>
    </section>

    <section class="receipt-section">
        <h3>Educational information</h3>
        <div class="detail-grid">
            <div><small>Qualification</small><strong><?=e($app['qualification'])?></strong></div>
            <div><small>Institution / college</small><strong><?=e($app['institution'])?></strong></div>
            <div><small>University / board</small><strong><?=e($app['university_board'])?></strong></div>
            <div><small>Course / branch</small><strong><?=e($app['course_branch'])?></strong></div>
            <div><small>Year of passing</small><strong><?=e($app['passing_year'])?></strong></div>
            <div><small>Percentage / CGPA</small><strong><?=e($app['percentage'])?></strong></div>
        </div>
    </section>

    <section class="receipt-section">
        <h3>Additional information</h3>
        <div class="detail-grid">
            <div><small>Application category</small><strong><?=e($app['application_category'])?></strong></div>
            <div><small>Purpose</small><strong><?=e($app['purpose'])?></strong></div>
            <div class="wide"><small>Skills / interests</small><strong><?=nl2br(e($app['skills_interests']))?></strong></div>
            <div class="wide"><small>Additional comments</small><strong><?=nl2br(e($app['additional_comments'] ?: '—'))?></strong></div>
        </div>
    </section>

    <section class="receipt-section declaration-receipt">
        <h3>Declaration</h3>
        <p>I hereby declare that the information provided above is true and correct to the best of my knowledge.</p>
        <div class="signature-grid"><div>Applicant signature<span></span></div><div>Date<span></span></div></div>
    </section>

    <p class="generated-note">This is a computer-generated application acknowledgement.</p>
    <div class="actions no-print">
        <button class="primary-btn" onclick="window.print()">Print acknowledgement</button>
        <a class="secondary-btn" href="index.php">New application</a>
    </div>
</div>
</body>
</html>
