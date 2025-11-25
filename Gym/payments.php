<?php
include 'header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_payment'])) {
        $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
        $amount = mysqli_real_escape_string($conn, $_POST['amount']);
        $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "INSERT INTO payments (member_id, amount, payment_type, status) 
                VALUES ('$member_id', '$amount', '$payment_type', '$status')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Payment added successfully!";
        } else {
            $_SESSION['error'] = "Error adding payment: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_payment'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
        $amount = mysqli_real_escape_string($conn, $_POST['amount']);
        $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "UPDATE payments SET 
                member_id='$member_id', amount='$amount', 
                payment_type='$payment_type', status='$status'
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Payment updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating payment: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['delete_payment'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        
        $sql = "DELETE FROM payments WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Payment deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting payment: " . mysqli_error($conn);
        }
    }
    
    header("Location: payments.php");
    exit();
}

// Get members for dropdown
$members = mysqli_query($conn, "SELECT * FROM members WHERE status='Active'");

// Calculate total revenue
$revenue_result = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE status='Completed'");
$total_revenue = mysqli_fetch_assoc($revenue_result)['total'] ?: 0;

// Calculate pending payments
$pending_result = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE status='Pending'");
$pending_revenue = mysqli_fetch_assoc($pending_result)['total'] ?: 0;
?>

        <h1>Manage Payments</h1>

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
                <h3>Total Revenue</h3>
                <div class="number">$<?php echo number_format($total_revenue, 2); ?></div>
            </div>
            
            <div class="card">
                <h3>Pending Payments</h3>
                <div class="number">$<?php echo number_format($pending_revenue, 2); ?></div>
            </div>
            
            <div class="card">
                <h3>Total Transactions</h3>
                <div class="number">
                    <?php 
                    $count_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM payments");
                    echo mysqli_fetch_assoc($count_result)['count'];
                    ?>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Add New Payment</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="member_id">Member</label>
                        <select id="member_id" name="member_id" required>
                            <option value="">Select Member</option>
                            <?php while($member = mysqli_fetch_assoc($members)): ?>
                                <option value="<?php echo $member['id']; ?>">
                                    <?php echo $member['name'] . ' (' . $member['membership_type'] . ')'; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">Amount ($)</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_type">Payment Type</label>
                        <select id="payment_type" name="payment_type" required>
                            <option value="Membership">Membership</option>
                            <option value="Class">Class</option>
                            <option value="Personal Training">Personal Training</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                            <option value="Failed">Failed</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="add_payment" class="btn">Add Payment</button>
            </form>
        </div>

        <div class="section">
            <h2>All Payments</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "
                        SELECT p.*, m.name as member_name 
                        FROM payments p 
                        LEFT JOIN members m ON p.member_id = m.id 
                        ORDER BY p.payment_date DESC
                    ");
                    while($row = mysqli_fetch_assoc($result)) {
                        $status_class = 'status-' . strtolower($row['status']);
                        $badge_class = '';
                        if ($row['status'] == 'Completed') $badge_class = 'badge-success';
                        elseif ($row['status'] == 'Pending') $badge_class = 'badge-warning';
                        else $badge_class = 'badge-danger';
                        
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['member_name'] . "</td>";
                        echo "<td>$" . number_format($row['amount'], 2) . "</td>";
                        echo "<td>" . $row['payment_type'] . "</td>";
                        echo "<td>" . date('M j, Y g:i A', strtotime($row['payment_date'])) . "</td>";
                        echo "<td><span class='badge $badge_class'>" . $row['status'] . "</span></td>";
                        echo "<td class='action-buttons'>
                                <button class='btn btn-sm' onclick='editPayment(" . json_encode($row) . ")'>Edit</button>
                                <form method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_payment' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Payment Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Payment</h2>
                    <button class="close" onclick="closeEditModal()">&times;</button>
                </div>
                <form method="POST" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_member_id">Member</label>
                                <select id="edit_member_id" name="member_id" required>
                                    <option value="">Select Member</option>
                                    <?php 
                                    $members = mysqli_query($conn, "SELECT * FROM members WHERE status='Active'");
                                    while($member = mysqli_fetch_assoc($members)): ?>
                                        <option value="<?php echo $member['id']; ?>">
                                            <?php echo $member['name'] . ' (' . $member['membership_type'] . ')'; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_amount">Amount ($)</label>
                                <input type="number" id="edit_amount" name="amount" step="0.01" min="0" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="edit_payment_type">Payment Type</label>
                                <select id="edit_payment_type" name="payment_type" required>
                                    <option value="Membership">Membership</option>
                                    <option value="Class">Class</option>
                                    <option value="Personal Training">Personal Training</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Failed">Failed</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_payment" class="btn">Update Payment</button>
                        <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editPayment(payment) {
                document.getElementById('edit_id').value = payment.id;
                document.getElementById('edit_member_id').value = payment.member_id;
                document.getElementById('edit_amount').value = payment.amount;
                document.getElementById('edit_payment_type').value = payment.payment_type;
                document.getElementById('edit_status').value = payment.status;
                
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