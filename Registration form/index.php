<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Workshop Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 500px;
      background-color: white;
      padding: 25px;
      margin: 50px auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #333;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    input[type=text],
    input[type=email],
    input[type=password],
    input[type=tel],
    input[type=date],
    input[type=number],
    textarea,
    select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    input[type=radio],
    input[type=checkbox] {
      margin-right: 5px;
    }

    textarea {
      resize: vertical;
      height: 60px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      margin-top: 15px;
      cursor: pointer;
    }

    button:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Registration Form</h2>
    <form>
      <label>First Name:</label>
      <input type="text" name="first_name" required>

      <label>Last Name:</label>
      <input type="text" name="last_name" required>

      <label>Username:</label>
      <input type="text" name="username" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <label>Confirm Password:</label>
      <input type="password" name="confirm_password" required>

      <label>Phone Number:</label>
      <input type="tel" name="phone_number">

      <label>Gender:</label>
      <input type="radio" name="gender" value="Male"> Male
      <input type="radio" name="gender" value="Female"> Female
      <input type="radio" name="gender" value="Other"> Other

      <label>Date of Birth:</label>
      <input type="date" name="dob">

      <label>Address:</label>
      <textarea name="address"></textarea>

      <label>City:</label>
      <input type="text" name="city">

      <label>State:</label>
      <input type="text" name="state">

      <label>Country:</label>
      <select name="country">
        <option value="">Select Country</option>
        <option>India</option>
        <option>USA</option>
        <option>UK</option>
      </select>

      <label>Pincode:</label>
      <input type="number" name="pincode">

      <label>Occupation:</label>
      <input type="text" name="occupation">

      <label>Education:</label>
      <input type="text" name="education">

      <label>Skills:</label>
      <input type="text" name="skills">

      <label>Profile Picture:</label>
      <input type="file" name="profile_picture">

      <label>
        <input type="checkbox" name="terms" required> I agree to the Terms & Conditions
      </label>

      <button type="submit">Register</button>
    </form>
  </div>

</body>
</html>
