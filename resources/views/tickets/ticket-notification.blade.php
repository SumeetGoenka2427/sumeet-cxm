<!DOCTYPE html>
<html>

<head>
    <title>Ticket Notification</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2 style="color: #007bff;">New Ticket Created</h2>

    <p>A new ticket has been created with the following details:</p>

    <ul>
        <li><strong>Subject:</strong> {{ $data['client_subject'] }}</li>
        <li><strong>Priority:</strong> {{ ucfirst($data['priority']) }}</li>
        <li><strong>Issue Type:</strong> {{ ucfirst($data['issue_type']) }}</li>
        <li><strong>Client Email:</strong> {{ $data['client_email'] }}</li>
    </ul>

    <p>Issue Details:</p>
    <blockquote style="background: #f8f9fa; padding: 10px; border-left: 4px solid #007bff;">
        {{ $data['issue_details'] }}
    </blockquote>

    <p>We will review your ticket and get back to you as soon as possible.</p>

    <p>Best regards,</p>
    <p><strong>SurveyCXM Support Team</strong></p>
</body>

</html>
