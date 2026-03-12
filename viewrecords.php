<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';
?>

<div class="container mt-5">
  <h2 class="mb-4 text-center">Submitted Client Records</h2>

  <?php
  $sql = "SELECT * FROM client_info";
  $result = mysqli_query($conn, $sql);

  if ($result && mysqli_num_rows($result) > 0) {
      echo "<table class='table table-bordered table-hover'>";
      echo "<thead class='table-dark'><tr>
              <th>ID</th>
              <th>Email</th>
              <th>Address</th>
              <th>City</th>
              <th>Province</th>
              <th>Area Code</th>
              <th>Action</th>
            </tr></thead><tbody>";

      while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$row['client_id']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['address']}</td>
                  <td>{$row['city']}</td>
                  <td>{$row['province']}</td>
                  <td>{$row['area_code']}</td>
                  <td>
                    <a href='delete.php?id={$row['client_id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                  </td>
                </tr>";
      }

      echo "</tbody></table>";
  } else {
      echo "<div class='alert alert-warning text-center'>No records found.</div>";
  }
  ?>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">Back to Form</a>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>