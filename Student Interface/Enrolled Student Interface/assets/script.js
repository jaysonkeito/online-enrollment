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



