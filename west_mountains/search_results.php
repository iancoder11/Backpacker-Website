<?php 
include 'config.php';
$query = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

// Cari di tabel destinations dan journal
$sql = "SELECT title, 'Explore' as type FROM destinations WHERE title LIKE '%$query%'
        UNION
        SELECT title, 'Journal' as type FROM journal WHERE title LIKE '%$query%'";
$result = mysqli_query($conn, $sql);
?>

<div class="max-w-4xl mx-auto py-40 px-6">
    <h1 class="text-3xl font-serif-premium mb-10 text-gray-400">Search results for: <span class="text-white italic">"<?= $query ?>"</span></h1>
    
    <div class="space-y-8">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="border-b border-white/10 pb-6 flex justify-between items-center group">
                    <h2 class="text-2xl font-serif-premium group-hover:text-blue-400 transition-colors"><?= $row['title'] ?></h2>
                    <span class="text-[10px] tracking-widest uppercase text-gray-500"><?= $row['type'] ?></span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-gray-500 italic">No results found. Try another keyword.</p>
        <?php endif; ?>
    </div>
    <div class="mt-20">
        <a href="index.php" class="text-xs uppercase tracking-widest text-blue-500">← Back to Home</a>
    </div>
</div>