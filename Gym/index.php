<?php
include 'header.php';
?>
        <h1>Dashboard</h1>
        
        <?php
        // Display welcome message
        if (isset($_SESSION['success'])) {
            echo '<div class="welcome-message">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        
        <div class="dashboard">
            <?php
            // Get counts for dashboard
            $member_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
            $trainer_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM trainers")->fetch_assoc()['count'];
            $class_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM classes")->fetch_assoc()['count'];
            $payment_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM payments WHERE status='Completed'")->fetch_assoc()['count'];
            $equipment_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment")->fetch_assoc()['count'];
            $active_members = mysqli_query($conn, "SELECT COUNT(*) as count FROM members WHERE status='Active'")->fetch_assoc()['count'];
            ?>
            
            <div class="card">
                <h3>Total Members</h3>
                <div class="number"><?php echo $member_count; ?></div>
                <p><?php echo $active_members; ?> active members</p>
            </div>
            
            <div class="card">
                <h3>Total Trainers</h3>
                <div class="number"><?php echo $trainer_count; ?></div>
                <p>Fitness professionals</p>
            </div>
            
            <div class="card">
                <h3>Total Classes</h3>
                <div class="number"><?php echo $class_count; ?></div>
                <p>Weekly sessions</p>
            </div>
            
            <div class="card">
                <h3>Completed Payments</h3>
                <div class="number"><?php echo $payment_count; ?></div>
                <p>Successful transactions</p>
            </div>
        </div>

        <div class="dashboard">
            <div class="card">
                <h3>Total Equipment</h3>
                <div class="number"><?php echo $equipment_count; ?></div>
                <p>Gym assets</p>
            </div>
            
            <?php
            // Calculate total revenue
            $revenue_result = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE status='Completed'");
            $total_revenue = mysqli_fetch_assoc($revenue_result)['total'] ?: 0;
            ?>
            
            <div class="card">
                <h3>Total Revenue</h3>
                <div class="number">$<?php echo number_format($total_revenue, 2); ?></div>
                <p>Total earnings</p>
            </div>
            
            <?php
            // Get pending payments count
            $pending_payments = mysqli_query($conn, "SELECT COUNT(*) as count FROM payments WHERE status='Pending'")->fetch_assoc()['count'];
            ?>
            
            <div class="card">
                <h3>Pending Payments</h3>
                <div class="number"><?php echo $pending_payments; ?></div>
                <p>Awaiting clearance</p>
            </div>
            
            <?php
            // Get equipment needing maintenance
            $maintenance_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM equipment WHERE status='Maintenance'")->fetch_assoc()['count'];
            ?>
            
            <div class="card">
                <h3>Maintenance</h3>
                <div class="number"><?php echo $maintenance_count; ?></div>
                <p>Equipment needing service</p>
            </div>
        </div>
        
        <div class="section">
            <h2>Recent Members</h2>
            <?php
            $member_result = mysqli_query($conn, "SELECT * FROM members ORDER BY registration_date DESC LIMIT 5");
            if (mysqli_num_rows($member_result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Membership Type</th>
                        <th>Status</th>
                        <th>Join Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = mysqli_fetch_assoc($member_result)) {
                        $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td><strong>" . $row['name'] . "</strong></td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . ($row['phone'] ?: 'N/A') . "</td>";
                        echo "<td><span class='badge'>" . $row['membership_type'] . "</span></td>";
                        echo "<td><span class='$status_class'>" . $row['status'] . "</span></td>";
                        echo "<td>" . date('M j, Y', strtotime($row['registration_date'])) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No members found.</p>
            <?php endif; ?>
            <div style="text-align: center; margin-top: 15px;">
                <a href="members.php" class="btn">View All Members</a>
            </div>
        </div>

        <div class="section">
            <h2>Upcoming Classes This Week</h2>
            <?php
            $class_result = mysqli_query($conn, "
                SELECT c.*, t.name as trainer_name 
                FROM classes c 
                LEFT JOIN trainers t ON c.trainer_id = t.id 
                ORDER BY 
                    FIELD(c.schedule_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
                    c.schedule_time
                LIMIT 8
            ");
            if (mysqli_num_rows($class_result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Class Name</th>
                        <th>Trainer</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Duration</th>
                        <th>Capacity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = mysqli_fetch_assoc($class_result)) {
                        echo "<tr>";
                        echo "<td><strong>" . $row['name'] . "</strong></td>";
                        echo "<td>" . $row['trainer_name'] . "</td>";
                        echo "<td><span class='badge'>" . $row['schedule_day'] . "</span></td>";
                        echo "<td>" . date('g:i A', strtotime($row['schedule_time'])) . "</td>";
                        echo "<td>" . $row['duration_minutes'] . " mins</td>";
                        echo "<td>" . $row['max_capacity'] . " people</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No classes scheduled.</p>
            <?php endif; ?>
            <div style="text-align: center; margin-top: 15px;">
                <a href="classes.php" class="btn">View All Classes</a>
            </div>
        </div>

        <div class="section">
            <h2>Recent Payments</h2>
            <?php
            $payment_result = mysqli_query($conn, "
                SELECT p.*, m.name as member_name 
                FROM payments p 
                LEFT JOIN members m ON p.member_id = m.id 
                ORDER BY p.payment_date DESC 
                LIMIT 6
            ");
            if (mysqli_num_rows($payment_result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = mysqli_fetch_assoc($payment_result)) {
                        $badge_class = '';
                        if ($row['status'] == 'Completed') $badge_class = 'badge-success';
                        elseif ($row['status'] == 'Pending') $badge_class = 'badge-warning';
                        else $badge_class = 'badge-danger';
                        
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['member_name'] . "</td>";
                        echo "<td><strong>$" . number_format($row['amount'], 2) . "</strong></td>";
                        echo "<td>" . $row['payment_type'] . "</td>";
                        echo "<td>" . date('M j, Y', strtotime($row['payment_date'])) . "</td>";
                        echo "<td><span class='badge $badge_class'>" . $row['status'] . "</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No payments found.</p>
            <?php endif; ?>
            <div style="text-align: center; margin-top: 15px;">
                <a href="payments.php" class="btn">View All Payments</a>
            </div>
        </div>

        <div class="section">
            <h2>Quick Actions</h2>
            <div class="dashboard">
                <div class="card" style="text-align: center; cursor: pointer;" onclick="location.href='members.php'">
                    <h3>➕ Add Member</h3>
                    <p>Register new gym member</p>
                </div>
                
                <div class="card" style="text-align: center; cursor: pointer;" onclick="location.href='classes.php'">
                    <h3>📅 Schedule Class</h3>
                    <p>Create new fitness class</p>
                </div>
                
                <div class="card" style="text-align: center; cursor: pointer;" onclick="location.href='payments.php'">
                    <h3>💰 Record Payment</h3>
                    <p>Process member payment</p>
                </div>
                
                <div class="card" style="text-align: center; cursor: pointer;" onclick="location.href='equipment.php'">
                    <h3>🏋️ Manage Equipment</h3>
                    <p>Update equipment status</p>
                </div>
            </div>
        </div>

        <style>
            .badge {
                background: #e9ecef;
                color: #495057;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 600;
            }
            
            .badge-success {
                background: #d4edda;
                color: #155724;
            }
            
            .badge-warning {
                background: #fff3cd;
                color: #856404;
            }
            
            .badge-danger {
                background: #f8d7da;
                color: #721c24;
            }
            
            .card {
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }
            
            .card p {
                margin-top: 10px;
                font-size: 14px;
                color: #666;
            }
            
            .welcome-message {
                background: linear-gradient(135deg, #d4edda, #c3e6cb);
                color: #155724;
                padding: 15px 20px;
                border-radius: 10px;
                margin-bottom: 25px;
                border-left: 5px solid #28a745;
                font-weight: 500;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
        </style>

        <script>
            // Add click effects to cards
            document.addEventListener('DOMContentLoaded', function() {
                const cards = document.querySelectorAll('.card');
                cards.forEach(card => {
                    card.addEventListener('click', function() {
                        if (this.onclick) {
                            this.style.transform = 'scale(0.95)';
                            setTimeout(() => {
                                this.style.transform = '';
                            }, 150);
                        }
                    });
                });
            });
        </script>
<?php include 'footer.php'; ?>