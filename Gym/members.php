<?php
include 'header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_member'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $date_of_birth = mysqli_real_escape_string($conn, $_POST['date_of_birth']);
        $membership_type = mysqli_real_escape_string($conn, $_POST['membership_type']);
        
        $sql = "INSERT INTO members (name, email, phone, address, date_of_birth, membership_type) 
                VALUES ('$name', '$email', '$phone', '$address', '$date_of_birth', '$membership_type')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Member added successfully!";
        } else {
            $_SESSION['error'] = "Error adding member: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_member'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $date_of_birth = mysqli_real_escape_string($conn, $_POST['date_of_birth']);
        $membership_type = mysqli_real_escape_string($conn, $_POST['membership_type']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "UPDATE members SET 
                name='$name', email='$email', phone='$phone', address='$address', 
                date_of_birth='$date_of_birth', membership_type='$membership_type', status='$status'
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Member updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating member: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['delete_member'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $sql = "DELETE FROM members WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Member deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting member: " . mysqli_error($conn);
        }
    }
    
    header("Location: members.php");
    exit();
}
?>

        <h1>Manage Members</h1>
        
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
            <h2>Add New Member</h2>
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
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="membership_type">Membership Type</label>
                    <select id="membership_type" name="membership_type">
                        <option value="Basic">Basic</option>
                        <option value="Premium">Premium</option>
                        <option value="Student">Student</option>
                    </select>
                </div>
                
                <button type="submit" name="add_member" class="btn">Add Member</button>
            </form>
        </div>
        
        <div class="section">
            <h2>All Members</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Membership Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM members ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($result)) {
                        $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['phone'] . "</td>";
                        echo "<td>" . $row['membership_type'] . "</td>";
                        echo "<td class='$status_class'>" . $row['status'] . "</td>";
                        echo "<td class='action-buttons'>
                                <button class='btn btn-sm' onclick='editMember(" . json_encode($row) . ")'>Edit</button>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_member' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Edit Member Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Member</h2>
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
                                <label for="edit_date_of_birth">Date of Birth</label>
                                <input type="date" id="edit_date_of_birth" name="date_of_birth">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_address">Address</label>
                            <textarea id="edit_address" name="address" rows="3"></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_membership_type">Membership Type</label>
                                <select id="edit_membership_type" name="membership_type">
                                    <option value="Basic">Basic</option>
                                    <option value="Premium">Premium</option>
                                    <option value="Student">Student</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_member" class="btn">Update Member</button>
                        <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editMember(member) {
                document.getElementById('edit_id').value = member.id;
                document.getElementById('edit_name').value = member.name;
                document.getElementById('edit_email').value = member.email;
                document.getElementById('edit_phone').value = member.phone || '';
                document.getElementById('edit_address').value = member.address || '';
                document.getElementById('edit_date_of_birth').value = member.date_of_birth || '';
                document.getElementById('edit_membership_type').value = member.membership_type;
                document.getElementById('edit_status').value = member.status;
                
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