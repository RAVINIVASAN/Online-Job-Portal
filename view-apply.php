<?php
include("connection.php");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT id, name, email, mobile, cover_letter, resume_path, applied_at FROM applications ORDER BY applied_at DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Applications</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            color: blue;
            text-decoration: none;
        }
        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            margin: 0;
            font-family: inherit;
        }
    </style>
</head>
<body>
    <h1>Applications</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Cover Letter</th>
                <th>Resume</th>
                <th>Applied At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                <td><pre><?php echo htmlspecialchars($row['cover_letter']); ?></pre></td>
                <td>
                    <?php if (!empty($row['resume_path']) && file_exists($row['resume_path'])): ?>
                        <a href="<?php echo htmlspecialchars($row['resume_path']); ?>" target="_blank">Download</a>
                    <?php else: ?>
                        No Resume
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['applied_at']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

<?php
mysqli_free_result($result);
mysqli_close($con);
?>
