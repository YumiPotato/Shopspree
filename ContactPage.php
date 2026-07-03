<?php
require_once('Functions.php');

if (!isset($_SESSION['user'])) {
    alert('danger', 'Please log in first to enter the contact form!');
    header("Location: SignInUpPage.php");
    exit;
}

$user = $_SESSION['user'];

require_once('Header.php');
?>

<div class="container mt-5">
    <h2>Contact Us</h2>
    <form method="post" action="SubmitFeedback.php">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" 
                   value="<?= htmlspecialchars($user['FName'] . ' ' . $user['LName']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" 
                   value="<?= htmlspecialchars($user['Email']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Send Feedback</button>
        </div>
    </form>
</div>

<?php
require_once('Footer.php');
?>
