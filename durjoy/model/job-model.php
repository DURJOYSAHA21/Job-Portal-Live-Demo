<?php
require_once __DIR__ . '/../db.php';

function createJob($employer_id, $category_id, $title, $description, $requirements, $benefits, $salary_min, $salary_max, $location, $job_type, $experience_level, $deadline, $status = 'draft', $recruiter_id = null) {
    $conn = connect();
    $sql = "INSERT INTO jobs (employer_id, recruiter_id, category_id, title, description, requirements, benefits, salary_min, salary_max, location, job_type, experience_level, deadline, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiissssdssssss", $employer_id, $recruiter_id, $category_id, $title, $description, $requirements, $benefits, $salary_min, $salary_max, $location, $job_type, $experience_level, $deadline, $status);
    $result = $stmt->execute();
    $insert_id = $stmt->insert_id;
    $stmt->close();
    $conn->close();
    return $result ? $insert_id : false;
}

// Notify seekers whose job alert matches a newly published job.
// Same matching rules as prachi/Model/alert_model.php matchJobToAlerts():
// keyword in title or description, and category / location / job type if the alert sets them.
// Each seeker is notified once per job, however many of their alerts match.
function notifyMatchingAlerts($job_id) {
    $conn = connect();
    $stmt = $conn->prepare("SELECT id, title, description, category_id, location, job_type, status FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $job = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if(!$job || $job['status'] != 'active') { $conn->close(); return 0; }

    $link = "../Controller/job_details_controller.php?id=" . $job['id'];
    $message = "New job matching your alert: " . $job['title'];

    $stmt = $conn->prepare("SELECT seeker_id, keyword, category_id, location, job_type FROM job_alerts");
    $stmt->execute();
    $result = $stmt->get_result();
    $seekers = [];
    while($alert = $result->fetch_assoc()) {
        if(!empty($alert['keyword']) && stripos($job['title'], $alert['keyword']) === false && stripos($job['description'], $alert['keyword']) === false) continue;
        if(!empty($alert['category_id']) && $alert['category_id'] != $job['category_id']) continue;
        if(!empty($alert['location']) && stripos($job['location'], $alert['location']) === false) continue;
        if(!empty($alert['job_type']) && $alert['job_type'] != $job['job_type']) continue;
        $seekers[$alert['seeker_id']] = true;
    }
    $stmt->close();

    $sent = 0;
    $check = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND link = ?");
    $insert = $conn->prepare("INSERT INTO notifications (user_id, message, link, created_at) VALUES (?, ?, ?, NOW())");
    foreach(array_keys($seekers) as $seeker_id) {
        $check->bind_param("is", $seeker_id, $link);
        $check->execute();
        $check->bind_result($already);
        $check->fetch();
        $check->free_result();
        if($already > 0) continue;
        $insert->bind_param("iss", $seeker_id, $message, $link);
        $insert->execute();
        $sent++;
    }
    $check->close();
    $insert->close();
    $conn->close();
    return $sent;
}

// Admin policy (platform_policies): the most active jobs an employer may have at once.
function getMaxJobsPerEmployer() {
    $conn = connect();
    $stmt = $conn->prepare("SELECT policy_value FROM platform_policies WHERE policy_key = 'max_jobs_per_employer'");
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row ? (int)$row['policy_value'] : 0;
}

// Can this employer have one more active job? $job_id is left out of the count
// (so editing or reopening a job doesn't count it twice). 0 means no limit.
function canPublishJob($employer_id, $job_id = 0) {
    $max = getMaxJobsPerEmployer();
    if($max <= 0) return true;
    $conn = connect();
    $sql = "SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND recruiter_id IS NULL AND status = 'active' AND id <> ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $employer_id, $job_id);
    $stmt->execute();
    $stmt->bind_result($active);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    return $active < $max;
}

function getEmployerJobs($employer_id) {
    $conn = connect();
    $sql = "SELECT j.*, c.name as category_name, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as application_count FROM jobs j LEFT JOIN categories c ON j.category_id = c.id WHERE j.employer_id = ? ORDER BY j.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $jobs = [];
    while($row = $result->fetch_assoc()) { $jobs[] = $row; }
    $stmt->close();
    $conn->close();
    return $jobs;
}

function getJobById($job_id, $employer_id = null) {
    $conn = connect();
    if($employer_id) {
        $sql = "SELECT j.*, c.name as category_name FROM jobs j LEFT JOIN categories c ON j.category_id = c.id WHERE j.id = ? AND j.employer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $job_id, $employer_id);
    } else {
        $sql = "SELECT j.*, c.name as category_name FROM jobs j LEFT JOIN categories c ON j.category_id = c.id WHERE j.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $job_id);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $job;
}

function updateJob($job_id, $employer_id, $category_id, $title, $description, $requirements, $benefits, $salary_min, $salary_max, $location, $job_type, $experience_level, $deadline, $status) {
    $conn = connect();
    $sql = "UPDATE jobs SET category_id=?, title=?, description=?, requirements=?, benefits=?, salary_min=?, salary_max=?, location=?, job_type=?, experience_level=?, deadline=?, status=? WHERE id=? AND employer_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssdssssssii", $category_id, $title, $description, $requirements, $benefits, $salary_min, $salary_max, $location, $job_type, $experience_level, $deadline, $status, $job_id, $employer_id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function deleteJob($job_id, $employer_id) {
    $conn = connect();
    $sql = "DELETE FROM jobs WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function toggleJobStatus($job_id, $employer_id) {
    $conn = connect();
    $job = getJobById($job_id, $employer_id);
    if(!$job) { $conn->close(); return false; }
    $new_status = ($job['status'] === 'active') ? 'closed' : 'active';
    $sql = "UPDATE jobs SET status = ? WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $new_status, $job_id, $employer_id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result ? ['success' => true, 'new_status' => $new_status, 'job_id' => $job_id] : false;
}

function repostJob($job_id, $employer_id) {
    $conn = connect();
    $sql = "UPDATE jobs SET status = 'active' WHERE id = ? AND employer_id = ? AND status = 'closed'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function getAllCategories() {
    $conn = connect();
    $sql = "SELECT id, name FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    $categories = [];
    while($row = $result->fetch_assoc()) { $categories[] = $row; }
    $conn->close();
    return $categories;
}

function getJobApplicationFunnel($job_id, $employer_id) {
    $conn = connect();
    $sql = "SELECT id, title FROM jobs WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
    $stmt->close();
    if(!$job) { $conn->close(); return null; }
    $sql = "SELECT COUNT(*) as total, SUM(CASE WHEN status='submitted' THEN 1 ELSE 0 END) as submitted, SUM(CASE WHEN status='reviewed' THEN 1 ELSE 0 END) as reviewed, SUM(CASE WHEN status='shortlisted' THEN 1 ELSE 0 END) as shortlisted, SUM(CASE WHEN status='interview' THEN 1 ELSE 0 END) as interview, SUM(CASE WHEN status='rejected' THEN 1 ELSE 0 END) as rejected FROM applications WHERE job_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $funnel = $result->fetch_assoc();
    $funnel['job_title'] = $job['title'];
    $stmt->close();
    $conn->close();
    return $funnel;
}

function getApplicationsOverTime($job_id, $employer_id) {
    $conn = connect();
    $sql = "SELECT id FROM jobs WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows === 0) { $stmt->close(); $conn->close(); return []; }
    $stmt->close();
    $sql = "SELECT DATE(applied_at) as date, COUNT(*) as count FROM applications WHERE job_id=? GROUP BY DATE(applied_at) ORDER BY DATE(applied_at) ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while($row = $result->fetch_assoc()) { $data[] = ['date' => $row['date'], 'count' => (int)$row['count']]; }
    $stmt->close();
    $conn->close();
    return $data;
}

function getRecruiterJobs($recruiter_profile_id) {
    $conn = connect();
    $sql = "SELECT j.*, c.name as category_name,
            COALESCE(
                (SELECT company_name_override FROM recruiter_clients WHERE recruiter_id = j.recruiter_id AND employer_id = j.employer_id LIMIT 1),
                (SELECT company_name FROM employer_profiles WHERE user_id = j.employer_id LIMIT 1)
            ) as client_name,
            (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as application_count
            FROM jobs j
            LEFT JOIN categories c ON j.category_id = c.id
            WHERE j.recruiter_id = ?
            ORDER BY j.is_featured DESC, j.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $recruiter_profile_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function toggleFeaturedStatus($job_id) {
    $conn = connect();
    
    // Get current featured status
    $sql = "SELECT is_featured FROM jobs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
    $stmt->close();
    
    if(!$job) { $conn->close(); return false; }
    
    // Toggle: if 1 make 0, if 0 make 1
    $new_status = $job['is_featured'] ? 0 : 1;
    
    $sql = "UPDATE jobs SET is_featured = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $new_status, $job_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $new_status;
}