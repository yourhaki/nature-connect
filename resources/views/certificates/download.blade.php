<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Appreciation</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin: 0; /* Remove default body margins */
            background-image: url('{{ $image }}');
            background-size: contain; /* Cover the entire page */
            background-repeat: no-repeat;
            display: flex; /* For vertical centering of content */
            justify-content: center; /* For horizontal centering of content */
            align-items: center; /* For vertical centering of content */
            min-height: 100vh; /* Ensure full viewport height */

        }
        .content {
            color: #000;
            padding: 40px;
            border-radius: 10px;
        }
        .recipient {
            font-size: 2.5em;
            font-weight: bold;
            margin-top: 294px;
            position: absolute;
            text-align: center;
            width: 90%;
        }
        .message {
            margin-top: 360px;
            font-size: .9em;
            width: 80%;
            text-align: center;
            margin-left: 80px;
            position: absolute;
        }
        .date {
            font-style: italic;
            font-size: 1.1em;
        }
        .signature {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="content">
        <p class="recipient">{{ $firstName }} {{ $lastName }}</p>
        <p class="message">For their outstanding participation and dedication in the <strong>{{ $title }}</strong> held on <strong>{{ $date }}</strong>. Your efforts have made a profound impact in creating a cleaner and greener future for future generations.</p>
    </div>
</body>
</html>