<!DOCTYPE html>
<html>
<head>
    <title>Student Report Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Times New Roman', Times, serif;
        }
        .report-card {
            background: white;
            max-width: 800px;
            margin: 20px auto;
            padding: 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .school-name {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 18px;
            margin-top: 10px;
            font-weight: bold;
        }
        .student-info {
            margin-bottom: 30px;
        }
        .student-info table {
            width: 100%;
        }
        .student-info td {
            padding: 5px;
        }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .results-table th, .results-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .results-table th {
            background-color: #f0f0f0;
        }
        .results-table td.subject-col {
            text-align: left;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            text-align: center;
            padding-top: 5px;
        }
        @media print {
            body {
                background: none;
            }
            .report-card {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container no-print mt-3 mb-3 text-center">
        <button class="btn btn-primary" onclick="window.print()">Print Report</button>
        <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="report-card">
        <div class="header">
            <div class="school-name">School Management System</div>
            <div class="small">123 Education Lane, Knowledge City</div>
            <div class="report-title">STUDENT REPORT CARD</div>
            <div><?php echo htmlspecialchars($activeTerm['name']); ?> - <?php echo htmlspecialchars($activeYear['name']); ?></div>
        </div>

        <div class="student-info">
            <table>
                <tr>
                    <td><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                    <td><strong>Admission No:</strong> <?php echo htmlspecialchars($student['username']); // Assuming username is admission no ?></td>
                </tr>
                <tr>
                    <td><strong>Class:</strong> <?php echo htmlspecialchars($reportData[0]['class_name'] ?? 'N/A'); ?></td>
                    <td><strong>Date:</strong> <?php echo date('d-M-Y'); ?></td>
                </tr>
            </table>
        </div>

        <table class="results-table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Class Score (30%)</th>
                    <th>Exam Score (70%)</th>
                    <th>Total (100%)</th>
                    <th>Grade</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr>
                        <td colspan="6">No results found for this term.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reportData as $row): ?>
                        <tr>
                            <td class="subject-col"><?php echo htmlspecialchars($row['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['class_score'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['exam_score'] ?? '-'); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['total_score'] ?? '-'); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['grade'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['remark'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="footer">
            <div>
                <div class="signature-line">Class Teacher's Signature</div>
            </div>
            <div>
                <div class="signature-line">Principal's Signature</div>
            </div>
        </div>
    </div>
</body>
</html>
