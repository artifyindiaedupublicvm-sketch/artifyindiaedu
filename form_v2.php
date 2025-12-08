<?php
// --- FORM PROCESSING CODE --- //
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $schoolName      = $_POST["schoolName"];
    $schoolAddress   = $_POST["schoolAddress"];
    $principal       = $_POST["principal"];
    $teacher         = $_POST["teacher"];
    $phone           = $_POST["phone"];
    $email           = $_POST["email"];
    $students        = $_POST["students"];
    $location        = $_POST["location"];
    $fromDate        = $_POST["fromDate"];
    $toDate          = $_POST["toDate"];
    $ageGroup        = $_POST["ageGroup"];

    // Format the data to save
    $entry = "------------------------------\n" .
             "School Name: $schoolName\n" .
             "School Address: $schoolAddress\n" .
             "Principal: $principal\n" .
             "Teacher-in-Charge: $teacher\n" .
             "Phone: $phone\n" .
             "Email: $email\n" .
             "Students Participating: $students\n" .
             "Location: $location\n" .
             "Date: $fromDate to $toDate\n" .
             "Age Group: $ageGroup\n" .
             "Submitted On: " . date("Y-m-d H:i:s") . "\n" .
             "------------------------------\n\n";

    // Save to a file (data.txt)
    file_put_contents("data.txt", $entry, FILE_APPEND);

    // Show success message
    $message = "Form submitted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ARTIFY INDIA</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        background: #000;
        color: white;
        overflow-x: hidden;

        background-image:
            radial-gradient(circle at top left, rgba(255, 215, 0, 0.15), transparent 60%),
            radial-gradient(circle at bottom right, rgba(255, 215, 0, 0.15), transparent 60%);
        background-size: 60% 60%;
    }

    .header {
        text-align: center;
        padding: 30px 10px 10px;
        font-size: 45px;
        font-family: "Playfair Display", serif;
        color: gold;
        text-transform: uppercase;
        letter-spacing: 3px;
        text-shadow: 0 0 10px gold;
    }

    .sub-title {
        text-align: center;
        color: #f0d788;
        margin-top: -10px;
        font-size: 16px;
        letter-spacing: 1px;
        opacity: 0.9;
    }

    .intro-box {
        width: 85%;
        margin: 40px auto 20px;
        padding: 18px 22px;
        background: rgba(255, 215, 0, 0.07);
        border-left: 4px solid gold;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.25);
    }
    .intro-box p {
        color: gold;
        font-size: 17px;
        line-height: 1.7;
    }

    .contact-info {
        width: 85%;
        margin: 10px auto 20px;
        padding: 15px 22px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid gold;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(255,215,0,0.25);
        font-size: 16px;
        color: #f0d788;
        line-height: 1.8;
    }

    .corner-mandala {
        position: absolute;
        width: 180px;
        opacity: 0.18;
    }
    #top-left { top: 0; left: 0; }
    #bottom-right { bottom: 0; right: 0; transform: rotate(180deg); }

    .form-container {
        width: 85%;
        margin: 20px auto 60px;
        padding: 30px 25px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        border: 1px solid rgba(255, 215, 0, 0.4);
        backdrop-filter: blur(10px);
        box-shadow: 0 0 25px rgba(255, 215, 0, 0.25);
    }

    .form-title {
        font-family: "Playfair Display", serif;
        font-size: 30px;
        color: gold;
        text-shadow: 0 0 10px gold;
        margin-bottom: 20px;
    }

    label {
        color: gold;
        font-size: 17px;
        font-weight: 500;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        background: rgba(0,0,0,0.55);
        border: 1px solid gold;
        color: white;
        margin-bottom: 15px;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #ffea8a;
        box-shadow: 0 0 10px gold;
    }

    .btn {
        width: 100%;
        padding: 14px;
        background: gold;
        color: black;
        border: none;
        font-size: 18px;
        border-radius: 12px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #ffdd55;
        transform: scale(1.02);
    }
</style>
</head>

<body>

<?php if (!empty($message)) { ?>
    <p style="text-align:center; color:lightgreen; font-size:20px;">
        ✅ <?php echo $message; ?>
    </p>
<?php } ?>

<img src="https://upload.wikimedia.org/wikipedia/commons/4/49/Mandala_alternative.svg" class="corner-mandala" id="top-left">
<img src="https://upload.wikimedia.org/wikipedia/commons/4/49/Mandala_alternative.svg" class="corner-mandala" id="bottom-right">

<div class="header">ARTIFY INDIA</div>
<div class="sub-title">Celebrating India’s art & culture • School exhibitions & trade fairs</div>

<div class="intro-box">
    <p>
        We organise exhibitions and trade fairs across schools to celebrate India’s rich art and culture,
        discovering young talents and nurturing their love for our timeless traditional beauty.
    </p>
</div>

<div class="contact-info">
    <b>Address:</b> 12, Decker's Lane, Kolkata – 711006<br>
    <b>Email ID:</b> Artify.India@email.com<br>
    <b>Phone No.:</b> 9903163416
</div>

<div class="form-container">
    <div class="form-title">School Participation Form</div>

    <form method="POST" action="">

        <label>School Name</label>
        <input type="text" name="schoolName" required>

        <label>School Address</label>
        <input type="text" name="schoolAddress" required>

        <label>Name of Principal</label>
        <input type="text" name="principal" required>

        <label>Name of Teacher-in-Charge</label>
        <input type="text" name="teacher" required>

        <label>Phone Number</label>
        <input type="number" name="phone" required>

        <label>Email ID</label>
        <input type="email" name="email" required>

        <label>Number of Students Participating</label>
        <input type="number" name="students" required>

        <label>Desired Location</label>
        <input type="text" name="location" required>

        <label>Desired Date (From – To)</label>

        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <div style="flex: 1;">
                <label style="font-size: 14px; color: #ffcc33;">From</label>
                <input type="date" name="fromDate" required>
            </div>

            <div style="flex: 1;">
                <label style="font-size: 14px; color: #ffcc33;">To</label>
                <input type="date" name="toDate" required>
            </div>
        </div>

        <label>Age Group</label>
        <select name="ageGroup" required>
            <option>Select Age Group</option>
            <option>5–8 years</option>
            <option>9–12 years</option>
            <option>13–16 years</option>
            <option>17–19 years</option>
        </select>

        <button class="btn">Submit Form</button>
    </form>
</div>

<p style="
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 600;
    color: #ffcc66;
    text-align: center;
    margin-top: 25px;
    letter-spacing: 0.5px;
    text-shadow: 0 0 6px rgba(255, 204, 102, 0.4);
">
    For further enquiry, please feel free to contact us through the Email ID or Phone Number provided.
</p>

</body>
</html>