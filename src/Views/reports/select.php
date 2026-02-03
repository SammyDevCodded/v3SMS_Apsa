<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Report Card</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; }
        input, select { padding: 0.5rem; width: 100%; max-width: 300px; }
        button { padding: 0.5rem 1rem; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Generate Report Card</h1>
    <a href="<?php echo BASE_URL; ?>/dashboard">Back to Dashboard</a>

    <form action="<?php echo BASE_URL; ?>/report-card" method="GET" style="margin-top: 2rem;">
        <div class="form-group">
            <label>Student ID</label>
            <input type="number" name="student_id" required placeholder="Enter Student ID">
        </div>
        <div class="form-group">
            <label>Academic Year ID</label>
            <input type="number" name="year_id" required placeholder="Enter Year ID">
        </div>
        <div class="form-group">
            <label>Term ID</label>
            <input type="number" name="term_id" required placeholder="Enter Term ID">
        </div>
        <button type="submit">Generate</button>
    </form>
</body>
</html>
