<?php
require_once 'koneksiMVC.php'; 

$koneksi = new koneksiMVC();
$mysqli = $koneksi->mysqli;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($mysqli, $_POST['name'] ?? '');
    $nim = mysqli_real_escape_string($mysqli, $_POST['NIM'] ?? '');
    $email = mysqli_real_escape_string($mysqli, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $angkatan = intval($_POST['angkatan'] ?? 0);
    $jabatan = mysqli_real_escape_string($mysqli, $_POST['jabatan'] ?? '');

    $fotoPath = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $fileName = basename($_FILES['foto']['name']);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes) && $_FILES['foto']['size'] <= 2 * 1024 * 1024) {
            $newFileName = uniqid() . '.' . $fileType;
            $targetFile = $uploadDir . $newFileName;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
                $fotoPath = $targetFile;
            } else {
                $error = "Failed to upload photo.";
            }
        } else {
            $error = "Invalid photo file. Only JPG, JPEG, PNG, GIF allowed, max 2MB.";
        }
    } else {
        $error = "Photo is required.";
    }

    if (empty($name) || empty($nim) || empty($email) || empty($password) || $angkatan <= 0) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif (isset($error)) {

    } else {

        $checkQuery = "SELECT NIM FROM pengurus_bem WHERE email = '$email'";
        $result = mysqli_query($mysqli, $checkQuery);
        if (mysqli_num_rows($result) > 0) {
            $error = "Email already exists.";
        } else {
            $insertQuery = "INSERT INTO pengurus_bem (nama, nim, email, password,jabatan , angkatan, foto) VALUES ('$name', '$nim', '$email', '$password','$jabatan', $angkatan, '$fotoPath')";
            $insertQuery2 = "INSERT INTO menteri (nama, nim, email, password,jabatan , angkatan, foto) VALUES ('$name', '$nim', '$email', '$password','$jabatan', $angkatan, '$fotoPath')";
            mysqli_query($mysqli, $insertQuery2);
            if (mysqli_query($mysqli, $insertQuery)) {
                $success = "Registration successful! You can now login.";
                header('Location: v_login.php');
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: Calibri, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            transition: background-color 0.3s ease;
        }

        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-container {
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: Calibri, sans-serif;
        }

        button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-family: Calibri, sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .toggle-btn {
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            text-decoration: underline;
            font-family: Calibri, sans-serif;
        }

        .toggle-btn:hover {
            color: #764ba2;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="register-form" class="form-container">
            <h2>Register</h2>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form id="registerForm" method="POST" action="" enctype="multipart/form-data">
                <input type="text" id="registerName" name="name" placeholder="Name" required>
                <input type="text" id="registerNIM" name="NIM" placeholder="NIM" required>
                <input type="email" id="registerEmail" name="email" placeholder="Email" required>
                <input type="password" id="registerPassword" name="password" placeholder="Password" required>
                <input type="number" id="registerAnkatan" name="angkatan" placeholder="Angkatan" required>
                <input type="text" id="registerJabatan" name="jabatan" placeholder="Jabatan" required>
                <label for="registerFoto">Foto Diri</label>
                <input type="file" id="registerFoto" name="foto" accept="image/*" required>
                <button type="submit">Register</button>
            </form>
            <button class="toggle-btn" onclick="redirectToLogin()">Already have an account? Login</button>
        </div>
    </div>

    <script>
        function redirectToLogin() {
            window.location.href = 'v_login.php'; 
        }

        document.getElementById('registerForm').addEventListener('submit', function(event) {
            const name = document.getElementById('registerName').value.trim();
            const nim = document.getElementById('registerNIM').value.trim();
            const email = document.getElementById('registerEmail').value.trim();
            const password = document.getElementById('registerPassword').value.trim();
            const angkatan = document.getElementById('registerAnkatan').value;
            const foto = document.getElementById('registerFoto').files[0];

            if (!name || !nim || !email || !password || !angkatan || !foto) {
                alert('All fields are required.');
                event.preventDefault();
                return;
            }

            if (password.length < 6) {
                alert('Password must be at least 6 characters long.');
                event.preventDefault();
                return;
            }

        });
    </script>
</body>
</html>