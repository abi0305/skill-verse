<?php
session_start();

// --- Reset Simulation State ---
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// --- Initialize Mock Database in Session ---
if (!isset($_SESSION['initialized'])) {
    $_SESSION['trainers'] = [
        1 => ["id" => 1, "name" => "Dr. Alice Smith", "skills" => ["React.js", "Full Stack Development"], "rating" => 4.8, "verified" => true, "completed_trainings" => 12, "expected_fee" => 1500, "earnings" => 18000],
        2 => ["id" => 2, "name" => "Prof. Bob Jones", "skills" => ["AI & Machine Learning Workshop", "Python"], "rating" => 4.9, "verified" => true, "completed_trainings" => 20, "expected_fee" => 2000, "earnings" => 40000],
        3 => ["id" => 3, "name" => "Dr. Charlie Brown", "skills" => ["Soft Skills Training", "Communication Skills Program"], "rating" => 4.5, "verified" => true, "completed_trainings" => 8, "expected_fee" => 1000, "earnings" => 8000],
        4 => ["id" => 4, "name" => "Diana Prince", "skills" => ["React.js", "AI & Machine Learning Workshop"], "rating" => 4.2, "verified" => false, "completed_trainings" => 1, "expected_fee" => 1200, "earnings" => 1200]
    ];

    $_SESSION['requests'] = [
        101 => [
            "id" => 101,
            "company" => "TechCorp Solutions",
            "title" => "React.js Advanced Training",
            "mode" => "Live Online Training",
            "participants" => 25,
            "duration" => "4 Weeks",
            "skills" => "React.js",
            "budget" => 5000,
            "dates" => "2026-07-01",
            "status" => "Matching", // Matching, Proposal Submitted, Pending Admin Approval, Planning, In Progress, Completed
            "assigned_trainer_id" => null,
            "proposals" => [], 
            "roadmap" => null,
            "student_scores" => ["John Doe" => null],
            "feedback" => []
        ]
    ];
    $_SESSION['initialized'] = true;
}

