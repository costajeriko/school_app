<?php
require 'auth.php';

$id = $_GET['id'] ?? '';

// Student and class (Enrolled in)
$stmt = $conn->prepare("SELECT S.*, C.Class_Name, C.Section, C.Academic_Year
                        FROM STUDENT S LEFT JOIN CLASS C ON S.Class_ID = C.Class_ID
                        WHERE S.Student_ID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
if (!$s) { die("Student not found. <a href='manage.php?t=STUDENT'>Back</a>"); }

// Student -> Class -> Offers -> Subject -> Teaches -> Teacher
$stmt = $conn->prepare("SELECT SUB.Subject_Name,
                               GROUP_CONCAT(DISTINCT T.Full_Name SEPARATOR ', ') AS Teachers
                        FROM STUDENT S
                        JOIN OFFERS O ON S.Class_ID = O.Class_ID
                        JOIN SUBJECT SUB ON O.Subject_ID = SUB.Subject_ID
                        LEFT JOIN TEACHES TE ON SUB.Subject_ID = TE.Subject_ID
                        LEFT JOIN TEACHER T ON TE.Teacher_ID = T.Teacher_ID
                        WHERE S.Student_ID = ?
                        GROUP BY SUB.Subject_ID, SUB.Subject_Name");
$stmt->bind_param("s", $id);
$stmt->execute();
$subjects = $stmt->get_result();

// Generate + Evaluates: results with exam and subject
$stmt = $conn->prepare("SELECT E.Exam_Name, E.Academic_Term, SUB.Subject_Name,
                               R.Marks_Obtained, R.Grade, R.GPA
                        FROM RESULT R
                        JOIN EXAMINATION E ON R.Exam_ID = E.Exam_ID
                        JOIN SUBJECT SUB ON R.Subject_ID = SUB.Subject_ID
                        WHERE R.Student_ID = ? ORDER BY E.Exam_Date");
$stmt->bind_param("s", $id);
$stmt->execute();
$results = $stmt->get_result();

// Has: attendance
$stmt = $conn->prepare("SELECT Attendance_Date, Attendance_Status FROM ATTENDANCE
                        WHERE Student_ID = ? ORDER BY Attendance_Date DESC");
$stmt->bind_param("s", $id);
$stmt->execute();
$attendance = $stmt->get_result();

// Makes Pay: fee payments
$stmt = $conn->prepare("SELECT Fee_Type, Amount, Payment_Date, Payment_Status FROM FEE_PAYMENT
                        WHERE Student_ID = ? ORDER BY Payment_Date DESC");
$stmt->bind_param("s", $id);
$stmt->execute();
$fees = $stmt->get_result();

// Totals
$stmt = $conn->prepare("SELECT
        COALESCE(SUM(CASE WHEN Payment_Status='Paid' THEN Amount END),0) AS Paid,
        COALESCE(SUM(CASE WHEN Payment_Status='Unpaid' THEN Amount END),0) AS Unpaid
        FROM FEE_PAYMENT WHERE Student_ID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc();

function showTable($res, $headings) {
    echo "<table><tr>";
    foreach ($headings as $h) { echo "<th>$h</th>"; }
    echo "</tr>";
    if ($res->num_rows == 0) {
        echo "<tr><td colspan='" . count($headings) . "'>No records found.</td></tr>";
    }
    while ($r = $res->fetch_row()) {
        echo "<tr>";
        foreach ($r as $cell) { echo "<td>" . htmlspecialchars((string)$cell) . "</td>"; }
        echo "</tr>";
    }
    echo "</table>";
}

$className = $s['Class_Name'] ? $s['Class_Name'] . ' ' . $s['Section'] . ' (' . $s['Academic_Year'] . ')' : 'Not enrolled';
?>
<!DOCTYPE html>
<html>
<head><title>Student Profile</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="wide">
    <?php include 'menu.php'; ?>
    <h2>Student Profile: <?php echo htmlspecialchars($s['Full_Name']); ?> (ID <?php echo htmlspecialchars($id); ?>)</h2>
    <p>
        Status: <b><?php echo htmlspecialchars((string)$s['Status']); ?></b> |
        Class: <b><?php echo htmlspecialchars($className); ?></b> |
        Guardian: <?php echo htmlspecialchars((string)$s['Guardian_Information']); ?>
    </p>

    <h3>Subjects and Teachers (Class offers Subject, Teacher teaches Subject)</h3>
    <?php showTable($subjects, ['Subject', 'Teacher(s)']); ?>

    <h3>Exam Results (Generate, Evaluates)</h3>
    <?php showTable($results, ['Exam', 'Term', 'Subject', 'Marks', 'Grade', 'GPA']); ?>

    <h3>Attendance (Has)</h3>
    <?php showTable($attendance, ['Date', 'Status']); ?>

    <h3>Payment History (Makes Pay)</h3>
    <?php showTable($fees, ['Fee Type', 'Amount', 'Date', 'Status']); ?>
    <p>Total paid: <b><?php echo $total['Paid']; ?></b> | Total unpaid: <b><?php echo $total['Unpaid']; ?></b></p>

    <p><a href="manage.php?t=STUDENT">Back to Students</a></p>
</div>
</body>
</html>