<?php
include 'header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_equipment'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $purchase_date = mysqli_real_escape_string($conn, $_POST['purchase_date']);
        $maintenance_date = mysqli_real_escape_string($conn, $_POST['maintenance_date']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "INSERT INTO equipment (name, description, purchase_date, maintenance_date, status) 
                VALUES ('$name', '$description', '$purchase_date', '$maintenance_date', '$status')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Equipment added successfully!";
        } else {
            $_SESSION['error'] = "Error adding equipment: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_equipment'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $purchase_date = mysqli_real_escape_string($conn, $_POST['purchase_date']);
        $maintenance_date = mysqli_real_escape_string($conn, $_POST['maintenance_date']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "UPDATE equipment SET 
                name='$name', description='$description', purchase_date='$purchase_date',
                maintenance_date='$maintenance_date', status='$status'
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Equipment updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating equipment: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['delete_equipment'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $sql = "DELETE FROM equipment WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Equipment deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting equipment: " . mysqli_error($conn);
        }
    }
    
    header("Location: equipment.php");
    exit();
}

// Get equipment counts for dashboard
$available_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment WHERE status='Available'")->fetch_assoc()['count'];
$in_use_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment WHERE status='In Use'")->fetch_assoc()['count'];
$maintenance_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment WHERE status='Maintenance'")->fetch_assoc()['count'];
?>

        <h1>Manage Equipment</h1>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="dashboard">
            <div class="card">
                <h3>Available</h3>
                <div class="number" style="color: #28a745;"><?php echo $available_count; ?></div>
            </div>
            
            <div class="card">
                <h3>In Use</h3>
                <div class="number" style="color: #ffc107;"><?php echo $in_use_count; ?></div>
            </div>
            
            <div class="card">
                <h3>Maintenance</h3>
                <div class="number" style="color: #dc3545;"><?php echo $maintenance_count; ?></div>
            </div>
            
            <div class="card">
                <h3>Total Equipment</h3>
                <div class="number">
                    <?php 
                    $total_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment");
                    echo mysqli_fetch_assoc($total_count)['count'];
                    ?>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Add New Equipment</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Equipment Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="purchase_date">Purchase Date</label>
                        <input type="date" id="purchase_date" name="purchase_date" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="maintenance_date">Maintenance Date</label>
                        <input type="date" id="maintenance_date" name="maintenance_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Available">Available</option>
                            <option value="In Use">In Use</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="add_equipment" class="btn">Add Equipment</button>
            </form>
        </div>

        <div class="section">
            <h2>All Equipment</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Purchase Date</th>
                        <th>Maintenance Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM equipment ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($result)) {
                        $badge_class = '';
                        if ($row['status'] == 'Available') $badge_class = 'badge-success';
                        elseif ($row['status'] == 'In Use') $badge_class = 'badge-warning';
                        else $badge_class = 'badge-danger';
                        
                        // Check if maintenance is overdue
                        $maintenance_date = strtotime($row['maintenance_date']);
                        $today = strtotime('today');
                        $maintenance_status = '';
                        if ($maintenance_date < $today) {
                            $maintenance_status = ' (Overdue)';
                        }
                        
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td><strong>" . $row['name'] . "</strong></td>";
                        echo "<td>" . ($row['description'] ?: 'N/A') . "</td>";
                        echo "<td>" . $row['purchase_date'] . "</td>";
                        echo "<td>" . $row['maintenance_date'] . $maintenance_status . "</td>";
                        echo "<td><span class='badge $badge_class'>" . $row['status'] . "</span></td>";
                        echo "<td class='action-buttons'>
                                <button class='btn btn-sm' onclick='editEquipment(" . json_encode($row) . ")'>Edit</button>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_equipment' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Equipment Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Equipment</h2>
                    <button class="close" onclick="closeEditModal()">&times;</button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_name">Equipment Name</label>
                                <input type="text" id="edit_name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_purchase_date">Purchase Date</label>
                                <input type="date" id="edit_purchase_date" name="purchase_date" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_description">Description</label>
                            <textarea id="edit_description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_maintenance_date">Maintenance Date</label>
                                <input type="date" id="edit_maintenance_date" name="maintenance_date" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status" required>
                                    <option value="Available">Available</option>
                                    <option value="In Use">In Use</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_equipment" class="btn">Update Equipment</button>
                        <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editEquipment(equipment) {
                document.getElementById('edit_id').value = equipment.id;
                document.getElementById('edit_name').value = equipment.name;
                document.getElementById('edit_description').value = equipment.description || '';
                document.getElementById('edit_purchase_date').value = equipment.purchase_date;
                document.getElementById('edit_maintenance_date').value = equipment.maintenance_date;
                document.getElementById('edit_status').value = equipment.status;
                
                document.getElementById('editModal').style.display = 'flex';
            }
            
            function closeEditModal() {
                document.getElementById('editModal').style.display = 'none';
            }
            
            window.onclick = function(event) {
                const modal = document.getElementById('editModal');
                if (event.target === modal) {
                    closeEditModal();
                }
            }
        </script>
<?php include 'footer.php'; ?>