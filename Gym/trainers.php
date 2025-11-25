<?php
include 'header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_trainer'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
        $hire_date = mysqli_real_escape_string($conn, $_POST['hire_date']);
        
        $sql = "INSERT INTO trainers (name, email, phone, specialization, hire_date) 
                VALUES ('$name', '$email', '$phone', '$specialization', '$hire_date')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Trainer added successfully!";
        } else {
            $_SESSION['error'] = "Error adding trainer: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_trainer'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
        $hire_date = mysqli_real_escape_string($conn, $_POST['hire_date']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "UPDATE trainers SET 
                name='$name', email='$email', phone='$phone', 
                specialization='$specialization', hire_date='$hire_date', status='$status'
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Trainer updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating trainer: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['delete_trainer'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $sql = "DELETE FROM trainers WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Trainer deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting trainer: " . mysqli_error($conn);
        }
    }
    
    header("Location: trainers.php");
    exit();
}
?>

        <h1>Manage Trainers</h1>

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

        <div class="section">
            <h2>Add New Trainer</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" id="specialization" name="specialization" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="hire_date">Hire Date</label>
                    <input type="date" id="hire_date" name="hire_date" required>
                </div>
                
                <button type="submit" name="add_trainer" class="btn">Add Trainer</button>
            </form>
        </div>

        <div class="section">
            <h2>All Trainers</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Specialization</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM trainers ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($result)) {
                        $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['phone'] . "</td>";
                        echo "<td>" . $row['specialization'] . "</td>";
                        echo "<td>" . $row['hire_date'] . "</td>";
                        echo "<td class='$status_class'>" . $row['status'] . "</td>";
                        echo "<td class='action-buttons'>
                                <button class='btn btn-sm' onclick='editTrainer(" . json_encode($row) . ")'>Edit</button>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_trainer' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Trainer Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Trainer</h2>
                    <button class="close" onclick="closeEditModal()">&times;</button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_name">Full Name</label>
                                <input type="text" id="edit_name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_email">Email</label>
                                <input type="email" id="edit_email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_phone">Phone</label>
                                <input type="text" id="edit_phone" name="phone">
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_specialization">Specialization</label>
                                <input type="text" id="edit_specialization" name="specialization" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_hire_date">Hire Date</label>
                                <input type="date" id="edit_hire_date" name="hire_date" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_trainer" class="btn">Update Trainer</button>
                        <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editTrainer(trainer) {
                document.getElementById('edit_id').value = trainer.id;
                document.getElementById('edit_name').value = trainer.name;
                document.getElementById('edit_email').value = trainer.email;
                document.getElementById('edit_phone').value = trainer.phone || '';
                document.getElementById('edit_specialization').value = trainer.specialization;
                document.getElementById('edit_hire_date').value = trainer.hire_date;
                document.getElementById('edit_status').value = trainer.status;
                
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