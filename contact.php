<?php
// contact.php
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $message])) {
                $success = "Your message has been sent successfully! We will get back to you soon.";
            } else {
                $error = "There was an error sending your message. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<main style="padding-top: 150px; margin-bottom: 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px;">
            <div class="animate-on-scroll">
                <h1 style="font-size: 3.5rem; margin-bottom: 25px;">Let's <span style="color: var(--primary)">Connect</span>.</h1>
                <p style="font-size: 1.25rem; color: var(--text-dim); line-height: 1.8; margin-bottom: 60px;">
                    Have questions about a project? Or maybe you want a custom build? We're here to help you scaling your ideas.
                </p>
                
                <div style="display: flex; gap: 20px; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                         <div style="width: 50px; height: 50px; background: rgba(124, 77, 255, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                              <i data-lucide="mail" color="var(--primary)" size="24"></i>
                         </div>
                         <div>
                              <span style="display:block; font-size: 0.8rem; color: var(--text-dim);">Email Address</span>
                              <span style="font-weight: 700;">dilshanpriyadarshanadpd@gmail.com</span>
                         </div>
                    </div>
                </div>
            </div>

            <div class="animate-on-scroll">
                <form action="contact.php" method="POST" class="auth-form" style="max-width: 100%; border-radius: 30px;">
                    <h2 style="margin-bottom: 25px;">Leave a Message.</h2>
                    
                    <?php if ($success): ?>
                        <div style="background: rgba(0, 209, 255, 0.1); border: 1px solid var(--secondary); color: var(--secondary); padding: 15px; border-radius: 15px; margin-bottom: 25px; font-size: 0.95rem;">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div style="background: rgba(255, 64, 129, 0.1); border: 1px solid var(--accent); color: var(--accent); padding: 15px; border-radius: 15px; margin-bottom: 25px; font-size: 0.95rem;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="5" style="width: 100%; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-glass); padding: 15px; border-radius: 12px; color: white; outline: none;" placeholder="How can we help?" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; height: 55px; border-radius: 16px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
