<!--<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Feedback Form</title>
  <link rel="stylesheet" href="feedbackcss.css" />
</head>
<body>
  <h1>User Feedback Form</h1>


  <div id="greeting" aria-live="polite"></div>

  <form id="feedbackForm" action="feedbackp2.php" method="POST" novalidate>

    <label for="username">Username:</label>
    <input type="text" id="username" placeholder="Enter your username" autocomplete="username" />

     Password 
    <label for="password">Password:</label>
    <input type="password" id="password" placeholder="Enter your password" autocomplete="current-password" />

     Gender 
    <label>Gender:</label>
    <div class="gender-options">
      <input type="radio" id="male" name="gender[]" value="male" />
      <label for="male">Male</label>

      <input type="radio" id="female" name="gender[]" value="female" />
      <label for="female">Female</label>

      <input type="radio" id="other" name="gender[]" value="other" />
      <label for="other">Other</label>
    </div>

     Feedback 
    <label for="message">Your Feedback:</label>
    <textarea id="message" rows="4" placeholder="Write your feedback here..." maxlength="12"></textarea>
    <div id="charCounter" class="counter">0 / 500</div>

     Inline place for feedback messages (errors / success) 
    <p id="feedbackMessage" class="message" aria-live="polite"></p>

     Submit Button 
    <button type="submit" id="sendBtn">Send Feedback</button>
  </form>

  
</body>
</html>

 ATELIER 5 FULL SOLUTION (HTML + PHP) -->
<!-- ===================== HTML FILE: feedback.html ===================== -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Feedback Form</title>
  <link rel="stylesheet" href="feedbackcss.css" />
</head>
<body>
  <h1>User Feedback Form</h1>

  <!-- Display session welcome + cookie message -->
  <?php
    session_start();
    if (!empty($_SESSION["last_username"])) {
        echo "<p style='color:green;'>👋 Welcome back, <strong>" . htmlspecialchars($_SESSION["last_username"]) . "</strong>!</p>";
    }

    if (!empty($_COOKIE["last_satisfaction"])) {
        echo "<p style='color:blue;'>⭐ Last time you rated us as: <strong>" . htmlspecialchars($_COOKIE["last_satisfaction"]) . "</strong></p>";
    }
  ?>

  <form id="feedbackForm" action="feedbackp2.php" method="POST" enctype="multipart/form-data">
    <!-- Username -->
    <label for="username">Username:</label>
    <input type="text" name="username" id="username" placeholder="Enter your username" />

    <!-- Password -->
    <label for="password">Password:</label>
    <input type="password" name="password" id="password" placeholder="Enter your password" />

    <!-- Gender -->
    <label>Gender:</label>
    <div class="gender-options">
      <input type="radio" id="male" name="gender" value="Male" /> <label for="male">Male</label>
      <input type="radio" id="female" name="gender" value="Female" /> <label for="female">Female</label>
      <input type="radio" id="other" name="gender" value="Other" /> <label for="other">Other</label>
    </div>

    <!-- Satisfaction -->
    <label for="satisfaction">How satisfied are you?</label>
    <select name="satisfaction" id="satisfaction">
      <option value="Good">Good</option>
      <option value="Neutral">Neutral</option>
      <option value="Bad">Bad</option>
    </select>

    <!-- Feedback -->
    <label for="message">Your Feedback:</label>
    <textarea name="message" id="message" rows="4" placeholder="Write your feedback here..."></textarea>

    <!-- File Upload -->
    <label for="attachment">Upload a file (jpg, png, pdf):</label>
    <input type="file" name="attachment" id="attachment" />

    <!-- Submit Button -->
    <button type="submit" id="sendBtn">Send Feedback</button>
  </form>
</body>
</html>
