
<?php
header('Content-Type: text/html; charset=UTF-8');

// รับข้อมูลจาก GET
$keyword = $_GET['keyword'] ?? '';

// ตรวจสอบชนิดข้อมูล
if (!is_string($keyword)) {
    $keyword = '';
}

// ตัดช่องว่างหัวท้าย
$keyword = trim($keyword);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ทดลองรับคำค้นหา</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
<main>

    <h1>ทดลองรับคำค้นหา</h1>

    <form action="search.php" method="get">

        <label for="keyword">คำค้นหา</label>

        <input
            type="text"
            id="keyword"
            name="keyword"
            value="<?php echo htmlspecialchars(
                $keyword,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>"
        >

        <button type="submit">ค้นหา</button>

    </form>

    <p>
        คำค้นหา:
        <?php echo htmlspecialchars(
            $keyword,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        ); ?>
    </p>

    <p>
        <a href="index.php">กลับไปฟอร์มสินค้า</a>
    </p>

</main>
</body>
</html>
