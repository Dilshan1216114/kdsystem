<?php
// projects.php
include 'includes/db_connect.php';
include 'includes/header.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'All';

try {
    if ($category === 'All') {
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE category = ? ORDER BY created_at DESC");
        $stmt->execute([$category]);
    }
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    $projects = [];
}
?>

<main style="padding-top: 150px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">Browse Collections.</h1>
        
        <!-- Category Filters -->
        <div style="display: flex; gap: 15px; margin-bottom: 50px; overflow-x: auto; padding-bottom: 10px;">
            <?php 
            $categories = ['All', 'Web App', 'Mobile App', 'Scripts', 'Templates', 'UI Kits'];
            foreach($categories as $cat): 
                $active = ($category === $cat) ? 'background: var(--primary); color: white; border-color: var(--primary);' : '';
            ?>
                <a href="projects.php?category=<?php echo urlencode($cat); ?>" 
                   class="btn-primary" 
                   style="background: transparent; border: 1px solid var(--border-glass); color: var(--text-dim); padding: 10px 25px; border-radius: 12px; font-size: 0.9rem; text-decoration: none; white-space: nowrap; <?php echo $active; ?>">
                    <?php echo $cat; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="projects-grid">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card animate-on-scroll">
                        <div class="img-container">
                             <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                            <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--primary); font-weight: 700;">
                                <?php echo htmlspecialchars($project['category']); ?>
                            </span>
                        </div>
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p style="margin-bottom: 20px;"><?php echo htmlspecialchars(substr($project['description'], 0, 80)); ?>...</p>
                        <div class="project-footer">
                            <span class="price">$<?php echo number_format($project['price'], 2); ?></span>
                            <a href="project-view.php?id=<?php echo $project['id']; ?>" class="btn-primary" style="padding: 10px 20px; border-radius: 12px; font-size: 0.9rem;">Buy Now</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 100px 0; background: var(--bg-card); border-radius: 30px; border: 1px dashed var(--border-glass);">
                    <i data-lucide="package-search" size="64" color="var(--text-dim)" style="margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-dim);">No projects found in this category.</h3>
                    <p style="color: var(--text-dim); margin-top: 10px;">Check back later or explore other categories.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
