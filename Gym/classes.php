<?php
include 'header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_class'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $trainer_id = mysqli_real_escape_string($conn, $_POST['trainer_id']);
        $schedule_time = mysqli_real_escape_string($conn, $_POST['schedule_time']);
        $schedule_day = mysqli_real_escape_string($conn, $_POST['schedule_day']);
        $duration_minutes = mysqli_real_escape_string($conn, $_POST['duration_minutes']);
        $max_capacity = mysqli_real_escape_string($conn, $_POST['max_capacity']);
        
        $sql = "INSERT INTO classes (name, description, trainer_id, schedule_time, schedule_day, duration_minutes, max_capacity) 
                VALUES ('$name', '$description', '$trainer_id', '$schedule_time', '$schedule_day', '$duration_minutes', '$max_capacity')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Class added successfully!";
        } else {
            $_SESSION['error'] = "Error adding class: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_class'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $trainer_id = mysqli_real_escape_string($conn, $_POST['trainer_id']);
        $schedule_time = mysqli_real_escape_string($conn, $_POST['schedule_time']);
        $schedule_day = mysqli_real_escape_string($conn, $_POST['schedule_day']);
        $duration_minutes = mysqli_real_escape_string($conn, $_POST['duration_minutes']);
        $max_capacity = mysqli_real_escape_string($conn, $_POST['max_capacity']);
        
        $sql = "UPDATE classes SET 
                name='$name', description='$description', trainer_id='$trainer_id',
                schedule_time='$schedule_time', schedule_day='$schedule_day',
                duration_minutes='$duration_minutes', max_capacity='$max_capacity'
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Class updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating class: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['delete_class'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $sql = "DELETE FROM classes WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Class deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting class: " . mysqli_error($conn);
        }
    }
    
    header("Location: classes.php");
    exit();
}

// Get trainers for dropdown
$trainers = mysqli_query($conn, "SELECT * FROM trainers WHERE status='Active'");
?>

        <h1>Manage Classes</h1>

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
            <h2>Add New Class</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Class Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="trainer_id">Trainer</label>
                        <select id="trainer_id" name="trainer_id" required>
                            <option value="">Select Trainer</option>
                            <?php while($trainer = mysqli_fetch_assoc($trainers)): ?>
                                <option value="<?php echo $trainer['id']; ?>"><?php echo $trainer['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="schedule_day">Day</label>
                        <select id="schedule_day" name="schedule_day" required>
                            <option value="">Select Day</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="schedule_time">Time</label>
                        <input type="time" id="schedule_time" name="schedule_time" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="duration_minutes">Duration (minutes)</label>
                        <input type="number" id="duration_minutes" name="duration_minutes" min="15" max="180" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="max_capacity">Max Capacity</label>
                        <input type="number" id="max_capacity" name="max_capacity" min="1" max="100" required>
                    </div>
                </div>
                
                <button type="submit" name="add_class" class="btn">Add Class</button>
            </form>
        </div>

        <div class="section">
            <h2>All Classes</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Class Name</th>
                        <th>Description</th>
                        <th>Trainer</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Duration</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "
                        SELECT c.*, t.name as trainer_name 
                        FROM classes c 
                        LEFT JOIN trainers t ON c.trainer_id = t.id 
                        ORDER BY c.schedule_day, c.schedule_time
                    ");
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td><strong>" . $row['name'] . "</strong></td>";
                        echo "<td>" . ($row['description'] ?: 'N/A') . "</td>";
                        echo "<td>" . $row['trainer_name'] . "</td>";
                        echo "<td>" . $row['schedule_day'] . "</td>";
                        echo "<td>" . date('g:i A', strtotime($row['schedule_time'])) . "</td>";
                        echo "<td>" . $row['duration_minutes'] . " mins</td>";
                        echo "<td>" . $row['max_capacity'] . "</td>";
                        echo "<td class='action-buttons'>
                                <button class='btn btn-sm' onclick='editClass(" . json_encode($row) . ")'>Edit</button>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_class' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Class Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Class</h2>
                    <button class="close" onclick="closeEditModal()">&times;</button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_name">Class Name</label>
                                <input type="text" id="edit_name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_trainer_id">Trainer</label>
                                <select id="edit_trainer_id" name="trainer_id" required>
                                    <option value="">Select Trainer</option>
                                    <?php 
                                    $trainers = mysqli_query($conn, "SELECT * FROM trainers WHERE status='Active'");
                                    while($trainer = mysqli_fetch_assoc($trainers)): ?>
                                        <option value="<?php echo $trainer['id']; ?>"><?php echo $trainer['name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_description">Description</label>
                            <textarea id="edit_description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_schedule_day">Day</label>
                                <select id="edit_schedule_day" name="schedule_day" required>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_schedule_time">Time</label>
                                <input type="time" id="edit_schedule_time" name="schedule_time" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_duration_minutes">Duration (minutes)</label>
                                <input type="number" id="edit_duration_minutes" name="duration_minutes" min="15" max="180" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_max_capacity">Max Capacity</label>
                                <input type="number" id="edit_max_capacity" name="max_capacity" min="1" max="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_class" class="btn">Update Class</button>
                        <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editClass(cls) {
                document.getElementById('edit_id').value = cls.id;
                document.getElementById('edit_name').value = cls.name;
                document.getElementById('edit_description').value = cls.description || '';
                document.getElementById('edit_trainer_id').value = cls.trainer_id;
                document.getElementById('edit_schedule_day').value = cls.schedule_day;
                document.getElementById('edit_schedule_time').value = cls.schedule_time;
                document.getElementById('edit_duration_minutes').value = cls.duration_minutes;
                document.getElementById('edit_max_capacity').value = cls.max_capacity;
                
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