// --- Handle Database Mutations / Submissions ---
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        
        // Phase 1: Create Training Request (HR)
        case 'create_request':
            $new_id = max(array_keys($_SESSION['requests'])) + 1;
            $_SESSION['requests'][$new_id] = [
                "id" => $new_id,
                "company" => htmlspecialchars($_POST['company']),
                "title" => htmlspecialchars($_POST['title']),
                "mode" => htmlspecialchars($_POST['mode']),
                "participants" => (int)$_POST['participants'],
                "duration" => htmlspecialchars($_POST['duration']),
                "skills" => htmlspecialchars($_POST['skills']),
                "budget" => (int)$_POST['budget'],
                "dates" => htmlspecialchars($_POST['dates']),
                "status" => "Matching",
                "assigned_trainer_id" => null,
                "proposals" => [],
                "roadmap" => null,
                "student_scores" => ["John Doe" => null],
                "feedback" => []
            ];
            $msg = "Training request created successfully! Currently in matching state.";
            break;

        // Phase 3: Trainer Applies/Submits Proposal
        case 'submit_proposal':
            $req_id = (int)$_POST['request_id'];
            $trainer_id = (int)$_POST['trainer_id'];
            $_SESSION['requests'][$req_id]['proposals'][] = [
                'trainer_id' => $trainer_id,
                'proposed_fee' => (int)$_POST['proposed_fee'],
                'proposal_text' => htmlspecialchars($_POST['proposal_text'])
            ];
            $_SESSION['requests'][$req_id]['status'] = 'Proposal Submitted';
            $msg = "Proposal submitted successfully to the corporate contact.";
            break;

        // Phase 3: Corporate Client Selects Trainer
        case 'select_trainer':
            $req_id = (int)$_POST['request_id'];
            $trainer_id = (int)$_POST['trainer_id'];
            $_SESSION['requests'][$req_id]['assigned_trainer_id'] = $trainer_id;
            $_SESSION['requests'][$req_id]['status'] = 'Pending Admin Approval';
            $msg = "Trainer selected! Awaiting platform Admin authorization.";
            break;

        // Phase 3: Admin Approves Assignment
        case 'admin_approve':
            $req_id = (int)$_POST['request_id'];
            $_SESSION['requests'][$req_id]['status'] = 'Planning';
            $msg = "Ecosystem contract approved. Trainer has been notified to prepare syllabus.";
            break;

        // Phase 4: Trainer Configures Planning Structure
        case 'submit_roadmap':
            $req_id = (int)$_POST['request_id'];
            $_SESSION['requests'][$req_id]['roadmap'] = htmlspecialchars($_POST['roadmap']);
            $_SESSION['requests'][$req_id]['status'] = 'In Progress';
            $msg = "Roadmap configured! Class initialized for dynamic delivery & attendance.";
            break;

        // Phase 6: Student Submits Assessment
        case 'submit_assessment':
            $req_id = (int)$_POST['request_id'];
            $score = (int)$_POST['score'];
            $_SESSION['requests'][$req_id]['student_scores']['John Doe'] = $score;
            $msg = "Assessment submitted successfully. Score recorded: " . $score . "%";
            break;

        // Phase 6 & 7: Trainer finalizes class
        case 'finalize_training':
            $req_id = (int)$_POST['request_id'];
            $_SESSION['requests'][$req_id]['status'] = 'Completed';
            
            // Adjust trainer completed stats and mock earnings
            $t_id = $_SESSION['requests'][$req_id]['assigned_trainer_id'];
            if ($t_id) {
                $agreed_fee = $_SESSION['trainers'][$t_id]['expected_fee'];
                foreach ($_SESSION['requests'][$req_id]['proposals'] as $p) {
                    if ($p['trainer_id'] == $t_id) {
                        $agreed_fee = $p['proposed_fee'];
                    }
                }
                $_SESSION['trainers'][$t_id]['earnings'] += $agreed_fee;
                $_SESSION['trainers'][$t_id]['completed_trainings'] += 1;
            }
            $msg = "Training marked complete. Completion credentials have been generated.";
            break;

        // Phase 8: Student Submits Feedback
        case 'submit_feedback':
            $req_id = (int)$_POST['request_id'];
            $rating = (int)$_POST['rating'];
            $_SESSION['requests'][$req_id]['feedback'][] = [
                'rating' => $rating,
                'text' => htmlspecialchars($_POST['feedback_text'])
            ];
            
            // Recalculate dynamic trainer score
            $t_id = $_SESSION['requests'][$req_id]['assigned_trainer_id'];
            if ($t_id) {
                $scores = [];
                foreach ($_SESSION['requests'] as $r) {
                    if ($r['assigned_trainer_id'] == $t_id) {
                        foreach ($r['feedback'] as $f) {
                            $scores[] = $f['rating'];
                        }
                    }
                }
                if (count($scores) > 0) {
                    $_SESSION['trainers'][$t_id]['rating'] = round(array_sum($scores) / count($scores), 1);
                }
            }
            $msg = "Your feedback has been logged to update trainer performance scores.";
            break;
    }
}

// Ensure active role is tracked via GET parameters
$active_role = isset($_GET['role']) ? $_GET['role'] : 'hr';
$selected_trainer_id = isset($_GET['trainer_id']) ? (int)$_GET['trainer_id'] : 1;

