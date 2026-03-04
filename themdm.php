<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Thêm Danh Mục</title>
</head>

<body>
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
            <h2>Thêm Danh Mục</h2>
            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == "done")
                    echo "<div style='color:white; background-color:green; padding:5px;'>Thêm thành công!</div>";
                else
                    echo "<div style='color:white; background-color:red; padding:5px;'>Thêm không thành công!</div>";
            }
            ?>
            <form method="post" action="xulydm.php">
                <label for="tendm">Tên DM:</label>
                <input type="text" name="tendm"><br />
                <input type="submit" value="Thêm DM">
                <input type="reset" value="Làm Rỗng">
            </form>
        </div>
    </div>
</body>

</html>