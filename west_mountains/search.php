<?php 
include 'config/db.php'; 

$query_search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results: <?= htmlspecialchars($query_search) ?> | West Mountains</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>

    <nav class="p-10 flex justify-between items-center">
        <a href="index.php" class="text-[9px] tracking-[0.4em] uppercase opacity-60 flex items-center gap-2 italic">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Return Home
        </a>
        <a href="index.php" class="text-3xl font-serif-premium">W</a>
        <div class="w-20"></div>
    </nav>

    <main class="max-w-6xl mx-auto py-20 px-6">
        <header class="mb-20">
            <span class="text-blue-500 text-[10px] tracking-[0.5em] uppercase font-bold">Search Results for</span>
            <h1 class="text-5xl font-serif-premium mt-4 italic">"<?= htmlspecialchars($query_search) ?>"</h1>
        </header>

        <section class="mb-20">
            <h2 class="text-[10px] tracking-[0.4em] uppercase text-gray-600 border-b border-white/5 pb-4 mb-10">Destinations found</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php 
                $sql_dest = "SELECT * FROM destinations WHERE title LIKE '%$query_search%' OR location LIKE '%$query_search%'";
                $res_dest = mysqli_query($conn, $sql_dest);
                if(mysqli_num_rows($res_dest) > 0):
                    while($row = mysqli_fetch_assoc($res_dest)): ?>
                        <a href="detail_explore.php?id=<?= $row['id'] ?>" class="group">
                            <div class="aspect-[4/5] overflow-hidden mb-4">
                                <img src="<?= $row['image_url'] ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                            </div>
                            <h3 class="font-serif-premium text-xl italic"><?= $row['title'] ?></h3>
                            <p class="text-[9px] tracking-widest uppercase text-blue-500"><?= $row['location'] ?></p>
                        </a>
                <?php endwhile; else: echo "<p class='text-gray-700 italic text-sm'>No destinations match your search.</p>"; endif; ?>
            </div>
        </section>

        <section>
            <h2 class="text-[10px] tracking-[0.4em] uppercase text-gray-600 border-b border-white/5 pb-4 mb-10">Journal Stories found</h2>
            <div class="space-y-12">
                <?php 
                $sql_jour = "SELECT * FROM journal WHERE title LIKE '%$query_search%' OR content LIKE '%$query_search%'";
                $res_jour = mysqli_query($conn, $sql_jour);
                if(mysqli_num_rows($res_jour) > 0):
                    while($row = mysqli_fetch_assoc($res_jour)): ?>
                        <a href="post.php?id=<?= $row['id'] ?>" class="block group border-l border-white/5 pl-8 hover:border-blue-500 transition-colors">
                            <span class="text-[9px] text-gray-600 uppercase tracking-widest"><?= date('M d, Y', strtotime($row['date_posted'])) ?></span>
                            <h3 class="text-2xl font-serif-premium italic group-hover:text-blue-400 transition-colors"><?= $row['title'] ?></h3>
                        </a>
                <?php endwhile; else: echo "<p class='text-gray-700 italic text-sm'>No journal entries match your search.</p>"; endif; ?>
            </div>
        </section>
    </main>

</body>
</html>