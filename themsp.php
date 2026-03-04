<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Thêm Sản Phẩm</title>
</head>

<body>
    <?php require_once("db_module.php"); ?>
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
            <h2>Thêm Sản Phẩm</h2>
            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == "done")
                    echo "<div style='color:white; background-color:green; padding:5px;'>Thêm thành công!</div>";
                else
                    echo "<div style='color:white; background-color:red; padding:5px;'>Thêm không thành công!</div>";
            }
            ?>
            <form method="post" action="xulysp.php">
                <label for="iddm">Chọn DM:</label>
                <select name="iddm">
                    <?php
                    $link = NULL;
                    taoKetNoi($link);
                    $result = chayTruyVanTraVeDL($link, "select * from tbl_danhmuc");
                    while ($rows = mysqli_fetch_assoc($result))
                        echo "<option value='" . $rows['id'] . "'>" . $rows['ten'] . "</option>";
                    ?>
                </select><br />
                <label for="tensp">Tên SP:</label>
                <input type="text" name="tensp"><br />
                <label for="mota">Mô tả:</label>
                <textarea name="mota" style="width:300px; height:200px; text-align:left;"></textarea><br />
                <label for="gia">Giá:</label>
                <input type="number" name="gia"><br />
                <input type="submit" value="Thêm SP">
                <input type="reset" value="Làm Rỗng">
            </form>
        </div>
    </div>
</body>

</html>