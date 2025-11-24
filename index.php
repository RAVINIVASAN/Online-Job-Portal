<?php
require_once "db.php";

function fetchJobs($filters = []) {
    global $conn;

    $query = "SELECT * FROM jobs WHERE 1";
    $params = [];
    $types = "";

    if (!empty($_GET['search'])) {
        $query .= " AND (LOWER(title) LIKE ? OR LOWER(company) LIKE ? OR LOWER(location) LIKE ?)";
        $searchTerm = "%" . strtolower($_GET['search']) . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "sss";
    }
    if (!empty($_GET['location']) && $_GET['location'] !== '') {
        $query .= " AND LOWER(location) LIKE ?";
        $params[] = "%" . strtolower($_GET['location']) . "%";
        $types .= "s";
    }
    if (!empty($_GET['job_type']) && $_GET['job_type'] !== 'Job Type') {
        $query .= " AND job_type = ?";
        $params[] = $_GET['job_type'];
        $types .= "s";
    }
    if (!empty($_GET['salary']) && $_GET['salary'] !== 'Any Salary') {
        $query .= " AND salary_range = ?";
        $params[] = $_GET['salary'];
        $types .= "s";
    }
    if (!empty($_GET['education']) && $_GET['education'] !== 'Education') {
        $query .= " AND education_level = ?";
        $params[] = $_GET['education'];
        $types .= "s";
    }
    if (!empty($_GET['industry']) && $_GET['industry'] !== 'Industry') {
        $query .= " AND industry = ?";
        $params[] = $_GET['industry'];
        $types .= "s";
    }

    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $jobs = [];
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
    return $jobs;
}

$filteredJobs = fetchJobs();
$selectedJob = isset($_GET['job']) ? $_GET['job'] : null;
?>

<?php include 'head.html'; ?>

<h1 style="text-align:center; margin-top: 20px;">Comprehensive Job Portal</h1>

<form id="mainSearchForm" method="GET" style="display:flex; justify-content:center; flex-wrap:wrap; gap:10px; padding:20px; background:#eef0f1;">
    <input type="text" name="search" placeholder="Job title or company" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
    <input type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($_GET['location'] ?? '') ?>" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
    <select class="filter-select" name="job_type" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
        <option>Job Type</option>
        <option <?= ($_GET['job_type'] ?? '') === 'Contract' ? 'selected' : '' ?>>Contract</option>
        <option <?= ($_GET['job_type'] ?? '') === 'Full-time' ? 'selected' : '' ?>>Full-time</option>
        <option <?= ($_GET['job_type'] ?? '') === 'Internship' ? 'selected' : '' ?>>Internship</option>
        <option <?= ($_GET['job_type'] ?? '') === 'Part-time' ? 'selected' : '' ?>>Part-time</option>
        <option <?= ($_GET['job_type'] ?? '') === 'Temporary' ? 'selected' : '' ?>>Temporary</option>
    </select>
    <select class="filter-select" name="salary" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
        <option>Any Salary</option>
        <option <?= ($_GET['salary'] ?? '') === '$100,000 - $120,000' ? 'selected' : '' ?>>$100,000 - $120,000</option>
        <option <?= ($_GET['salary'] ?? '') === '$120,000 - $150,000' ? 'selected' : '' ?>>$120,000 - $150,000</option>
        <option <?= ($_GET['salary'] ?? '') === '$150,000 - $170,000' ? 'selected' : '' ?>>$150,000 - $170,000</option>
    </select>
    <select class="filter-select" name="education" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
        <option>Education</option>
        <option <?= ($_GET['education'] ?? '') === 'High School' ? 'selected' : '' ?>>High School</option>
        <option <?= ($_GET['education'] ?? '') === "Bachelor's Degree" ? 'selected' : '' ?>>Bachelor's Degree</option>
        <option <?= ($_GET['education'] ?? '') === "Master's Degree" ? 'selected' : '' ?>>Master's Degree</option>
        <option <?= ($_GET['education'] ?? '') === 'Ph.D' ? 'selected' : '' ?>>Ph.D</option>
    </select>
    <select class="filter-select" name="industry" style="padding:8px; border-radius:4px; border:1px solid #ccc;">
        <option>Industry</option>
        <option <?= ($_GET['industry'] ?? '') === 'Technology' ? 'selected' : '' ?>>Technology</option>
        <option <?= ($_GET['industry'] ?? '') === 'Healthcare' ? 'selected' : '' ?>>Healthcare</option>
        <option <?= ($_GET['industry'] ?? '') === 'Finance' ? 'selected' : '' ?>>Finance</option>
    </select>
    <button type="submit" style="padding:8px; border-radius:4px; border:1px solid #ccc;">Find Jobs</button>
</form>

<div class="container" style="display:flex; padding:20px; gap:20px;">
    <div class="left-panel" style="width:30%;">
        <h2>Search Results</h2>
        <?php foreach ($filteredJobs as $job): ?>
            <div class="job-list-item" style="padding:10px; background:white; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; cursor:pointer;">
                <a href="?<?= http_build_query(array_merge($_GET, ['job' => $job['id']])) ?>" style="text-decoration:none; color:#007bff; font-weight:bold;">
                    <?= htmlspecialchars($job['company']) ?><br>
                    <span class="job-summary" style="font-size:14px; margin-top:5px; color:#333;">
                        <?= htmlspecialchars($job['title']) ?><br>
                        <?= htmlspecialchars($job['job_type']) ?><br>
                        <?= htmlspecialchars($job['salary_range']) ?><br>
                        <?= htmlspecialchars($job['location'] ?? '') ?>
                    </span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="right-panel" style="width:70%;">
        <?php
        if ($selectedJob) {
            foreach ($filteredJobs as $job) {
                if ($job['id'] == $selectedJob) {
                    echo "<div class='job-card' style='background:white; border:1px solid #ccc; padding:15px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>";
                    echo "<h3>" . htmlspecialchars($job['title']) . "</h3>";
                    echo "<p><strong>Company:</strong> " . htmlspecialchars($job['company']) . "</p>";
                    echo "<p><strong>Location:</strong> " . htmlspecialchars($job['location'] ?? '') . "</p>";
                    echo "<p><strong>Type:</strong> " . htmlspecialchars($job['job_type']) . "</p>";
                    echo "<p><strong>Pay:</strong> " . htmlspecialchars($job['salary_range']) . "</p>";
                    echo "<p><strong>Education:</strong> " . htmlspecialchars($job['education_level']) . "</p>";
                    echo "<p><strong>Industry:</strong> " . htmlspecialchars($job['industry']) . "</p>";
                    echo "<p><strong>Language:</strong> " . htmlspecialchars($job['job_language']) . "</p>";
                    echo "<p><strong>Description:</strong> " . htmlspecialchars($job['description']) . "</p>";
echo "<a href='apply1.php?job_id=" . urlencode($job['id']) . "' class='apply-button-detail' target='_blank' style='display:inline-block; margin-top:10px; padding:8px 12px; background:#007bff; color:white; text-decoration:none; border-radius:4px;'>Apply Now</a>";
                    echo "</div>";
                }
            }
        } else {
            echo "<p>Select a job on the left to see details.</p>";
        }
        ?>
    </div>
</div>

<script>
document.querySelectorAll('.filter-select').forEach(selectElement => {
    selectElement.addEventListener('change', function () {
        document.getElementById('mainSearchForm').submit();
    });
});
</script>

<?php include 'footer.html'; ?>
