<?php
// index.php
include 'includes/header.php';

// Fetch 3 featured projects
try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    $projects = [];
}
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <h1 class="animate-on-scroll">Crafted with <span style="background: linear-gradient(to right, #7c4dff, #ff4081); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Precision</span>,<br>Built for Results.</h1>
        <p class="animate-on-scroll">Premium digital projects with cutting-edge UI/UX and industry-leading security. Sell your creations on the most elegant marketplace.</p>
        <div class="hero-btns animate-on-scroll">
            <a href="projects.php" class="btn-primary" style="padding: 18px 45px; font-size: 1.1rem; border-radius: 20px;">Explore Projects</a>
            <a href="about.php" class="btn-primary" style="background: transparent; border: 1px solid var(--border-glass); margin-left: 15px; padding: 18px 45px; font-size: 1.1rem; border-radius: 20px;">Learn More</a>
        </div>
    </section>

    <!-- Featured Projects -->
    <section>
        <div style="max-width: 1200px; margin: 0 auto 50px; padding: 0 20px;">
            <h2 style="font-size: 2.5rem; margin-bottom: 10px;">New Arrivals.</h2>
            <p style="color: var(--text-dim); font-size: 1.1rem;">Explore the latest additions to our curated collection.</p>
        </div>
        
        <div class="projects-grid">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card animate-on-scroll">
                        <div class="img-container">
                            <img src="<?php echo h($project['image_url']); ?>" alt="<?php echo h($project['title']); ?>">
                        </div>
                        <h3 style="margin-bottom: 8px;"><?php echo h($project['title']); ?></h3>
                        <p><?php echo h(substr($project['description'], 0, 100)); ?>...</p>
                        <div class="project-footer">
                            <span class="price"><?php echo format_price($project['price']); ?></span>
                            <a href="project-view.php?id=<?php echo $project['id']; ?>" class="btn-primary" style="padding: 10px 20px; border-radius: 12px; font-size: 0.9rem;">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Dummy cards if no projects in DB yet -->
                <?php for($i=1; $i<=3; $i++): ?>
                <div class="project-card animate-on-scroll">
                    <div class="img-container" style="background: rgba(124, 77, 255, 0.1); display:flex; align-items:center; justify-content:center;">
                        <i data-lucide="layout" stroke-width="1" size="64" color="var(--primary)"></i>
                    </div>
                    <h3 style="margin-bottom: 8px;">Premium Template #<?php echo $i; ?></h3>
                    <p>Modern dashboard template with full dark mode support, glassmorphism, and responsive design.</p>
                    <div class="project-footer">
                        <span class="price">$49.00</span>
                        <a href="projects.php" class="btn-primary" style="padding: 10px 20px; border-radius: 12px; font-size: 0.9rem;">Get Started</a>
                    </div>
                </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section style="background: rgba(255, 255, 255, 0.02); padding: 100px 20px; border-top: 1px solid var(--border-glass);">
        <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
            <h2 style="font-size: 3rem; margin-bottom: 60px;">Why KD System?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
                <div class="animate-on-scroll">
                    <div style="width: 70px; height: 70px; background: rgba(124, 77, 255, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                        <i data-lucide="shield-check" color="var(--primary)" size="32"></i>
                    </div>
                    <h3>Max Security</h3>
                    <p style="color: var(--text-dim); margin-top: 10px;">Every project is audited for security vulnerabilities and follows best practices.</p>
                </div>
                <div class="animate-on-scroll">
                    <div style="width: 70px; height: 70px; background: rgba(0, 209, 255, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                        <i data-lucide="zap" color="var(--secondary)" size="32"></i>
                    </div>
                    <h3>Ultra Performance</h3>
                    <p style="color: var(--text-dim); margin-top: 10px;">Optimized code and lightweight design ensure blazing fast loading speeds.</p>
                </div>
                <div class="animate-on-scroll">
                    <div style="width: 70px; height: 70px; background: rgba(255, 64, 129, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                        <i data-lucide="palette" color="var(--accent)" size="32"></i>
                    </div>
                    <h3>Stunning UI/UX</h3>
                    <p style="color: var(--text-dim); margin-top: 10px;">Modern aesthetics inspired by the world's most premium digital products.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
