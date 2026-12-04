<?php
require_once('db.php');

// Handle delete
if(isset($_GET['delete']) && $_GET['delete'] === "true" && !empty($_GET['id'])){
    $delId = (int)$_GET['id'];
    $con->query("DELETE FROM vacancy WHERE id=" . $delId);
}
?>
<br><br>
<div class="content-box">
    <h4>List of Vacancy Announcements</h4>
    <br>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>S.N</th>
                    <th>Type of Vacancy</th>
                    <th>Employees Needed</th>
                    <th>Criteria</th>
                    <th>Deadline</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = $con->query("SELECT * FROM vacancy ORDER BY id DESC");
            if($res && $res->num_rows > 0){
                $i = 1;
                while($row = $res->fetch_assoc()){
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($row['typeofvacancy']); ?></td>
                        <td><?php echo htmlspecialchars($row['needsofemploy']); ?></td>
                        <td><?php echo htmlspecialchars($row['Criteria']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td>
                            <a href="dashboard.php?cat=contact&subcat=vacancy-list&id=<?php echo $row['id']; ?>&delete=true"
                               class="text-danger delete"
                               name="vacancy"
                               id="<?php echo $row['id']; ?>">
                                <i class='far fa-trash-alt'></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No vacancy announcements found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
    <a href="dashboard.php?cat=contact&subcat=contact-details" class="btn btn-secondary content-link">
        <i class='fas fa-plus'></i> Add New Vacancy
    </a>
</div>
