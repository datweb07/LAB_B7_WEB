<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Xóa Danh Mục</title>
</head>

<body>
    <?php
    require_once("db_module.php");
    $link = NULL;
    taoKetNoi($link);
    ?>
    <div id="container">
        <div id="banner"></div>
        <div id="menu">
            <a href="./">Home</a> |
            <a href="./themdm.php">Thêm Danh Mục</a> |
            <a href="./themsp.php">Thêm Sản Phẩm</a> |
            <a href="./doidm.php">Sửa Danh Mục</a> |
            <a href="./doisp.php">Sửa Sản Phẩm</a> |
            <a href="./xoadm.php">Xóa Danh Mục</a> |
            <a href="./xoasp.php">Xóa Sản Phẩm</a>
        </div>
        <div id="content">
            <h2>Xóa Danh Mục</h2>
            <?php
            if (!isset($_GET['dm'])) {
                $result = chayTruyVanTraVeDL($link, "select * from tbl_danhmuc");
                while ($rows = mysqli_fetch_assoc($result)) {
                    echo "<div><a href='./xulyxoadm.php?dm=" . $rows['id'] . "'>Xóa</a> <span>" . $rows['ten'] . "</span></div>";
                }
            }
            ?>
        </div>
    </div>
    <?php
    giaiPhongBoNho($link, $result);
    ?>
</body>

</html>