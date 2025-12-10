<?php
include 'connectDB.php';

if (isset($_POST['search'])) {

    $search = $_POST['search'];

    $sql = "SELECT * FROM countries WHERE country_name LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-5">

<div class="container">
    <h2>ผลการค้นหา</h2>
    <table class="table table-bordered table-striped mt-3">
        <tr>
            <th>ID</th>
            <th>Country</th>
            <th>Code</th>
            <th>City</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td><?= $row["country_name"] ?></td>
                <td><?= $row["country_code"] ?></td>
                <td><?= $row["city"] ?></td>
            </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>

<?php
}
?>