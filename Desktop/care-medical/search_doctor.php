<?php
include 'includes/db.php';
include 'includes/header.php';

$city = $_GET['city'] ?? '';
$specialization = $_GET['specialization'] ?? '';

$query = "SELECT doctors.*, cities.name as city 
          FROM doctors 
          JOIN cities ON doctors.city_id = cities.id 
          WHERE 1";

if ($city) {
    $query .= " AND cities.name LIKE '%$city%'";
}
if ($specialization) {
    $query .= " AND specialization LIKE '%$specialization%'";
}

$result = $conn->query($query);
?>

<form method="GET">
    City: <input name="city">
    Specialization: <input name="specialization">
    <button>Search</button>
</form>

<?php while($row = $result->fetch_assoc()): ?>
    <div>
        <h3><?= $row['name'] ?></h3>
        <p><?= $row['specialization'] ?> | <?= $row['city'] ?></p>
    </div>
<?php endwhile; ?>

<?php include 'includes/footer.php'; ?>