
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farm Project Contact Enquiry</title>
</head>

<body style="font-family:Arial,sans-serif;
             background:#f8f7eb;
             padding:25px;
             color:#203820;">

    <div style="max-width:650px;
                background:white;
                padding:30px;
                margin:auto;
                border-radius:15px;">

        <h2 style="color:#365b28;">
            THE FARM PROJECT
        </h2>

        <h3>New Contact Enquiry</h3>

        <p><strong>Name:</strong>
            {{ $contact['name'] }}
        </p>

        <p><strong>Email:</strong>
            {{ $contact['email'] }}
        </p>

        <p><strong>Phone:</strong>
            {{ $contact['phone'] ?? 'Not provided' }}
        </p>

        <p><strong>Business:</strong>
            {{ $contact['business'] ?? 'Not provided' }}
        </p>

        <p><strong>Topic:</strong>
            {{ $contact['topic'] }}
        </p>

        <h3>Message</h3>

        <div style="background:#f4f7ec;
                    padding:15px;
                    border-radius:10px;
                    white-space:pre-wrap;
                    overflow-wrap:anywhere;">
            {{ $contact['message'] }}
        </div>

        <hr>

        <p style="font-size:12px;color:#777;">
            Sent from The Farm Project Contact Us page.
        </p>

    </div>

</body>
</html>
