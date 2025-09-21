<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureHealth - Patient Records Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .header .subtitle {
            color: #7f8c8d;
            font-size: 1.2em;
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #3498db;
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .btn {
            background: #3498db;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
            width: 100%;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-success {
            background: #27ae60;
        }
        
        .btn-success:hover {
            background: #229954;
        }
        
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-online {
            background: #27ae60;
        }
        
        .status-secure {
            background: #f39c12;
        }
        
        .security-badge {
            background: #e8f5e8;
            color: #27ae60;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }
        
        .alert {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #c3e6cb;
            margin: 15px 0;
        }
        
        .system-info {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 SecureHealth Platform</h1>
            <p class="subtitle">Secure Patient Records & Private Report Delivery</p>
            <div class="security-badge">HIPAA Compliant • End-to-End Encryption</div>
        </div>

        <div class="dashboard">
            <!-- Patient Report Form -->
            <div class="card">
                <h3>📋 Send Patient Report</h3>
                <form id="reportForm" method="POST" action="send_report.php">
                    <div class="form-group">
                        <label for="patientId">Patient ID</label>
                        <input type="text" id="patientId" name="patientId" placeholder="PAT-2024-001" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="patientName">Patient Name</label>
                        <input type="text" id="patientName" name="patientName" placeholder="John Doe" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reportType">Report Type</label>
                        <select id="reportType" name="reportType" required>
                            <option value="">Select Report Type</option>
                            <option value="lab_results">Lab Results</option>
                            <option value="xray">X-Ray Report</option>
                            <option value="blood_test">Blood Test</option>
                            <option value="mri_scan">MRI Scan</option>
                            <option value="consultation">Consultation Notes</option>
                            <option value="prescription">Prescription</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="doctorName">Doctor Name</label>
                        <input type="text" id="doctorName" name="doctorName" placeholder="Dr. Smith" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="recipientPhone">Patient Phone (for SMS)</label>
                        <input type="tel" id="recipientPhone" name="recipientPhone" placeholder="+1234567890" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="recipientEmail">Patient Email</label>
                        <input type="email" id="recipientEmail" name="recipientEmail" placeholder="patient@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reportContent">Report Summary</label>
                        <textarea id="reportContent" name="reportContent" rows="4" placeholder="Enter report summary or findings..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success">🔒 Send Secure Report</button>
                </form>
            </div>

            <!-- System Status -->
            <div class="card">
                <h3>🛡️ Security Status</h3>
                <div style="margin: 15px 0;">
                    <span class="status-indicator status-online"></span>
                    <strong>VPC Network:</strong> Private & Secure
                </div>
                <div style="margin: 15px 0;">
                    <span class="status-indicator status-secure"></span>
                    <strong>SNS Endpoint:</strong> Private Connection
                </div>
                <div style="margin: 15px 0;">
                    <span class="status-indicator status-online"></span>
                    <strong>Encryption:</strong> AES-256 Enabled
                </div>
                <div style="margin: 15px 0;">
                    <span class="status-indicator status-online"></span>
                    <strong>HIPAA Compliance:</strong> Active
                </div>
                
                <div class="system-info">
                    <strong>Server Information:</strong><br>
                    Instance ID: <?php echo file_get_contents('http://169.254.169.254/latest/meta-data/instance-id'); ?><br>
                    VPC ID: Private Network<br>
                    Region: <?php echo file_get_contents('http://169.254.169.254/latest/meta-data/placement/region'); ?><br>
                    Encryption: End-to-End<br>
                    Last Health Check: <?php echo date('Y-m-d H:i:s T'); ?>
                </div>
            </div>

            <!-- Recent Reports -->
            <div class="card">
                <h3>📊 Recent Activity</h3>
                <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <strong>Lab Results</strong> - Patient PAT-2024-098<br>
                    <small style="color: #6c757d;">Sent 2 minutes ago • Status: Delivered</small>
                </div>
                <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <strong>X-Ray Report</strong> - Patient PAT-2024-097<br>
                    <small style="color: #6c757d;">Sent 15 minutes ago • Status: Read</small>
                </div>
                <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <strong>Blood Test</strong> - Patient PAT-2024-096<br>
                    <small style="color: #6c757d;">Sent 1 hour ago • Status: Delivered</small>
                </div>
            </div>

            <!-- Mobile App Info -->
            <div class="card">
                <h3>📱 Mobile Access</h3>
                <p style="margin-bottom: 15px;">Patients can access their reports through:</p>
                <ul style="margin-left: 20px; color: #2c3e50;">
                    <li style="margin: 8px 0;">📱 <strong>SecureHealth Mobile App</strong></li>
                    <li style="margin: 8px 0;">📧 <strong>Encrypted Email Notifications</strong></li>
                    <li style="margin: 8px 0;">💬 <strong>Secure SMS Alerts</strong></li>
                    <li style="margin: 8px 0;">🔔 <strong>Push Notifications</strong></li>
                </ul>
                
                <div class="alert">
                    <strong>Privacy Notice:</strong> All communications are encrypted and HIPAA compliant. Patient data never leaves the secure VPC environment unencrypted.
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '🔄 Sending Secure Report...';
            submitBtn.disabled = true;
            
            // Simulate form submission
            setTimeout(() => {
                alert('✅ Report sent securely via private SNS!\n\nThe patient will receive:\n• Encrypted email notification\n• Secure SMS alert\n• Push notification (if app installed)');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                e.target.reset();
            }, 2000);
        });
        
        // Auto-refresh system status
        setInterval(() => {
            const healthCheck = document.querySelector('.system-info');
            if (healthCheck) {
                const lines = healthCheck.innerHTML.split('<br>');
                lines[lines.length - 1] = 'Last Health Check: ' + new Date().toLocaleString();
                healthCheck.innerHTML = lines.join('<br>');
            }
        }, 30000);
    </script>
</body>
</html>