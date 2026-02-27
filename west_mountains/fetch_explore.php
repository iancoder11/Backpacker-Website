<?php
include 'config/db.php';
$query = "SELECT * FROM destinations LIMIT 3";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
    echo "
    <div class='relative group overflow-hidden rounded-lg'>
        <img src='{$row['image_url']}' class='w-full h-96 object-cover transition duration-500 group-hover:scale-110'>
        <div class='absolute inset-0 bg-black/40 flex flex-col justify-end p-6'>
            <h3 class='text-xl'>{$row['title']}</h3>
            <p class='text-xs uppercase tracking-widest opacity-70'>{$row['location']}</p>
        </div>
    </div>";
}
?>