<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Untitled Document</title>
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
        <div id="lmenu">
            <ul>
                <?php include_once("menu.php"); ?>
            </ul>
        </div>
        <div id="content">
            <h2>Chi Tiết Sản Phẩm</h2>
            <?php
            if (isset($_GET['sp'])) {
                $result = chayTruyVanTraVeDL($link, "select * from tbl_sanpham where id=" . $_GET['sp']);
                while ($rows = mysqli_fetch_assoc($result)) {
                    echo "  <div>
                                <h2>" . $rows['ten'] . "</h2>
                                <p>Mô tả: " . $rows['mota'] . "</p>
                                <p>Giá: " . $rows['gia'] . "</p>
                            </div>";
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