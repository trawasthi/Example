<?php
session_start();
include 'db.php';

// Check if user is logged in
$loggedIn = isset($_SESSION['username']);

// Handle filter
$filter = "";
if (isset($_GET['animal_type']) && $_GET['animal_type'] != "") {
    $filter = $_GET['animal_type'];
    $sql = "SELECT * FROM animal WHERE animal_type = :animal_type ORDER BY animal_type ASC, name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':animal_type', $filter);
    $stmt->execute();
} else {
    $sql = "SELECT * FROM animal ORDER BY animal_type ASC, name ASC";
    $stmt = $conn->query($sql);
}
$animals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get distinct animal types for dropdown
$typeQuery = $conn->query("SELECT DISTINCT animal_type FROM animal ORDER BY animal_type ASC");
$animalTypes = $typeQuery->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <?php if ($loggedIn): ?>
        <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
    <?php endif; ?>

    <h2>Animals Available for Adoption</h2>

    <!-- Filter form -->
    <form method="get" action="home.php">
        <label for="animal_type">Filter by Animal Type: </label>
        <select name="animal_type" id="animal_type" onchange="this.form.submit()">
            <option value="">All</option>
            <?php foreach ($animalTypes as $type): ?>
                <option value="<?php echo $type['animal_type']; ?>"
                    <?php if ($filter == $type['animal_type']) echo "selected"; ?>>
                    <?php echo $type['animal_type']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>
    <br>

    <table border="1" cellpadding="5">
        <tr>
            <th>Name</th>
            <th>Animal Type</th>
            <th>Adoption Fee</th>
            <th>Sex</th>
            <th>Desexed</th>
            <?php if ($loggedIn): ?>
                <th>Edit</th>
                <th>Delete</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($animals as $animal): ?>
            <tr>
                <td><?php echo htmlspecialchars($animal['name']); ?></td>
                <td><?php echo htmlspecialchars($animal['animal_type']); ?></td>
                <td>$<?php echo number_format($animal['adoption_fee'], 2); ?></td>
                <td><?php echo htmlspecialchars($animal['sex']); ?></td>
                <td><?php echo $animal['desexed'] ? "Yes" : "No"; ?></td>
                <?php if ($loggedIn): ?>
                    <td><a href="edit.php?id=<?php echo $animal['animalid']; ?>">Edit</a></td>
                    <td><a href="delete.php?id=<?php echo $animal['animalid']; ?>">Delete</a></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>

    <footer>
        <?php if ($loggedIn): ?>
            <a href="home.php">Home</a> |
            <a href="add.php">Add New Animal</a> |
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="home.php">Home</a> |
            <a href="login.php">Login</a>
        <?php endif; ?>
    </footer>
</body>
</html>
