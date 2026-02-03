<!DOCTYPE html>
<html>
<head>
    <title>Class Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .report-container { max-width: 900px; margin: 0 auto; }
        .report-table th, .report-table td { vertical-align: middle; }
        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-after: always; }
            .card { border: none !important; box-shadow: none !important; }
            body { background-color: white; }
        }
    </style>
</head>
<body>
    <div class="container mt-3 mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print All</button>
        <a href="<?php echo BASE_URL; ?>/classes" class="btn btn-secondary">Back to Classes</a>
    </div>

    <?php foreach ($reports as $data): ?>
        <?php 
            // Extract variables for the included view (simulating scope)
            $student = $data['student'];
            $activeYear = $data['activeYear'];
            $activeTerm = $data['activeTerm'];
            $reportData = $data['reportData'];
            $attendance = $data['attendance'];
            $comments = $data['comments'];
            $position = $data['position'];
            $className = $data['class_name'];
        ?>
        
        <!-- We can reuse the structure of card.php or inline it here. 
             To avoid full HTML structure duplication (html, head, body tags in loop), 
             we should ideally have a partial. 
             For now, let's inline the card content to ensure it works smoothly in a loop.
        -->
        
        <div class="container report-container page-break">
            <div class="card mb-4">
                <div class="card-header bg-white text-center border-bottom-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <img src="<?php echo BASE_URL; ?>/img/logo.png" alt="Logo" style="height: 80px;">
                        <div class="text-center">
                            <h2 class="fw-bold text-uppercase">Springfield High School</h2>
                            <p class="mb-0">123 Education Lane, Knowledge City</p>
                            <p class="mb-0">Tel: +123 456 7890 | Email: info@springfield.edu</p>
                        </div>
                        <?php if (!empty($student['photo'])): ?>
                            <img src="<?php echo BASE_URL . '/' . htmlspecialchars($student['photo']); ?>" alt="Student Photo" style="height: 100px; width: 100px; object-fit: cover; border: 1px solid #ddd;">
                        <?php else: ?>
                            <div style="height: 100px; width: 100px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                                <i class="fas fa-user fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h4 class="text-uppercase mt-3 border-top border-bottom py-2">Student Terminal Report</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
                            <p class="mb-1"><strong>ID:</strong> <?php echo htmlspecialchars($student['username']); ?></p>
                            <p class="mb-1"><strong>Class:</strong> <?php echo htmlspecialchars($className ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="mb-1"><strong>Academic Year:</strong> <?php echo htmlspecialchars($activeYear['name']); ?></p>
                            <p class="mb-1"><strong>Term:</strong> <?php echo htmlspecialchars($activeTerm['name']); ?></p>
                            <p class="mb-1"><strong>Position:</strong> <?php echo htmlspecialchars($position); ?></p>
                        </div>
                    </div>

                    <table class="table table-bordered report-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Assessments</th>
                                <th>Total Score</th>
                                <th>Grade</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reportData as $subject => $subData): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($subject); ?></strong>
                                    <?php if($subData['code']): ?><br><small class="text-muted"><?php echo htmlspecialchars($subData['code']); ?></small><?php endif; ?>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0 small">
                                    <?php foreach ($subData['assessments'] as $assessment): ?>
                                        <li><?php echo htmlspecialchars($assessment['name']); ?>: <?php echo $assessment['score']; ?> / <?php echo $assessment['max']; ?></li>
                                    <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td class="fw-bold"><?php echo $subData['total_score']; ?></td>
                                <td><span class="badge bg-primary"><?php echo $subData['grade']; ?></span></td>
                                <td><?php echo htmlspecialchars($subData['remark'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">Attendance</div>
                                <div class="card-body">
                                    <p><strong>Days Opened:</strong> <?php echo $attendance['days_opened'] ?? '-'; ?></p>
                                    <p><strong>Days Present:</strong> <?php echo $attendance['days_present'] ?? '-'; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">Remarks</div>
                                <div class="card-body">
                                    <p><strong>Class Teacher:</strong> <?php echo htmlspecialchars($comments['teacher_comment'] ?? '-'); ?></p>
                                    <p><strong>Headmaster:</strong> <?php echo htmlspecialchars($comments['headmaster_comment'] ?? '-'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="row">
                            <div class="col-md-6">
                                <hr>
                                <p class="text-center">Class Teacher's Signature</p>
                            </div>
                            <div class="col-md-6">
                                <hr>
                                <p class="text-center">Principal's Signature</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</body>
</html>
