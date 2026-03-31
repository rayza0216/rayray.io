<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Builder - Personal Informatations</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
              --primary: #2563eb; 
              --bg: #305c87; 
              --text: #162234; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); padding: 40px 20px; }
        .container { max-width: 500px; margin: 0 auto; background:  #818fad; padding: 40px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 40px; }
        .accent { color: var(--primary); }
        .form-group { margin-bottom: 20px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .section { margin: 30px 0; padding: 20px; border: 1px solid #f1f5f9; border-radius: 8px; background: #fdfdfd; }
        .section-title { margin-top: 0; color: var(--primary); border-bottom: 2px solid #eff6ff; padding-bottom: 10px; }
        .submit-btn { width: 100%; background: var(--primary); color: white; padding: 16px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: background 0.2s; }
        .submit-btn:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><span class="accent">CV</span> Builder</h1>
            <p>Personal Information</p>
        </div>

        <form action="generate_cv.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required placeholder="John Doe">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" required placeholder="+63 912 345 6789">
                </div>
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" required placeholder="City, Philippines">
            </div>

            <div class="form-group">
                <label>Job Position</label>
                <input type="text" name="position" required placeholder="Software Engineer">
            </div>

            <div class="form-group">
                <label>Profile Summary</label>
                <textarea name="summary" rows="4" required></textarea>
            </div>

            <div class="section">
                <h3 class="section-title">Education</h3>
                <input type="text" name="school" required placeholder="University Name" style="margin-bottom:15px">
                <textarea name="edu_details" rows="3" placeholder="Details/Achievements" style="margin-top:15px"></textarea>
            </div>

           
            <div class="form-group">
                <label>Skills (One per line or comma separated)</label>
                <textarea name="skills" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="profile_picture" accept="image/*" required>
            </div>

            <button type="submit" class="submit-btn">Generate Professional CV</button>
        </form>
    </div>
</body>
</html>