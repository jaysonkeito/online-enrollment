const togglePassword = document.querySelector("#togglePassword");
const passwordField = document.querySelector("#password");

// Initially hide the toggle button using CSS
togglePassword.style.display = "none";

// Add an event listener to the password field to monitor input
passwordField.addEventListener("input", function () {
    if (passwordField.value.length > 0) {
        togglePassword.style.display = "inline"; // Show the icon when there's input
    } else {
        togglePassword.style.display = "none"; // Hide the icon when the input is empty
    }
});

// Toggle the type attribute and the icon on click
togglePassword.addEventListener("click", function () {
    const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
    passwordField.setAttribute("type", type);

    // Toggle the eye icon class
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
});


document.addEventListener('DOMContentLoaded', () => {
    const section1 = document.getElementById('section1');
    const section2 = document.getElementById('section2');
    const registrationForm = document.getElementById('registrationForm');

    window.goToNext = () => {
        if (validateSection(section1)) {
            section1.classList.add('hidden');
            section2.classList.remove('hidden');
        } else {
            alert('Please fill out all required fields!');
        }
    };

    window.goToPrevious = () => {
        section2.classList.add('hidden');
        section1.classList.remove('hidden');
    };

    function validateSection(section) {
        const inputs = section.querySelectorAll('input, select');
        return Array.from(inputs).every(input => input.checkValidity());
    }

    registrationForm.addEventListener('submit', (e) => {
        if (!validateSection(section2)) {
            e.preventDefault();
            alert('Please complete the form before submitting!');
        }
    });
});



document.addEventListener('DOMContentLoaded', function ()
{
    const notification = document.querySelector('.notification');
    
    if (notification)
    {
        notification.style.display = 'block';
        
        // Auto-hide the notification after 3 seconds
        setTimeout(function () 
        {
            notification.style.opacity = '0'; // Fade out
            setTimeout(() => notification.style.display = 'none', 1000); // Hide after fading out
        }, 3000);
    }
});


const cities = {
    "Negros Oriental": [
        {
            id: 1, name: "Amlan", barangays: [
                "Bio-os",
                "Jantianon",
                "Jugno",
                "Mag-abo",
                "Poblacion",
                "Silab",
                "Tambojangin",
                "Tandayag"
                ]
        },
        { 
            id: 2, name: "Bayawan City", barangays: [
                "Ali-is", 
                "Banaybanay",
                "Banga", 
                "Boyco", 
                "Bugay", 
                "Cansumalig",
                "Dawis",
                "Kalamtukan", 
                "Kalumboyan", 
                "Malabugas",
                "Mandu-ao",
                "Maninihon",
                "Minaba", 
                "Nangka", 
                "Narra",
                "Pagatban",
                "Poblacion",
                "San Isidro",
                "San Jose",
                "San Miguel",
                "San Roque",
                "Suba",
                "Tabuan", 
                "Tayawan",
                "Tinago",
                "Ubos",
                "Villareal",
                "Villasol"
            ]
        },
        {
            id: 3, name: "Siaton", barangays: [
                "Alihawan", 
                "Bagtic","Balangao", 
                "Banban", 
                "Caguilon", 
                "Calindagan", 
                "Cansumalig", 
                "Cantilan", 
                "Catangnan", 
                "Kangkalay"
            ]
        },
        {
            id: 4, name: "Santa Catalina", barangays: [
                "Alangilan",
                "Amio",
                "Buenavista", 
                "Caigangan",
                "Caraoche",
                "Cawitan", 
                "Fatima",
                "Kabulacan",
                "Mabuhay",
                "Manalongon",
                "Mansagomayon",
                "Milagrosa", 
                "Nagbalaye",
                "Nagbinlod",
                "Obat",
                "Poblacion", 
                "San Francisco",
                "San Jose",
                "San Miguel", 
                "San Pedro",
                "Santo Rosario",
                "Talalak"
            ]
        },
        {
            id: 5, name: "Basay", barangays: [
                "Actin", 
                "Bal-os", 
                "Baliw", 
                "Basak", 
                "Cabalayongan", 
                "Cansumalig", 
                "Linantayan", 
                "Maglinao", 
                "Malabago", 
                "Nabhang", 
                "Poblacion", 
                "Tuyawan"
            ]
        },
        {
            id: 6, name: "Dumaguete", barangays: [
                "Bagacay", 
                "Banilad", 
                "Batinguel", 
                "Buhangin", 
                "Cangmating", 
                "Candau-ay", 
                "Daro", 
                "Taclobo", 
                "Tigbauan", 
                "Tinago"
            ]
        },
        {
            id: 7, name: "Pamplona", barangays: [
                "Poblacion"
            ]
        }
    ],
    "Negros Occidental": [
        {
            id: 1, name: "Bacolod", barangays: [
                "Alijis", 
                "Barangay 1", 
                "Barangay 2", 
                "Barangay 3", 
                "Barangay 4", 
                "Barangay 5", 
                "Barangay 6", 
                "Barangay 7"
            ]
        },
        {
            id: 2, name: "San Carlos", barangays: [
                "Alangilan", 
                "Dila-dila", 
                "Enclaro", 
                "Malogo", 
                "Poblacion",
                "San Isidro"
            ]
        }
    ]
};

