<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$values = [
    'full_name'=>'', 'date_of_birth'=>'', 'gender'=>'', 'father_name'=>'',
    'mother_name'=>'', 'nationality'=>'Indian', 'email'=>'', 'mobile'=>'',
    'alternate_mobile'=>'', 'address'=>'', 'city'=>'', 'state'=>'',
    'pin_code'=>'', 'qualification'=>'', 'institution'=>'',
    'university_board'=>'', 'course_branch'=>'', 'passing_year'=>'',
    'percentage'=>'', 'application_category'=>'General', 'purpose'=>'',
    'skills_interests'=>'', 'additional_comments'=>''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim((string)($_POST[$key] ?? ''));
    }

    $required = [
        'full_name'=>'Full name', 'date_of_birth'=>'Date of birth',
        'gender'=>'Gender', 'father_name'=>"Father's name",
        'mother_name'=>"Mother's name", 'nationality'=>'Nationality',
        'email'=>'Email address', 'mobile'=>'Mobile number',
        'address'=>'Address', 'city'=>'City', 'state'=>'State',
        'pin_code'=>'PIN code', 'qualification'=>'Qualification',
        'institution'=>'Institution / college', 'university_board'=>'University / board',
        'course_branch'=>'Course / branch', 'passing_year'=>'Year of passing',
        'percentage'=>'Percentage / CGPA', 'application_category'=>'Application category',
        'purpose'=>'Purpose', 'skills_interests'=>'Skills / interests'
    ];

    foreach ($required as $key => $label) {
        if ($values[$key] === '') $errors[] = $label . ' is required.';
    }
    if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!isset($_POST['declaration'])) {
        $errors[] = 'Please accept the declaration before submitting.';
    }

    if (!$errors) {
        $code = 'APP-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $sql = "INSERT INTO application_records (
            application_code, full_name, date_of_birth, gender, father_name, mother_name,
            nationality, email, mobile, alternate_mobile, address, city, state, pin_code,
            qualification, institution, university_board, course_branch, passing_year,
            percentage, application_category, purpose, skills_interests, additional_comments,
            declaration_accepted
        ) VALUES (
            :application_code, :full_name, :date_of_birth, :gender, :father_name, :mother_name,
            :nationality, :email, :mobile, :alternate_mobile, :address, :city, :state, :pin_code,
            :qualification, :institution, :university_board, :course_branch, :passing_year,
            :percentage, :application_category, :purpose, :skills_interests, :additional_comments,
            1
        )";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_merge($values, ['application_code'=>$code]));
        $newId = (int)$pdo->lastInsertId();
        header('Location: result.php?id=' . $newId);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Form</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script defer src="assets/script.js"></script>
</head>
<body class="form-page">
<div class="page-shell">
    <header class="topline">
        <span>Registration PORTAL</span>
        <span>Registration FORM</span>
    </header>

    <section class="intro">
        <h1> REGISTRATION FORM</h1>
        <p>Complete all required details carefully before submitting.</p>
    </section>

    <?php if ($errors): ?>
    <div class="error-box" role="alert">
        <strong>Please correct the following:</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <form method="post" action="index.php" id="applicationForm">
        <section class="form-section">
            <h2>Personal information</h2>
            <div class="form-grid">
                <label>Full name *<input name="full_name" value="<?=e($values['full_name'])?>" required></label>
                <label>Date of birth *<input type="date" name="date_of_birth" value="<?=e($values['date_of_birth'])?>" required></label>
                <label>Gender *
                    <select name="gender" required><option value="">Select gender</option>
                    <?php foreach (['Male','Female','Other','Prefer not to say'] as $v): ?><option <?= $values['gender']===$v?'selected':'' ?>><?=e($v)?></option><?php endforeach; ?>
                    </select>
                </label>
                <label>Father's name *<input name="father_name" value="<?=e($values['father_name'])?>" required></label>
                <label>Mother's name *<input name="mother_name" value="<?=e($values['mother_name'])?>" required></label>
                <label>Nationality *<input name="nationality" value="<?=e($values['nationality'])?>" required></label>
            </div>
        </section>

        <section class="form-section">
            <h2>Contact information</h2>
            <div class="form-grid">
                <label>Email address *<input type="email" name="email" value="<?=e($values['email'])?>" required></label>
                <label>Mobile number *<input type="tel" name="mobile" value="<?=e($values['mobile'])?>" required></label>
                <label>Alternate mobile<input type="tel" name="alternate_mobile" value="<?=e($values['alternate_mobile'])?>"></label>
                <label class="span-2">Address *<textarea name="address" rows="2" required><?=e($values['address'])?></textarea></label>
                <label>City *<input name="city" value="<?=e($values['city'])?>" required></label>
                <label>State *<input name="state" value="<?=e($values['state'])?>" required></label>
                <label>PIN code *<input name="pin_code" value="<?=e($values['pin_code'])?>" required></label>
            </div>
        </section>

        <section class="form-section">
            <h2>Educational information</h2>
            <div class="form-grid">
                <label>Qualification *
                    <select name="qualification" required><option value="">Select qualification</option>
                    <?php foreach (['SSLC / 10th','PUC / 12th','Diploma','Undergraduate','Postgraduate','Other'] as $v): ?><option <?= $values['qualification']===$v?'selected':'' ?>><?=e($v)?></option><?php endforeach; ?>
                    </select>
                </label>
                <label>Institution / college *<input name="institution" value="<?=e($values['institution'])?>" required></label>
                <label>University / board *<input name="university_board" value="<?=e($values['university_board'])?>" required></label>
                <label>Course / branch *<input name="course_branch" value="<?=e($values['course_branch'])?>" required></label>
                <label>Year of passing *<input name="passing_year" inputmode="numeric" value="<?=e($values['passing_year'])?>" required></label>
                <label>Percentage / CGPA *<input name="percentage" value="<?=e($values['percentage'])?>" required></label>
            </div>
        </section>

        <section class="form-section">
            <h2>Additional information</h2>
            <div class="form-grid">
                <label>Application category *
                    <select name="application_category" required>
                    <?php foreach (['General','Education','Event','Membership','Workshop','Service','Other'] as $v): ?><option <?= $values['application_category']===$v?'selected':'' ?>><?=e($v)?></option><?php endforeach; ?>
                    </select>
                </label>
                <label>Purpose *<input name="purpose" value="<?=e($values['purpose'])?>" required></label>
                <label class="span-2">Skills / interests *<textarea name="skills_interests" rows="3" placeholder="Example: C, Java, Python, HTML, CSS, JavaScript..." required><?=e($values['skills_interests'])?></textarea></label>
                <label class="span-2">Additional comments<textarea name="additional_comments" rows="3"><?=e($values['additional_comments'])?></textarea></label>
            </div>
        </section>

        <section class="form-section declaration-section">
            <h2>Declaration</h2>
            <p>I hereby declare that the information provided above is true and correct to the best of my knowledge.</p>
            <label class="checkline"><input type="checkbox" name="declaration" value="1" required> I agree to the declaration.</label>
        </section>

        <div class="actions no-print">
            <button type="button" class="secondary-btn" id="printForm">Print blank / filled form</button>
            <button type="reset" class="secondary-btn">Reset form</button>
            <button type="submit" class="primary-btn" id="submitBtn">Submit application <span>→</span></button>
        </div>
    </form>
    <footer class="site-footer">Please review your details before submitting.</footer>
</div>
</body>
</html>
