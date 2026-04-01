<?php
/**
 * view_feedback.php
 * ──────────────────────────────────────
 * Admin page that retrieves and displays
 * all submitted feedback from the database.
 */

require_once 'php/db_config.php';

// Open DB connection
$conn = createConnection();

// ── Fetch all feedback, newest first ──
$sql    = "SELECT * FROM feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);

// ── Calculate stats ──
$totalFeedbacks = $result ? $result->num_rows : 0;

// Average overall rating across all rating columns
$sqlAvg = "SELECT 
              AVG((teaching_quality + communication + punctuality + knowledge + engagement) / 5) AS overall_avg,
              COUNT(DISTINCT teacher_name) AS total_teachers,
              COUNT(DISTINCT subject) AS total_subjects
           FROM feedback";
$statsResult = $conn->query($sqlAvg);
$stats       = $statsResult ? $statsResult->fetch_assoc() : null;
$overallAvg  = $stats ? round($stats['overall_avg'], 1) : 'N/A';
$totalTeachers = $stats['total_teachers'] ?? 0;

$conn->close();

/**
 * renderStars($rating)
 * Returns filled and empty star characters
 * based on the integer rating (1-5).
 */
function renderStars($rating) {
    $filled = str_repeat('★', $rating);       // ★ for filled
    $empty  = str_repeat('☆', 5 - $rating);   // ☆ for empty
    return $filled . $empty;
}

/**
 * calcAvg($row)
 * Calculates the average rating for one feedback row.
 */
function calcAvg($row) {
    $sum = $row['teaching_quality'] + $row['communication'] +
           $row['punctuality'] + $row['knowledge'] + $row['engagement'];
    return round($sum / 5, 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Feedbacks – EduPulse</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="header-inner">
      <div class="logo">
        <span class="logo-icon">🎓</span>
        <span class="logo-text">EduPulse</span>
      </div>
      <nav>
        <a href="index.html" class="nav-link">Submit Feedback</a>
        <a href="view_feedback.php" class="nav-link active">View Feedbacks</a>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1>All <span class="accent">Feedbacks</span></h1>
      <p>Overview of all submitted student feedback records.</p>
    </div>
    <div class="hero-decoration">
      <div class="deco-circle c1"></div>
      <div class="deco-circle c2"></div>
    </div>
  </section>

  <!-- Main Content -->
  <div class="view-wrap">

    <!-- Page heading -->
    <h2 class="page-heading">Feedback Records</h2>
    <p class="page-sub">Total <?php echo $totalFeedbacks; ?> feedback(s) submitted</p>

    <!-- ── Stats Row ── -->
    <div class="stats-row">
      <div class="stat-box">
        <div class="stat-num"><?php echo $totalFeedbacks; ?></div>
        <div class="stat-label">Total Feedbacks</div>
      </div>
      <div class="stat-box">
        <div class="stat-num"><?php echo $overallAvg; ?></div>
        <div class="stat-label">Average Rating</div>
      </div>
      <div class="stat-box">
        <div class="stat-num"><?php echo $totalTeachers; ?></div>
        <div class="stat-label">Teachers Reviewed</div>
      </div>
    </div>

    <!-- ── Feedback Table ── -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Teacher</th>
            <th>Subject</th>
            <th>Teaching</th>
            <th>Comms</th>
            <th>Punct.</th>
            <th>Know.</th>
            <th>Engage.</th>
            <th>Avg</th>
            <th>Comments</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>

          <?php if ($totalFeedbacks === 0): ?>
            <!-- No records found -->
            <tr>
              <td colspan="12">
                <div class="no-records">
                  <div class="icon">📭</div>
                  <p>No feedback submitted yet. Be the first!</p>
                </div>
              </td>
            </tr>

          <?php else: ?>
            <?php 
            // Re-open connection to loop through results
            $conn2   = createConnection();
            $result2 = $conn2->query("SELECT * FROM feedback ORDER BY submitted_at DESC");
            $i = 1; // row counter

            while ($row = $result2->fetch_assoc()):
              $avg = calcAvg($row);
            ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><?php echo htmlspecialchars($row['student_name']); ?></td>
              <td><?php echo htmlspecialchars($row['teacher_name']); ?></td>
              <td><?php echo htmlspecialchars($row['subject']); ?></td>
              <td>
                <span class="stars-display">
                  <?php echo renderStars($row['teaching_quality']); ?>
                </span>
              </td>
              <td>
                <span class="stars-display">
                  <?php echo renderStars($row['communication']); ?>
                </span>
              </td>
              <td>
                <span class="stars-display">
                  <?php echo renderStars($row['punctuality']); ?>
                </span>
              </td>
              <td>
                <span class="stars-display">
                  <?php echo renderStars($row['knowledge']); ?>
                </span>
              </td>
              <td>
                <span class="stars-display">
                  <?php echo renderStars($row['engagement']); ?>
                </span>
              </td>
              <td>
                <span class="avg-badge">⭐ <?php echo $avg; ?></span>
              </td>
              <td>
                <div class="comment-cell" title="<?php echo htmlspecialchars($row['comments']); ?>">
                  <?php echo htmlspecialchars($row['comments']); ?>
                </div>
              </td>
              <td>
                <?php 
                  // Format date nicely: "15 Jan 2024"
                  echo date('d M Y', strtotime($row['submitted_at'])); 
                ?>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php $conn2->close(); ?>

          <?php endif; ?>

        </tbody>
      </table>
    </div><!-- /table-wrap -->

  </div><!-- /view-wrap -->

  <!-- Footer -->
  <footer class="site-footer">
    <p>EduPulse Feedback System &copy; 2024 &nbsp;|&nbsp; Built for learning purposes</p>
  </footer>

</body>
</html>
