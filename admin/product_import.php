<?php include 'includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === 0) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        
        // Skip the first line (headers)
        fgetcsv($handle);
        
        $count = 0;
        $errors = 0;
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Check if row has enough columns (at least mandatory ones)
            // Assuming structure: id(0), name(1), desc(2), price(3), orig_price(4), image(5), rating(6), reviews(7), cat(8)
            // We'll ignore ID for auto-increment usually, but if provided and not empty, we could use it or skip it.
            // Let's rely on mapping by index based on our Export format.
            
            // Basic validation
            if (empty($data[1]) || empty($data[3])) { // Name and Price mandatory
                $errors++;
                continue;
            }
            
            $name = $conn->real_escape_string($data[1]);
            $description = $conn->real_escape_string($data[2]);
            $price = floatval($data[3]);
            $original_price = floatval($data[4]);
            $image = $conn->real_escape_string($data[5]);
            $rating = floatval($data[6]);
            $reviews_count = intval($data[7]);
            $category = $conn->real_escape_string($data[8]);
            
            // Check duplicacy or insert
            // For simplicity, just insert new records. 
            // Warning: This creates duplicates if re-importing the same file.
            // Improvement: Check by name or ID if provided.
            
            $sql = "INSERT INTO products (name, description, price, original_price, image, rating, reviews_count, category) 
                    VALUES ('$name', '$description', '$price', '$original_price', '$image', '$rating', '$reviews_count', '$category')";
            
            if ($conn->query($sql)) {
                $count++;
            } else {
                $errors++;
            }
        }
        
        fclose($handle);
        $message = "Import complete. imported: $count, Errors/Skipped: $errors";
    } else {
        $error = "Please upload a valid CSV file.";
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3>Import Products via CSV</h3>
    <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
        Upload a CSV file to bulk add products. <br>
        Format: id, name, description, price, original_price, image, rating, reviews_count, category, reg_date<br>
        (ID and Date are ignored during import for new records)
    </p>

    <?php if(isset($message)): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            <?= $message ?>
        </div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div style="margin-bottom: 20px;">
            <input type="file" name="csv_file" accept=".csv" required style="padding: 10px; border: 1px solid #ddd; width: 100%; border-radius: 4px;">
        </div>
        <button type="submit" class="btn btn-primary">Import Products</button>
        <a href="products.php" class="btn" style="background: #6c757d; color: white;">Back</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
