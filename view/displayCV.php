<?php
function get_array_data($key)
{
    return isset($_POST[$key]) && is_array($_POST[$key]) ? $_POST[$key] : [];
}

$fullname = $_POST['fullname'] ?? 'Name not provided';
$professional_title = $_POST['professional_title'] ?? '';
$email = $_POST['email'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$portfolio = $_POST['portfolio'] ?? '';
$address = $_POST['address'] ?? '';
$profile_profile = $_POST['professional_profile'] ?? '';
$languages = $_POST['languages'] ?? '';

$degrees = get_array_data('degree');
$institutions = get_array_data('institution');
$grad_dates = get_array_data('grad_date');
$theses = get_array_data('thesis');

$jobs = get_array_data('job_title');
$companies = get_array_data('company');
$emp_dates = get_array_data('emp_date');
$duties = get_array_data('duties');

$hardskills = get_array_data('hard_skills');
$tools = get_array_data('tools');

$proj_titles = get_array_data('project_title');
$proj_descs = get_array_data('project_desc');
$proj_roles = get_array_data('project_role');
$proj_links = get_array_data('project_link');

$cert_names = get_array_data('cert_name');
$issuing_orgs = get_array_data('issuing_org');
$cert_dates = get_array_data('cert_date');

$positions = get_array_data('position');
$org_names = get_array_data('org_name');
$contributions = get_array_data('contribution');

$ref_names = get_array_data('ref_name');
$ref_jobs = get_array_data('ref_job');
$ref_companies = get_array_data('ref_company');
$ref_contacts = get_array_data('ref_contact');

$upload_dir = "../uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
$image_src = "https://via.placeholder.com/150";
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $file_name = "profile_" . time() . "." . pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_dir . $file_name)) {
        $image_src = $upload_dir . $file_name;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullname); ?> | CV</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/displayCV.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>

