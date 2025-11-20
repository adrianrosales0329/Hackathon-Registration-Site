<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register For Hackathon NOW</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1> Registration Form </h1>
        <form method="POST" action="submit,php">
            <label>name:</label><br>
            <input type="text" name="name" required><br><br>

            <label>EPCC Email</label><br>
            <input type="email" name="email" required><br><br>

            <label>Track:</label><br>
            <select name="Track" required<br>
                <option value="web">Web</option>
                <option value="Cyber">Cyber</option>
                <option value="Data">Data</option>
    </select>

            <label>Tshirt Size:</label><br>
            <select name="Tshirt name" required<br>
                <option value="S">Small</option>
                <option value="M">Medium</option>
                <option value="L">Large</option>
                <option value="XL">X-Large</option>
</select>

            <input type="checkbox" name="laptop"> I need a loaner laptop</label><br><br>

            <button type="submit">Submit Registration Form</button><br>

            <a href="index.html">Back Home</a>
</body>
</html>