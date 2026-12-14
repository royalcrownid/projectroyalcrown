<!DOCTYPE html>
<html>
<head>
    <title>New Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>New Inquiry from Website</h2>
    <p><strong>Name:</strong> {{ $data['first_name'] }} {{ $data['last_name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
    
    <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #004386;">
        <strong>Message:</strong><br>
        {!! nl2br(e($data['message'])) !!}
    </div>
</body>
</html>
