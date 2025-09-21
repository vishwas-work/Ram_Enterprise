<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; border: 1px solid #ddd; border-radius: 5px; max-width: 600px; margin: 20px auto; background-color: #f9f9f9; }
        h2 { color: #1a2a6c; border-bottom: 2px solid #fdbb2d; padding-bottom: 10px; }
        p { margin-bottom: 15px; }
        strong { color: #555; min-width: 80px; display: inline-block; }
        blockquote { background-color: #fff; border-left: 4px solid #ccc; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Inquiry from Website</h2>
        <p><strong>Name:</strong> <?= esc($name) ?></p>
        <p><strong>Email:</strong> <?= esc($emailFrom) ?></p>
        <p><strong>Phone:</strong> <?= esc($phone) ?></p>
        <p><strong>Message:</strong></p>
        <blockquote><?= nl2br(esc($comments ?? '')) ?></blockquote>
    </div>
</body>
</html>