<body>

    <div class="no-print actions-bar">
        <button onclick="window.print()" class="btn-print">Save as PDF</button>
        <button onclick="window.history.back()" class="btn-back">Go Back</button>
    </div>

    <div class="cv-page">
        <header class="cv-header">
            <div class="header-left">
                <h1 class="name-heading"><?php echo htmlspecialchars($fullname); ?></h1>
                <p class="title-subheading"><?php echo htmlspecialchars($professional_title); ?></p>
                <div class="contact-grid">
                    <div class="contact-item"><span>📞</span> <?php echo htmlspecialchars($telephone); ?></div>
                    <div class="contact-item"><span>✉️</span> <?php echo htmlspecialchars($email); ?></div>
                    <div class="contact-item"><span>📍</span> <?php echo htmlspecialchars($address); ?></div>
                    <?php if ($portfolio): ?>
                        <div class="contact-item"><span>🌐</span> <a href="<?php echo htmlspecialchars($portfolio); ?>"><?php echo str_replace(['https://', 'http://'], '', $portfolio); ?></a></div>
                    <?php endif; ?>
                </div>
            </div>
            <img src="<?php echo $image_src; ?>" alt="Profile" class="profile-frame">
        </header>

        <div class="cv-grid">
            <main class="cv-main">
                <?php if ($profile_profile): ?>
                    <section class="section">
                        <h2 class="section-title">Professional Profile</h2>
                        <p class="text-block"><?php echo nl2br(htmlspecialchars($profile_profile)); ?></p>
                    </section>
                <?php endif; ?>

                <?php if (!empty($jobs[0])): ?>
                    <section class="section">
                        <h2 class="section-title">Experience</h2>
                        <?php for ($i = 0; $i < count($jobs); $i++): ?>
                            <div class="entry">
                                <div class="entry-header">
                                    <span class="bold"><?php echo htmlspecialchars($jobs[$i]); ?></span>
                                    <span class="date"><?php echo htmlspecialchars($emp_dates[$i] ?? ''); ?></span>
                                </div>
                                <div class="sub"><?php echo htmlspecialchars($companies[$i] ?? ''); ?></div>
                                <p class="details"><?php echo nl2br(htmlspecialchars($duties[$i] ?? '')); ?></p>
                            </div>
                        <?php endfor; ?>
                    </section>
                <?php endif; ?>

                <?php if (!empty($proj_titles[0])): ?>
                    <section class="section">
                        <h2 class="section-title">Projects & Research</h2>
                        <?php for ($i = 0; $i < count($proj_titles); $i++): ?>
                            <div class="entry">
                                <div class="entry-header">
                                    <span class="bold"><?php echo htmlspecialchars($proj_titles[$i]); ?></span>
                                    <span class="role"><?php echo htmlspecialchars($proj_roles[$i] ?? ''); ?></span>
                                </div>
                                <p class="details"><?php echo htmlspecialchars($proj_descs[$i] ?? ''); ?></p>
                                <?php if (!empty($proj_links[$i])): ?><a href="<?php echo htmlspecialchars($proj_links[$i]); ?>" class="link">View Project →</a><?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </section>
                <?php endif; ?>

                <?php if (!empty($org_names[0])): ?>
                    <section class="section">
                        <h2 class="section-title">Leadership & Organizations</h2>
                        <?php for ($i = 0; $i < count($org_names); $i++): ?>
                            <div class="entry">
                                <div class="entry-header">
                                    <span class="bold"><?php echo htmlspecialchars($positions[$i] ?? ''); ?></span>
                                    <span class="sub"><?php echo htmlspecialchars($org_names[$i]); ?></span>
                                </div>
                                <p class="details"><?php echo htmlspecialchars($contributions[$i] ?? ''); ?></p>
                            </div>
                        <?php endfor; ?>
                    </section>
                <?php endif; ?>
            </main>

            <aside class="cv-aside">
                <section class="aside-section">
                    <h3 class="aside-title">Skills & Tools</h3>
                    <div class="pill-container">
                        <?php foreach (array_merge($hardskills, $tools) as $s): if ($s): ?>
                                <span class="pill"><?php echo htmlspecialchars($s); ?></span>
                        <?php endif;
                        endforeach; ?>
                    </div>
                </section>

                <section class="aside-section">
                    <h3 class="aside-title">Education</h3>
                    <?php for ($i = 0; $i < count($degrees); $i++): ?>
                        <div class="aside-item">
                            <p class="bold"><?php echo htmlspecialchars($degrees[$i]); ?></p>
                            <p class="small"><?php echo htmlspecialchars($institutions[$i] ?? ''); ?></p>
                            <p class="date"><?php echo htmlspecialchars($grad_dates[$i] ?? ''); ?></p>
                        </div>
                    <?php endfor; ?>
                </section>

                <?php if (!empty($cert_names[0])): ?>
                    <section class="aside-section">
                        <h3 class="aside-title">Certifications</h3>
                        <?php for ($i = 0; $i < count($cert_names); $i++): ?>
                            <div class="aside-item">
                                <p class="bold"><?php echo htmlspecialchars($cert_names[$i]); ?></p>
                                <p class="small"><?php echo htmlspecialchars($issuing_orgs[$i] ?? ''); ?></p>
                            </div>
                        <?php endfor; ?>
                    </section>
                <?php endif; ?>

                <?php if (!empty($ref_names[0])): ?>
                    <section class="aside-section">
                        <h3 class="aside-title">References</h3>
                        <?php for ($i = 0; $i < count($ref_names); $i++): ?>
                            <div class="aside-item">
                                <p class="bold" style="font-size: 0.85rem;"><?php echo htmlspecialchars($ref_names[$i]); ?></p>
                                <p class="small"><?php echo htmlspecialchars($ref_jobs[$i] ?? ''); ?></p>
                                <p class="small"><?php echo htmlspecialchars($ref_contacts[$i] ?? ''); ?></p>
                            </div>
                        <?php endfor; ?>
                    </section>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</body>

</html>