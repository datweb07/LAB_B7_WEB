<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Sửa Danh Mục</title>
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
            <h2>Sửa Danh Mục</h2>
            <?php
            if (!isset($_GET['dm'])) {
                $result = chayTruyVanTraVeDL($link, "select * from tbl_danhmuc");
                while ($rows = mysqli_fetch_assoc($result)) {
                    echo "<div><a href='./doidm.php?dm=" . $rows['id'] . "'>Sửa</a> <span>" . $rows['ten'] . "</span></div>";
                }
            } else {
                $result = chayTruyVanTraVeDL($link, "select * from tbl_danhmuc where id=" . $_GET['dm']);
                $row = mysqli_fetch_row($result);
                ?>
                <form method="post" action="xulydoidm.php">
                    <label for="tendm">Tên DM:</label>
                    <input type="text" value="<?php echo $row[1] ?>" name="tendm">
                    <input type="hidden" value="<?php echo $row[0] ?>" name="iddm">
                    <input type="submit" value="Lưu">
                </form>
                <?php
            }
            ?>
        </div>
    </div>
    <?php
    giaiPhongBoNho($link, $result);
    ?>
</body>

</html>