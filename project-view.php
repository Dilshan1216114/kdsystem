<?php
// project-view.php
include 'includes/db_connect.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: projects.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
} catch (PDOException $e) {
    $project = null;
}

if (!$project) {
    echo "<main style='padding-top: 150px; text-align: center;'><h1>Project not found.</h1><a href='projects.php' class='btn-primary' style='margin-top: 20px;'>Back to Collections</a></main>";
    include 'includes/footer.php';
    exit;
}
?>

<main style="padding-top: 150px; margin-bottom: 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 60px;">
            <div class="animate-on-scroll">
                <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 30px; overflow: hidden; margin-bottom: 40px;">
                    <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" style="width: 100%; height: auto; display: block;">
                </div>
                
                <h2 style="font-size: 2.2rem; margin-bottom: 25px;">Description.</h2>
                <div style="color: var(--text-dim); line-height: 1.8; font-size: 1.1rem; white-space: pre-wrap;"><?php echo htmlspecialchars($project['description']); ?></div>
            </div>

            <div class="animate-on-scroll">
                <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 30px; padding: 40px; position: sticky; top: 110px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                       <span style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--primary); font-weight: 700;">
                           <?php echo htmlspecialchars($project['category']); ?>
                       </span>
                    </div>
                    <h1 style="font-size: 2.5rem; margin-bottom: 15px;"><?php echo htmlspecialchars($project['title']); ?></h1>
                    
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <i data-lucide="shield-check" color="var(--secondary)" size="18"></i>
                        <span style="font-size: 0.9rem; color: var(--secondary); font-weight: 600;">Secure Checkout Verified</span>
                    </div>
                    
                    <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-glass); border-radius: 20px; padding: 25px; margin-bottom: 40px;">
                        <span style="display: block; font-size: 0.9rem; color: var(--text-dim); margin-bottom: 15px;">One-time payment</span>
                        <div class="price" style="font-size: 3rem;">$<?php echo number_format($project['price'], 2); ?></div>
                    </div>
                    
                    <?php 
                    $whatsapp_num = "94701216114";
                    $wa_message = "Hello KD System! I'm interested in the project: " . $project['title'] . " ($" . number_format($project['price'], 2) . "). Please provide me with the access details.";
                    $wa_url = "https://wa.me/" . $whatsapp_num . "?text=" . urlencode($wa_message);
                    ?>
                    <a href="<?php echo $wa_url; ?>" target="_blank" class="btn-primary" style="width: 100%; border-radius: 18px; padding: 20px; font-size: 1.2rem; text-align: center; display: flex; align-items: center; justify-content: center; gap: 12px;">
                        <i data-lucide="message-circle" size="24"></i> Get Instant Access
                    </a>
                    
                    <div style="margin-top: 40px; border-top: 1px solid var(--border-glass); padding-top: 30px;">
                        <h4 style="margin-bottom: 20px;">What's included:</h4>
                        <ul style="list-style: none;">
                            <li style="display: flex; gap: 12px; margin-bottom: 15px; color: var(--text-dim); font-size: 0.95rem;">
                                <i data-lucide="check-circle" color="var(--primary)" size="18"></i> Full Source Code
                            </li>
                            <li style="display: flex; gap: 12px; margin-bottom: 15px; color: var(--text-dim); font-size: 0.95rem;">
                                <i data-lucide="check-circle" color="var(--primary)" size="18"></i> Documentation Included
                            </li>
                            <li style="display: flex; gap: 12px; margin-bottom: 15px; color: var(--text-dim); font-size: 0.95rem;">
                                <i data-lucide="check-circle" color="var(--primary)" size="18"></i> 6 Months Support
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
