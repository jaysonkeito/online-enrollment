<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" type="text/css" href="../assets/Students_SignUp.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="../assets/script.js" defer></script>
</head>
<body>
    <?php include('Students_Index_Header.php'); ?>
    <main>
        <form id="registrationForm" action="../models/Students_SignUp.php" method="POST">
            <h2>Student Registration</h2>
            <!-- First Section: Personal Information -->
            <div id="section1">
                <h3>Student Information</h3>
                <label>Full Name:</label>
                <div class="name-fields">
                    <label style="font-size: 13px;">
                        Last Name:
                        <input type="name" id="last_name" name="last_name" required>
                    </label >
                    <label style="font-size: 13px;">
                        First Name:
                        <input type="name" id="first_name" name="first_name" required>
                    </label>
                    <label style="font-size: 13px;">
                        M.I.:
                        <input type="mi" id="middle_initial" name="middle_initial" maxlength="1" required>
                    </label>
                    <label style="font-size: 13px;">
                    	Suffix:
                    	<input type="suffix" id="suffix" name="suffix">
                    </label>
                </div>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

	            <label>Address:</label>
				<div class="address-fields">
		            <div class="form-group">
		                <label for="province" style="font-size: 13px;">Province</label>
		                <select name="province" id="province" required>
		                    <option value="" disabled selected>Select Province</option>
		                    <option value="Negros Oriental">Negros Oriental</option>
		                    <option value="Negros Occidental">Negros Occidental</option>
		                </select>
		            </div>

		            <div class="form-group">
		                <label for="city" style="font-size: 13px;">City/Municipality</label>
		                <select name="city" id="city" required>
		                    <option value="" disabled selected>Select City/Municipality</option>
		                </select>
		            </div>

		            <div class="form-group">
		                <label for="barangay" style="font-size: 13px;">Barangay</label>
		                <select name="barangay" id="barangay" required>
		                    <option value="" disabled selected>Select Barangay</option>
		                </select>
		            </div>
		        </div>

                
                
                <label for="status">Status of Entry:</label>
                <select id="status" name="status" required>
                    <option value="" disabled selected>Select Status</option>
                    <option value="Returnee">Returnee</option>
                    <option value="Senior High School Graduate">Senior High School Graduate</option>
                    <option value="Transferee">Transferee</option>
                </select>

                <h3>College and Program Selection</h3>
                <label for="college">Select College:</label>
                <select id="college" name="college" onchange="updatePrograms(this.value)" required>
                    <option value="" disabled selected>Select College</option>
                    <option value="College of Agriculture and Forestry">College of Agriculture and Forestry</option>
                    <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                    <option value="College of Business Administration">College of Business Administration</option>
                    <option value="College of Criminal Justice Education">College of Criminal Justice Education</option>
                    <option value="College of Industrial Technology">College of Industrial Technology</option>
                    <option value="College of Teacher Education">College of Teacher Education</option>
                </select>
                
                <label for="program">Select Program:</label>
                <select id="program" name="program" required>
                    <option value="" disabled selected>Select Program</option>
                </select>

                <div class="button-group">
                    <button type="button" onclick="goToPrevious()">Return</button>
                    <button type="button" onclick="goToNext()">Next</button>
                </div>
            </div>

            <!-- Second Section: Username and Password -->
            <div id="section2" class="hidden">
                <h2>Sign Up</h2>
		        <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group password-wrapper">
                    <label for="password">Password</label>
                    <div class="password-container">
                        <input id="password" type="password" name="password" required>
                        <i id="togglePassword" class="fas fa-eye-slash toggle-btn"></i>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" onclick="goToPrevious()">Return</button>
                    <button type="submit" >Submit</button>
                </div>
            </div>
        </form>
    </main>
</body>
</html>