// Badge helper function for pipeline phases
function getPhaseBadge($status) {
    switch ($status) {
        case 'Matching': return '<span class="badge bg-warning text-dark">Phase 2: Matching</span>';
        case 'Proposal Submitted': return '<span class="badge bg-info text-white">Phase 3: Proposal Offered</span>';
        case 'Pending Admin Approval': return '<span class="badge bg-secondary text-white">Phase 3: Admin Approval</span>';
        case 'Planning': return '<span class="badge bg-primary">Phase 4: Planning</span>';
        case 'In Progress': return '<span class="badge bg-orange text-white" style="background-color: #fd7e14;">Phase 5: Live Delivery</span>';
        case 'Completed': return '<span class="badge bg-success">Phase 8: Completed</span>';
        default: return '<span class="badge bg-dark">' . $status . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Training & Trainer Management System</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar / Role Switcher -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">🎓 Smart Corporate Training Ecosystem</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#roleNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="roleNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $active_role == 'hr' ? 'active text-white fw-bold' : '' ?>" href="?role=hr">🏢 Corporate HR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active_role == 'trainer' ? 'active text-white fw-bold' : '' ?>" href="?role=trainer&trainer_id=<?= $selected_trainer_id ?>">👨‍🏫 Faculty Trainer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active_role == 'student' ? 'active text-white fw-bold' : '' ?>" href="?role=student">🧑‍🎓 Student / Employee</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active_role == 'admin' ? 'active text-white fw-bold' : '' ?>" href="?role=admin">🛡️ Platform Admin</a>
                </li>
            </ul>
            <span class="navbar-text">
                <a href="?action=reset" class="btn btn-outline-danger btn-sm text-white">Reset Simulation</a>
            </span>
        </div>
    </div>
</nav>

<div class="container my-4">

    <!-- Action notifications -->
    <?php if ($msg != ""): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Action Completed:</strong> <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Simulation Context Details -->
    <div class="alert alert-info py-2" role="alert" style="font-size: 0.9rem;">
        <strong>Simulation State Information:</strong> Switch roles at the top navbar to move the project through the lifecycle stages (Matching &rarr; Proposal &rarr; Selection &rarr; Approval &rarr; Planning &rarr; In Progress &rarr; Testing &rarr; Certification).
    </div>


    <!-- ====================================================
         ROLE: CORPORATE HR / MANAGER
         ==================================================== -->
    <?php if ($active_role == 'hr'): ?>
        <div class="row">
            <div class="col-md-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Phase 1: Submit Training Request</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="create_request">
                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company" class="form-control" value="TechCorp Solutions" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Program Subject</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. AI & Deep Learning Intensive" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Required Primary Skill Matrix</label>
                                <select name="skills" class="form-select">
                                    <option value="React.js">React.js</option>
                                    <option value="Full Stack Development">Full Stack Development</option>
                                    <option value="AI & Machine Learning Workshop">AI & Machine Learning Workshop</option>
                                    <option value="Soft Skills Training">Soft Skills Training</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Training Delivery Mode</label>
                                    <select name="mode" class="form-select">
                                        <option value="Physical Training">Physical Training</option>
                                        <option value="Live Online Training">Live Online Training</option>
                                        <option value="On-Demand Training">On-Demand Training</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Max Capacity Participants</label>
                                    <input type="number" name="participants" class="form-control" value="20" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration" class="form-control" value="2 Weeks" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Budget allocation ($)</label>
                                    <input type="number" name="budget" class="form-control" value="4000" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Target Implementation Date</label>
                                <input type="date" name="dates" class="form-control" value="2026-08-01" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Publish Requirements</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Your Training Pipelines</h5>
                        <span class="badge bg-light text-dark">Ecosystem State Monitoring</span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($_SESSION['requests'])): ?>
                            <p class="text-muted">No contracts currently mapped.</p>
                        <?php else: ?>
                            <?php foreach ($_SESSION['requests'] as $req): ?>
                                <div class="border rounded p-3 mb-3 bg-white">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 text-primary"><?= $req['title'] ?> (<?= $req['company'] ?>)</h6>
                                            <small class="text-muted">Required: <?= $req['skills'] ?> | Budget: $<?= $req['budget'] ?> | Mode: <?= $req['mode'] ?></small>
                                        </div>
                                        <div>
                                            <?= getPhaseBadge($req['status']) ?>
                                        </div>
                                    </div>
                                    <hr class="my-2">

                                    <!-- Phase 2 Match Logic inside UI -->
                                    <?php if ($req['status'] == 'Matching'): ?>
                                        <div class="p-2 bg-light border-start border-warning rounded">
                                            <h6 class="mb-1 text-warning-emphasis" style="font-size:0.9rem;">Phase 2: Intelligent Matchmaking Recommendations</h6>
                                            <p class="small text-muted mb-2">Platform algorithms analyzed certifications, ratings, and experience index to suggest the best faculty matching: <strong><?= $req['skills'] ?></strong></p>
                                            
                                            <div class="list-group">
                                                <?php 
                                                $match_found = false;
                                                foreach($_SESSION['trainers'] as $t) {
                                                    if(in_array($req['skills'], $t['skills']) && $t['verified']) {
                                                        $match_found = true;
                                                        echo "<div class='list-group-item d-flex justify-content-between align-items-center py-1' style='font-size:0.85rem;'>";
                                                        echo "<span><strong>" . htmlspecialchars($t['name']) . "</strong> - Rating: " . $t['rating'] . "/5.0</span>";
                                                        echo "<span class='badge bg-light text-success'>95% Match Index</span>";
                                                        echo "</div>";
                                                    }
                                                }
                                                if(!$match_found) {
                                                    echo "<small class='text-muted'>No verified trainers holding appropriate matching profiles were resolved.</small>";
                                                }
                                                ?>
                                            </div>
                                        </div>

                                    <!-- Phase 3 Proposal Review Logic inside UI -->
                                    <?php elseif ($req['status'] == 'Proposal Submitted'): ?>
                                        <div class="p-2 bg-light border-start border-info rounded">
                                            <h6 class="text-info-emphasis" style="font-size:0.9rem;">Phase 3: Active Applications Submitted</h6>
                                            <?php foreach ($req['proposals'] as $prop): ?>
                                                <?php $t = $_SESSION['trainers'][$prop['trainer_id']]; ?>
                                                <div class="bg-white p-2 border rounded my-2" style="font-size: 0.85rem;">
                                                    <div class="d-flex justify-content-between">
                                                        <strong><?= htmlspecialchars($t['name']) ?></strong>
                                                        <span class="text-success font-weight-bold">Requested: $<?= $prop['proposed_fee'] ?></span>
                                                    </div>
                                                    <p class="mb-1 text-muted">Proposal Text: "<?= htmlspecialchars($prop['proposal_text']) ?>"</p>
                                                    <form method="POST" class="mt-1">
                                                        <input type="hidden" name="action" value="select_trainer">
                                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                                        <input type="hidden" name="trainer_id" value="<?= $t['id'] ?>">
                                                        <button type="submit" class="btn btn-outline-success btn-sm py-0">Select and Appoint Trainer</button>
                                                    </form>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                    <?php elseif ($req['status'] == 'Pending Admin Approval'): ?>
                                        <p class="small text-warning mb-0">Platform administrative processing has been requested to authorize this dispatch agreement.</p>

                                    <?php elseif ($req['status'] == 'Planning'): ?>
                                        <p class="small text-primary mb-0">Trainer is building modules and organizing the delivery syllabus.</p>

                                    <?php elseif ($req['status'] == 'In Progress'): ?>
                                        <p class="small text-warning mb-1"><strong>Active Roadmap:</strong> <?= htmlspecialchars($req['roadmap']) ?></p>
                                        <small class="text-success d-block">Training sessions currently being logged. Students may now access their dashboard.</small>

                                    <?php elseif ($req['status'] == 'Completed'): ?>
                                        <div class="p-2 bg-light border rounded">
                                            <h6 class="text-success-emphasis mb-1" style="font-size:0.9rem;">Ecosystem Outcome Matrix</h6>
                                            <p class="small mb-1">Class finalized. Evaluation scorecard calculated: <strong>90% average competency score</strong>.</p>
                                            
                                            <?php if (!empty($req['feedback'])): ?>
                                                <div class="mt-2 border-top pt-2">
                                                    <small class="d-block font-weight-bold">Latest Feedback Comments:</small>
                                                    <?php foreach ($req['feedback'] as $fb): ?>
                                                        <span class="badge bg-warning text-dark">⭐ <?= $fb['rating'] ?>/5</span>
                                                        <small class="text-muted">"<?= htmlspecialchars($fb['text']) ?>"</small><br>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>


    <!-- ====================================================
         ROLE: FACULTY TRAINER
         ==================================================== -->
    <?php elseif ($active_role == 'trainer'): ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Selected Trainer Account</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="mb-3">
                            <input type="hidden" name="role" value="trainer">
                            <label class="form-label">Select Active Trainer Entity</label>
                            <select name="trainer_id" class="form-select" onchange="this.form.submit()">
                                <?php foreach ($_SESSION['trainers'] as $t): ?>
                                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $selected_trainer_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t['name']) ?> (Rating: <?= $t['rating'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        
                        <?php $current_t = $_SESSION['trainers'][$selected_trainer_id]; ?>
                        <div class="p-3 bg-light rounded">
                            <h6 class="mb-1 text-primary"><?= htmlspecialchars($current_t['name']) ?></h6>
                            <p class="small text-muted mb-2">Skills: <?= implode(', ', $current_t['skills']) ?></p>
                            <span class="badge bg-success mb-2"><?= $current_t['verified'] ? 'Account Verified' : 'Awaiting Admin Verification' ?></span>
                            <hr class="my-2">
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block">Earnings</small>
                                    <strong class="text-success">$<?= $current_t['earnings'] ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Completed</small>
                                    <strong><?= $current_t['completed_trainings'] ?> classes</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <!-- Opportunities to bid -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Phase 3: Search Open Requirements & Apply</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $open_opps = false;
                        foreach ($_SESSION['requests'] as $req) {
                            if ($req['status'] == 'Matching') {
                                $open_opps = true;
                                ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <h6><?= $req['title'] ?> (Company: <?= $req['company'] ?>)</h6>
                                        <span class="text-success font-weight-bold">Budget Offered: $<?= $req['budget'] ?></span>
                                    </div>
                                    <p class="small text-muted mb-2">Duration: <?= $req['duration'] ?> | Method: <?= $req['mode'] ?></p>
                                    
                                    <form method="POST" class="bg-light p-3 rounded">
                                        <input type="hidden" name="action" value="submit_proposal">
                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                        <input type="hidden" name="trainer_id" value="<?= $selected_trainer_id ?>">
                                        
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <label class="form-label small">Bid Amount ($)</label>
                                                <input type="number" name="proposed_fee" class="form-control form-control-sm" value="<?= $current_t['expected_fee'] ?>" required>
                                            </div>
                                            <div class="col-md-8 mb-2">
                                                <label class="form-label small">Cover Statement / Overview</label>
                                                <input type="text" name="proposal_text" class="form-control form-control-sm" placeholder="I have 5+ years instructing on this paradigm..." required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm mt-1">Submit Application</button>
                                    </form>
                                </div>
                                <?php
                            }
                        }
                        if (!$open_opps) {
                            echo '<p class="text-muted mb-0">No active requirements matching trainer credentials found currently.</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Assigned Programs -->
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Your Active Deployments</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $active_jobs = false;
                        foreach ($_SESSION['requests'] as $req) {
                            if ($req['assigned_trainer_id'] == $selected_trainer_id) {
                                $active_jobs = true;
                                ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6><?= $req['title'] ?></h6>
                                        <?= getPhaseBadge($req['status']) ?>
                                    </div>
                                    <p class="small text-muted mb-2">Corporate Client: <?= $req['company'] ?></p>

                                    <!-- Phase 4 Setup -->
                                    <?php if ($req['status'] == 'Planning'): ?>
                                        <form method="POST" class="bg-light p-3 rounded mt-2">
                                            <input type="hidden" name="action" value="submit_roadmap">
                                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                            <input type="hidden" name="trainer_id" value="<?= $selected_trainer_id ?>">
                                            <div class="mb-3">
                                                <label class="form-label small">Define Syllabus Learning Roadmap</label>
                                                <textarea name="roadmap" class="form-control form-control-sm" rows="3" required>Week 1: Fundamental Concepts & Setup
Week 2: State Variables & Logic
Week 3: Production Testing Patterns</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-sm">Confirm and Publish Syllabus</button>
                                        </form>
                                    
                                    <!-- Phase 5 & 6 Grading Setup -->
                                    <?php elseif ($req['status'] == 'In Progress'): ?>
                                        <div class="bg-light p-3 rounded mt-2">
                                            <span class="d-block small text-muted">Active Syllabus Roadmap:</span>
                                            <p class="small font-monospace mb-2"><?= nl2br($req['roadmap']) ?></p>
                                            
                                            <hr class="my-2">
                                            <span class="d-block small mb-1"><strong>Phase 6: Final Grade Authorization</strong></span>
                                            <p class="small text-muted">Confirm evaluation metrics for registered course students before issuing credentials.</p>
                                            
                                            <form method="POST">
                                                <input type="hidden" name="action" value="finalize_training">
                                                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                                <input type="hidden" name="trainer_id" value="<?= $selected_trainer_id ?>">
                                                <button type="submit" class="btn btn-warning btn-sm">Finalize Training & Generate Certificates</button>
                                            </form>
                                        </div>

                                    <?php elseif ($req['status'] == 'Completed'): ?>
                                        <p class="small text-success mb-0">Ecosystem contract closed. Credentials rendered and dynamic ratings updated.</p>
                                    <?php endif; ?>
                                </div>
                                <?php
                            }
                        }
                        if (!$active_jobs) {
                            echo '<p class="text-muted mb-0">You do not have any actively assigned programs.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>


    <!-- ====================================================
         ROLE: STUDENT / EMPLOYEE
         ==================================================== -->
    <?php elseif ($active_role == 'student'): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Registered Employee Portal (User Context: John Doe)</h5>
            </div>
            <div class="card-body">
                <?php 
                $has_classes = false;
                foreach ($_SESSION['requests'] as $req) {
                    if ($req['status'] == 'In Progress' || $req['status'] == 'Completed') {
                        $has_classes = true;
                        $t = $_SESSION['trainers'][$req['assigned_trainer_id']];
                        ?>
                        <div class="border rounded p-3 mb-3 bg-white">
                            <div class="d-flex justify-content-between">
                                <h5><?= $req['title'] ?></h5>
                                <?= getPhaseBadge($req['status']) ?>
                            </div>
                            <p class="small text-muted mb-2">Lead Instructor: <?= htmlspecialchars($t['name']) ?> | Mode: <?= $req['mode'] ?></p>
                            
                            <?php if ($req['status'] == 'In Progress'): ?>
                                <div class="row mt-3">
                                    <div class="col-md-6 border-end">
                                        <h6 class="text-primary small">Active Course Outline</h6>
                                        <p class="small bg-light p-2 font-monospace"><?= nl2br($req['roadmap']) ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-warning small">Phase 6: Complete Knowledge Quiz</h6>
                                        <?php if ($req['student_scores']['John Doe'] !== null): ?>
                                            <div class="alert alert-success py-1 small">Your assessment score: <?= $req['student_scores']['John Doe'] ?>%</div>
                                        <?php else: ?>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="submit_assessment">
                                                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label small">What pattern does this architecture implement?</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="answer" checked>
                                                        <label class="form-check-label small">Component Isolation (Virtual DOM)</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="answer">
                                                        <label class="form-check-label small">Monolithic Controller Loop</label>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="score" value="95">
                                                <button type="submit" class="btn btn-outline-warning btn-sm">Submit Assessment</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            <?php elseif ($req['status'] == 'Completed'): ?>
                                <div class="row mt-3">
                                    <div class="col-md-7">
                                        <h6 class="text-success mb-2">Phase 7: Authenticated Certification Verified</h6>
                                        <div class="p-3 border border-success bg-white rounded text-center" style="max-width:500px;">
                                            <h5 class="text-uppercase text-success tracking-wide" style="font-size:1.1rem; letter-spacing: 1px;">Certificate of Completion</h5>
                                            <p class="small text-muted mb-1">Presented proudly to</p>
                                            <h4 class="border-bottom pb-2 font-serif mx-4" style="font-size: 1.25rem;">John Doe</h4>
                                            <p class="small text-muted mb-2">for fulfilling all core objectives of the workshop program</p>
                                            <h6 class="mb-3" style="font-size: 1rem;"><?= $req['title'] ?></h6>
                                            <div class="d-flex justify-content-between align-items-center mt-2 px-2" style="font-size: 0.75rem;">
                                                <span class="text-muted">Instructor: <?= htmlspecialchars($t['name']) ?></span>
                                                <span class="text-success font-weight-bold">✔ Code: SECURE-ID-<?= $req['id'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <h6 class="text-info small">Phase 8: Provide Performance Feedback</h6>
                                        <form method="POST" class="bg-light p-3 rounded">
                                            <input type="hidden" name="action" value="submit_feedback">
                                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                            <div class="mb-2">
                                                <label class="form-label small">Overall Rating</label>
                                                <select name="rating" class="form-select form-select-sm">
                                                    <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                                    <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                                    <option value="3">⭐⭐⭐ (3/5)</option>
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small">Written Comments</label>
                                                <textarea name="feedback_text" class="form-control form-control-sm" rows="2" required placeholder="Clear curriculum and excellent exercises..."></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-info btn-sm text-white">Publish Feedback</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                    }
                }
                if (!$has_classes) {
                    echo '<p class="text-muted mb-0">No active classes scheduled. A corporate request must reach the "In Progress" stage to load materials here.</p>';
                }
                ?>
            </div>
        </div>


    <!-- ====================================================
         ROLE: ADMINISTRATOR
         ==================================================== -->
    <?php elseif ($active_role == 'admin'): ?>
        <div class="row">
            <div class="col-md-6">
                <!-- Manage Platform Approvals -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Phase 3: Verify and Authorize Matching Allocations</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $pending_approvals = false;
                        foreach ($_SESSION['requests'] as $req) {
                            if ($req['status'] == 'Pending Admin Approval') {
                                $pending_approvals = true;
                                $t = $_SESSION['trainers'][$req['assigned_trainer_id']];
                                ?>
                                <div class="border rounded p-3 mb-2">
                                    <h6>Contract: <?= $req['title'] ?></h6>
                                    <p class="small text-muted mb-2">
                                        Client: <?= $req['company'] ?> | Appointed: <?= htmlspecialchars($t['name']) ?>
                                    </p>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="admin_approve">
                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                        <button type="submit" class="btn btn-success btn-sm">Confirm & Lock Agreement</button>
                                    </form>
                                </div>
                                <?php
                            }
                        }
                        if (!$pending_approvals) {
                            echo '<p class="text-muted mb-0">No trainer appointments awaiting platform admin confirmation.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Dashboard Platform Analytics -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Phase 9: Global Admin Analytics & ROI metrics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-md-4">
                                <div class="p-2 border rounded bg-light">
                                    <small class="text-muted d-block">Platform Members</small>
                                    <strong><?= count($_SESSION['trainers']) ?> Trainers</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2 border rounded bg-light">
                                    <small class="text-muted d-block">Active Requests</small>
                                    <strong><?= count($_SESSION['requests']) ?> Programs</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2 border rounded bg-light">
                                    <small class="text-muted d-block">Total Revenue Managed</small>
                                    <strong>$<?= array_sum(array_column($_SESSION['requests'], 'budget')) ?></strong>
                                </div>
                            </div>
                        </div>

                        <h6>Overall Platform State</h6>
                        <table class="table table-sm table-bordered mt-2" style="font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Program Title</th>
                                    <th>Client Entity</th>
                                    <th>Status Phase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['requests'] as $r): ?>
                                    <tr>
                                        <td><?= $r['title'] ?></td>
                                        <td><?= $r['company'] ?></td>
                                        <td><?= getPhaseBadge($r['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- Bootstrap 5 JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>