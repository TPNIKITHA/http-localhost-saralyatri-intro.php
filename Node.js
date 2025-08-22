app.post('/logout', (req, res) => {
    // Invalidate session or token
    res.clearCookie('authToken');  // If using cookies
    res.status(200).send({ message: 'Logged out successfully' });
});
const existingUser = await User.findOne({ email: req.body.email.trim().toLowerCase() });
if (existingUser) {
  return res.status(400).json({ error: "Email already in use" });
}
