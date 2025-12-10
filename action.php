<?php

include 'connectDB.php';

if (isset($_POST['query'])) {

    $inputText = $_POST['query'];

    $sql = "SELECT country_name FROM countries WHERE country_name LIKE ?";
    $stmt = $conn->prepare($sql);

    $search = "%$inputText%";
    $stmt->bind_param("s", $search);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<a class="list-group-item list-group-item-action border-1">' 
                . $row['country_name'] . 
                '</a>';
        }
    } else {
        echo '<p class="list-group-item border-1">No record.</p>';
    }
}

?>