// Function to populate the city dropdown based on the selected province
function populateCities(province) {
    const citySelect = document.getElementById('city');
    const barangaySelect = document.getElementById('barangay');
    
    // Clear existing options and set default placeholders
    citySelect.innerHTML = '<option value="" disabled selected>Select City/Municipality</option>';
    barangaySelect.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
    
    // Check if the province exists in the cities object
    if (cities[province]) {
        // Loop through cities of the selected province
        cities[province].forEach(city => {
            const option = document.createElement('option');
            option.value = city.name; // Use city name as the value
            option.textContent = city.name; // Display city name as text
            citySelect.appendChild(option); // Append to the city dropdown
        });
    }
}

// Function to populate the barangay dropdown based on the selected city name
function populateBarangays(cityName, province) {
    const barangaySelect = document.getElementById('barangay');
    
    // Clear existing options and set default placeholder
    barangaySelect.innerHTML = '<option value="" disabled selected>Select Barangay</option>';

    // Find the city by name within the selected province
    const city = cities[province]?.find(c => c.name === cityName);

    if (city) {
        // Loop through barangays of the selected city
        city.barangays.forEach(barangay => {
            const option = document.createElement('option');
            option.value = barangay; // Set barangay name as the value
            option.textContent = barangay; // Display barangay name as text
            barangaySelect.appendChild(option); // Append to the barangay dropdown
        });
    }
}

// Trigger population when province or city is selected
document.getElementById('province').addEventListener('change', function() {
    populateCities(this.value); // Populate city dropdown when province changes
    document.getElementById('barangay').innerHTML = '<option value="" disabled selected>Select Barangay</option>'; // Reset barangay
});

document.getElementById('city').addEventListener('change', function() {
    const province = document.getElementById('province').value;
    populateBarangays(this.value, province); // Populate barangay dropdown when city changes
});



const programs = {
    "College of Agriculture and Forestry": [
        "Bachelor of Science in Agronomy", 
        "Bachelor of Science in Animal Science", 
        "Bachelor of Science in Forestry"
    ],
    "College of Arts and Sciences": [
        "Bachelor of Science in Computer Science", 
        "Bachelor of Science in Information Technology"
    ],
    "College of Business Administration": [
        "Bachelor of Science in Business Administration Major in Human Resource Management", 
        "Bachelor of Science in Hospitality Management", 
        "Bachelor of Science in Office Administration"
    ],
    "College of Criminal Justice Education": [
        "Bachelor of Science in Criminology"
    ],
    "College of Industrial Technology": [
        "Bachelor of Science in Industrial Technology Major in Automotive", 
        "Bachelor of Science in Industrial Technology Major in Computer Technology", 
        "Bachelor of Science in Industrial Technology Major in Electrical"
    ],
    "College of Teacher Education": [
        "Bachelor of Elementary Education Major in General Curriculum",
        "Bachelor of Secondary Education Major in English",
        "Bachelor of Secondary Education Major in Mathematics", 
        "Bachelor of Secondary Education Major in Science"
    ]
};


// Function to update programs based on selected college
function updatePrograms(selectedCollege) {
    const programSelect = document.getElementById('program');
    programSelect.innerHTML = '<option value="" disabled selected>Select Program</option>';
    if (programs[selectedCollege]) {
        programs[selectedCollege].forEach(program => {
            const option = document.createElement('option');
            option.value = program;
            option.textContent = program;
            programSelect.appendChild(option);
        });
    }
}

// Function to handle transition to the next section
function goToNext() {
    const section1 = document.getElementById('section1');
    const section2 = document.getElementById('section2');
    const college = document.getElementById('college').value;
    const program = document.getElementById('program').value;

    if (college && program) {
        section1.classList.add('hidden');
        section2.classList.remove('hidden');
    } else {
        alert("Please select both College and Program to proceed.");
    }
}

// Attach event listeners after DOM content is loaded
document.addEventListener('DOMContentLoaded', () => {
    const collegeSelect = document.getElementById('college');
    collegeSelect.addEventListener('change', (event) => updatePrograms(event.target.value));

    const nextButton = document.getElementById('nextButton');
    nextButton.addEventListener('click', goToNext);
});











  // Toggle profile menu visibility
function toggleProfileMenu() {
    var menu = document.getElementById('profileMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}


// Close menu when clicking outside
document.addEventListener('click', function (event) {
    const profileMenu = document.getElementById('profileMenu');
    const profileContainer = document.querySelector('.profile-section');

    if (profileMenu.style.display === 'block' && !profileContainer.contains(event.target)) {
        profileMenu.style.display = 'none';
    }
});

// Trigger file input when "Change Photo" button is clicked
function triggerFileInput() {
    document.getElementById('profilePicInput').click();
}

// Preview image before uploading
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('profilePic').src = e.target.result;
            document.getElementById('defaultProfile').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

// Upload the image (called when user selects a file)
function uploadImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Update profile picture
            document.getElementById('profilePic').src = e.target.result;
            // Hide default icon if picture is uploaded
            document.getElementById('defaultProfileIcon').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

// Trigger file input click when default icon is clicked
document.getElementById('defaultProfileIcon').addEventListener('click', function() {
    document.getElementById('profilePicInput').click();
});

// Toggle sidebar visibility and content
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContainer = document.getElementById('main-container');

    if (sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
        mainContainer.style.marginLeft = '0';
    } else {
        sidebar.classList.add('active');
        mainContainer.style.marginLeft = '10px';
    }
}


function navigate(page) {
    const contentArea = document.getElementById('main-content');
    fetch(page)
        .then(response => response.text())
        .then(data => {
            contentArea.innerHTML = data;
        })
        .catch(error => {
            console.error('Error fetching page:', error);
            contentArea.innerHTML = '<p>Error loading content.</p>';
        });
}


