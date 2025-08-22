<?php
require 'saral_yatri.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'] ?? '';
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE phone = ?");
$check->execute([$phone]);

if ($check->rowCount() > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Phone number already registered'
    ]);
    exit;
}

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
if ($stmt->execute([$name, $phone, $email, $password])) {
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed'
    ]);
}
app.post('/register', async (req, res) => {
    try {
        const email = req.body.email.trim().toLowerCase();
        const existingUser = await User.findOne({ email });

        if (existingUser) {
            return res.status(400).json({ error: "Email already in use" });
        }

        // Proceed with password hashing and user creation...
        const hashedPassword = await bcrypt.hash(req.body.password, 10);

        const user = new User({
            name: req.body.name,
            email,
            password: hashedPassword,
            // other fields...
        });

        await user.save();
        res.status(201).json({ message: "User registered successfully" });

    } catch (error) {
        console.error(error);
        res.status(500).json({ error: "Server error" });
    }
});

?>