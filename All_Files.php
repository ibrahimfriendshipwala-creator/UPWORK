<?php
// setup.php - Run this once to create database tables
$host = 'localhost'; // Assuming localhost; if different, change accordingly
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('client', 'freelancer')
)";
$conn->query($sql);

// Freelancer profiles
$sql = "CREATE TABLE IF NOT EXISTS freelancer_profiles (
    user_id INT PRIMARY KEY,
    skills TEXT,
    experience TEXT,
    portfolio TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
$conn->query($sql);

// Client profiles
$sql = "CREATE TABLE IF NOT EXISTS client_profiles (
    user_id INT PRIMARY KEY,
    company VARCHAR(100),
    description TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
$conn->query($sql);

// Jobs table with category, type, experience_level
$sql = "CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    budget DECIMAL(10,2),
    deadline DATE,
    category VARCHAR(50),
    type ENUM('hourly', 'fixed'),
    experience_level ENUM('entry', 'intermediate', 'expert'),
    client_id INT,
    FOREIGN KEY (client_id) REFERENCES users(id)
)";
$conn->query($sql);

// Proposals
$sql = "CREATE TABLE IF NOT EXISTS proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    freelancer_id INT,
    bid DECIMAL(10,2),
    message TEXT,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (job_id) REFERENCES jobs(id),
    FOREIGN KEY (freelancer_id) REFERENCES users(id)
)";
$conn->query($sql);

// Messages
$sql = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_id INT,
    to_id INT,
    message TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_id) REFERENCES users(id),
    FOREIGN KEY (to_id) REFERENCES users(id)
)";
$conn->query($sql);

// Contracts
$sql = "CREATE TABLE IF NOT EXISTS contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    freelancer_id INT,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    start_date DATE,
    end_date DATE,
    FOREIGN KEY (job_id) REFERENCES jobs(id),
    FOREIGN KEY (freelancer_id) REFERENCES users(id)
)";
$conn->query($sql);

echo "Tables created successfully.";
$conn->close();
?>
php<?php
// index.php - Homepage
session_start();
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch featured jobs (latest 5)
$jobs_sql = "SELECT * FROM jobs ORDER BY id DESC LIMIT 5";
$jobs_result = $conn->query($jobs_sql);

// Fetch featured freelancers (latest 5)
$freelancers_sql = "SELECT u.username, f.skills FROM users u JOIN freelancer_profiles f ON u.id = f.user_id WHERE u.role = 'freelancer' ORDER BY u.id DESC LIMIT 5";
$freelancers_result = $conn->query($freelancers_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelance Marketplace - Home</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f8f9fa; color: #333; }
        header { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 40px 20px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        header h1 { margin: 0; font-size: 2.5em; }
        nav { background: white; padding: 10px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        nav a { color: #28a745; margin: 0 20px; text-decoration: none; font-weight: bold; transition: color 0.3s; }
        nav a:hover { color: #198754; }
        .section { padding: 40px 20px; max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; margin-bottom: 30px; }
        .job-list, .freelancer-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(0,0,0,0.15); }
        .card h3 { color: #198754; margin-top: 0; }
        .card p { margin: 10px 0; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #198754; }
        @media (max-width: 768px) { .job-list, .freelancer-list { grid-template-columns: 1fr; } header h1 { font-size: 2em; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Freelance Marketplace</h1>
    </header>
    <nav>
        <?php if (isset($_SESSION['user_id'])) { ?>
            <a href="profile.php">Profile</a>
            <?php if ($_SESSION['role'] == 'client') { ?>
                <a href="post_job.php">Post Job</a>
                <a href="my_jobs.php">My Jobs</a>
            <?php } ?>
            <?php if ($_SESSION['role'] == 'freelancer') { ?>
                <a href="jobs.php">Browse Jobs</a>
                <a href="my_proposals.php">My Proposals</a>
            <?php } ?>
            <a href="messages.php">Messages</a>
            <a href="contracts.php">Contracts</a>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>
        <?php } ?>
    </nav>
    <div class="section">
        <h2>Featured Jobs</h2>
        <div class="job-list">
            <?php if ($jobs_result->num_rows > 0) { while ($job = $jobs_result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...</p>
                    <p>Budget: $<?php echo $job['budget']; ?> (<?php echo $job['type']; ?>)</p>
                    <p>Deadline: <?php echo $job['deadline']; ?></p>
                    <p>Category: <?php echo htmlspecialchars($job['category']); ?></p>
                    <p>Experience: <?php echo ucfirst($job['experience_level']); ?></p>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'freelancer') { ?>
                        <button onclick="window.location.href='apply.php?job_id=<?php echo $job['id']; ?>'">Apply</button>
                    <?php } ?>
                </div>
            <?php }} else { echo "<p>No jobs available.</p>"; } ?>
        </div>
    </div>
    <div class="section">
        <h2>Featured Freelancers</h2>
        <div class="freelancer-list">
            <?php if ($freelancers_result->num_rows > 0) { while ($fl = $freelancers_result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($fl['username']); ?></h3>
                    <p>Skills: <?php echo htmlspecialchars($fl['skills']); ?></p>
                </div>
            <?php }} else { echo "<p>No freelancers available.</p>"; } ?>
        </div>
    </div>
    <script>
        // Basic JS for interactivity if needed
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// signup.php
session_start();
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
        $user_id = $conn->insert_id;
        if ($role == 'freelancer') {
            $sql = "INSERT INTO freelancer_profiles (user_id, skills, experience, portfolio) VALUES ($user_id, '', '', '')";
        } else {
            $sql = "INSERT INTO client_profiles (user_id, company, description) VALUES ($user_id, '', '')";
        }
        $conn->query($sql);
        echo "<script>window.location.href = 'login.php';</script>";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(to bottom, #f8f9fa, #e9ecef); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        form { max-width: 400px; width: 100%; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { color: #28a745; text-align: center; margin-bottom: 20px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ced4da; border-radius: 6px; font-size: 1em; transition: border-color 0.3s; }
        input:focus, select:focus { border-color: #28a745; outline: none; }
        button { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 1em; transition: background 0.3s; }
        button:hover { background: linear-gradient(to right, #198754, #157347); }
        .error { color: red; text-align: center; margin-top: 10px; }
        @media (max-width: 480px) { form { padding: 20px; } }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Signup</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="client">Client</option>
            <option value="freelancer">Freelancer</option>
        </select>
        <button type="submit">Signup</button>
        <?php if ($error) { echo "<p class='error'>$error</p>"; } ?>
    </form>
    <script>
        // JS validation example
        document.querySelector('form').addEventListener('submit', function(e) {
            if (document.querySelector('input[type="password"]').value.length < 6) {
                alert('Password must be at least 6 characters');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// login.php
session_start();
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            echo "<script>window.location.href = 'index.php';</script>";
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "No user found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(to bottom, #f8f9fa, #e9ecef); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        form { max-width: 400px; width: 100%; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { color: #28a745; text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ced4da; border-radius: 6px; font-size: 1em; transition: border-color 0.3s; }
        input:focus { border-color: #28a745; outline: none; }
        button { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 1em; transition: background 0.3s; }
        button:hover { background: linear-gradient(to right, #198754, #157347); }
        .error { color: red; text-align: center; margin-top: 10px; }
        @media (max-width: 480px) { form { padding: 20px; } }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if ($error) { echo "<p class='error'>$error</p>"; } ?>
    </form>
    <script>
        // JS for form
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// logout.php
session_start();
session_destroy();
echo "<script>window.location.href = 'index.php';</script>";
?>
php<?php
// profile.php - Profile management
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($role == 'freelancer') {
        $skills = mysqli_real_escape_string($conn, $_POST['skills']);
        $experience = mysqli_real_escape_string($conn, $_POST['experience']);
        $portfolio = mysqli_real_escape_string($conn, $_POST['portfolio']);
        $sql = "UPDATE freelancer_profiles SET skills='$skills', experience='$experience', portfolio='$portfolio' WHERE user_id=$user_id";
    } else {
        $company = mysqli_real_escape_string($conn, $_POST['company']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $sql = "UPDATE client_profiles SET company='$company', description='$description' WHERE user_id=$user_id";
    }
    if ($conn->query($sql)) {
        $message = "Profile updated successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
if ($role == 'freelancer') {
    $sql = "SELECT * FROM freelancer_profiles WHERE user_id=$user_id";
    $profile = $conn->query($sql)->fetch_assoc();
} else {
    $sql = "SELECT * FROM client_profiles WHERE user_id=$user_id";
    $profile = $conn->query($sql)->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { color: #28a745; text-align: center; }
        form { display: flex; flex-direction: column; }
        label { margin: 10px 0 5px; color: #495057; }
        input, textarea { padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1em; }
        button { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; transition: background 0.3s; }
        button:hover { background: linear-gradient(to right, #198754, #157347); }
        .message { text-align: center; color: #28a745; margin-top: 10px; }
        .error { color: red; }
        @media (max-width: 480px) { .container { padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Profile</h2>
        <form method="POST">
            <?php if ($role == 'freelancer') { ?>
                <label>Skills</label>
                <textarea name="skills"><?php echo htmlspecialchars($profile['skills']); ?></textarea>
                <label>Experience</label>
                <textarea name="experience"><?php echo htmlspecialchars($profile['experience']); ?></textarea>
                <label>Portfolio</label>
                <textarea name="portfolio"><?php echo htmlspecialchars($profile['portfolio']); ?></textarea>
            <?php } else { ?>
                <label>Company Name</label>
                <input type="text" name="company" value="<?php echo htmlspecialchars($profile['company']); ?>">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($profile['description']); ?></textarea>
            <?php } ?>
            <button type="submit">Update Profile</button>
        </form>
        <?php if ($message) { echo "<p class='message " . (strpos($message, 'Error') !== false ? 'error' : '') . "'>$message</p>"; } ?>
    </div>
    <script>
        // JS for textarea auto-resize if needed
        document.querySelectorAll('textarea').forEach(ta => {
            ta.style.height = ta.scrollHeight + 'px';
            ta.addEventListener('input', () => ta.style.height = ta.scrollHeight + 'px');
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// post_job.php - For clients to post jobs
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $type = $_POST['type'];
    $experience_level = $_POST['experience_level'];
    $client_id = $_SESSION['user_id'];
    $sql = "INSERT INTO jobs (title, description, budget, deadline, category, type, experience_level, client_id) VALUES ('$title', '$description', $budget, '$deadline', '$category', '$type', '$experience_level', $client_id)";
    if ($conn->query($sql)) {
        echo "<script>window.location.href = 'my_jobs.php';</script>";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { color: #28a745; text-align: center; }
        form { display: flex; flex-direction: column; }
        label { margin: 10px 0 5px; color: #495057; }
        input, select, textarea { padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1em; }
        button { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; transition: background 0.3s; }
        button:hover { background: linear-gradient(to right, #198754, #157347); }
        .error { color: red; text-align: center; margin-top: 10px; }
        @media (max-width: 480px) { .container { padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Post a New Job</h2>
        <form method="POST">
            <label>Title</label>
            <input type="text" name="title" required>
            <label>Description</label>
            <textarea name="description" required></textarea>
            <label>Budget</label>
            <input type="number" name="budget" step="0.01" required>
            <label>Deadline</label>
            <input type="date" name="deadline" required>
            <label>Category</label>
            <input type="text" name="category" required>
            <label>Type</label>
            <select name="type" required>
                <option value="hourly">Hourly</option>
                <option value="fixed">Fixed</option>
            </select>
            <label>Experience Level</label>
            <select name="experience_level" required>
                <option value="entry">Entry</option>
                <option value="intermediate">Intermediate</option>
                <option value="expert">Expert</option>
            </select>
            <button type="submit">Post Job</button>
        </form>
        <?php if ($message) { echo "<p class='error'>$message</p>"; } ?>
    </div>
    <script>
        // JS for date validation
        document.querySelector('input[type="date"]').min = new Date().toISOString().split("T")[0];
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// jobs.php - Browse jobs with search and filters for freelancers
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Build query with filters
$where = "WHERE 1=1";
$params = [];
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND title LIKE '%$search%'";
}
if (isset($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $where .= " AND category = '$category'";
}
if (isset($_GET['min_budget'])) {
    $min_budget = $_GET['min_budget'];
    $where .= " AND budget >= $min_budget";
}
if (isset($_GET['max_budget'])) {
    $max_budget = $_GET['max_budget'];
    $where .= " AND budget <= $max_budget";
}
if (isset($_GET['type'])) {
    $type = $_GET['type'];
    $where .= " AND type = '$type'";
}
if (isset($_GET['experience_level'])) {
    $experience_level = $_GET['experience_level'];
    $where .= " AND experience_level = '$experience_level'";
}
$sql = "SELECT * FROM jobs $where ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        form { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; justify-content: center; }
        input, select { padding: 10px; border: 1px solid #ced4da; border-radius: 6px; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        .job-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        @media (max-width: 768px) { form { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Browse Jobs</h2>
        <form method="GET">
            <input type="text" name="search" placeholder="Search by title" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <input type="text" name="category" placeholder="Category" value="<?php echo isset($_GET['category']) ? htmlspecialchars($_GET['category']) : ''; ?>">
            <input type="number" name="min_budget" placeholder="Min Budget" value="<?php echo isset($_GET['min_budget']) ? htmlspecialchars($_GET['min_budget']) : ''; ?>">
            <input type="number" name="max_budget" placeholder="Max Budget" value="<?php echo isset($_GET['max_budget']) ? htmlspecialchars($_GET['max_budget']) : ''; ?>">
            <select name="type">
                <option value="">Type</option>
                <option value="hourly" <?php echo isset($_GET['type']) && $_GET['type'] == 'hourly' ? 'selected' : ''; ?>>Hourly</option>
                <option value="fixed" <?php echo isset($_GET['type']) && $_GET['type'] == 'fixed' ? 'selected' : ''; ?>>Fixed</option>
            </select>
            <select name="experience_level">
                <option value="">Experience Level</option>
                <option value="entry" <?php echo isset($_GET['experience_level']) && $_GET['experience_level'] == 'entry' ? 'selected' : ''; ?>>Entry</option>
                <option value="intermediate" <?php echo isset($_GET['experience_level']) && $_GET['experience_level'] == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                <option value="expert" <?php echo isset($_GET['experience_level']) && $_GET['experience_level'] == 'expert' ? 'selected' : ''; ?>>Expert</option>
            </select>
            <button type="submit">Filter</button>
        </form>
        <div class="job-list">
            <?php if ($result->num_rows > 0) { while ($job = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...</p>
                    <p>Budget: $<?php echo $job['budget']; ?> (<?php echo $job['type']; ?>)</p>
                    <p>Deadline: <?php echo $job['deadline']; ?></p>
                    <p>Category: <?php echo htmlspecialchars($job['category']); ?></p>
                    <p>Experience: <?php echo ucfirst($job['experience_level']); ?></p>
                    <button onclick="window.location.href='apply.php?job_id=<?php echo $job['id']; ?>'">Apply</button>
                </div>
            <?php }} else { echo "<p>No jobs match your filters.</p>"; } ?>
        </div>
    </div>
    <script>
        // JS for form
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// apply.php - Submit proposal for a job
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer' || !isset($_GET['job_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$job_id = $_GET['job_id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bid = $_POST['bid'];
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $freelancer_id = $_SESSION['user_id'];
    $sql = "INSERT INTO proposals (job_id, freelancer_id, bid, message) VALUES ($job_id, $freelancer_id, $bid, '$msg')";
    if ($conn->query($sql)) {
        echo "<script>window.location.href = 'my_proposals.php';</script>";
    } else {
        $message = "Error: " . $conn->error;
    }
}
// Fetch job details
$job_sql = "SELECT * FROM jobs WHERE id = $job_id";
$job = $conn->query($job_sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { color: #28a745; text-align: center; }
        form { display: flex; flex-direction: column; }
        label { margin: 10px 0 5px; color: #495057; }
        input, textarea { padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1em; }
        button { background: linear-gradient(to right, #28a745, #198754); color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; margin-top: 20px; transition: background 0.3s; }
        button:hover { background: linear-gradient(to right, #198754, #157347); }
        .error { color: red; text-align: center; margin-top: 10px; }
        .job-info { margin-bottom: 20px; }
        @media (max-width: 480px) { .container { padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply for <?php echo htmlspecialchars($job['title']); ?></h2>
        <div class="job-info">
            <p><?php echo htmlspecialchars($job['description']); ?></p>
            <p>Budget: $<?php echo $job['budget']; ?> (<?php echo $job['type']; ?>)</p>
        </div>
        <form method="POST">
            <label>Your Bid</label>
            <input type="number" name="bid" step="0.01" required>
            <label>Message</label>
            <textarea name="message" required></textarea>
            <button type="submit">Submit Proposal</button>
        </form>
        <?php if ($message) { echo "<p class='error'>$message</p>"; } ?>
    </div>
    <script>
        // JS for form
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// my_jobs.php - For clients to view their posted jobs
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$client_id = $_SESSION['user_id'];
$sql = "SELECT * FROM jobs WHERE client_id = $client_id ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Jobs</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        .job-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        @media (max-width: 768px) { .job-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>My Posted Jobs</h2>
        <div class="job-list">
            <?php if ($result->num_rows > 0) { while ($job = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p>Budget: $<?php echo $job['budget']; ?> (<?php echo $job['type']; ?>)</p>
                    <p>Deadline: <?php echo $job['deadline']; ?></p>
                    <button onclick="window.location.href='view_proposals.php?job_id=<?php echo $job['id']; ?>'">View Proposals</button>
                </div>
            <?php }} else { echo "<p>You have no posted jobs.</p>"; } ?>
        </div>
    </div>
    <script>
        // JS
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// view_proposals.php - View proposals for a job and hire
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client' || !isset($_GET['job_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$job_id = $_GET['job_id'];
// Check if job belongs to client
$check_sql = "SELECT * FROM jobs WHERE id = $job_id AND client_id = {$_SESSION['user_id']}";
if ($conn->query($check_sql)->num_rows == 0) {
    echo "<script>window.location.href = 'my_jobs.php';</script>";
    exit;
}
// Handle accept/reject
if (isset($_GET['accept'])) {
    $proposal_id = $_GET['accept'];
    $freelancer_id = $_GET['freelancer_id'];
    $sql = "UPDATE proposals SET status = 'accepted' WHERE id = $proposal_id";
    $conn->query($sql);
    // Create contract
    $start_date = date('Y-m-d');
    $contract_sql = "INSERT INTO contracts (job_id, freelancer_id, start_date) VALUES ($job_id, $freelancer_id, '$start_date')";
    $conn->query($contract_sql);
    // Reject others
    $reject_sql = "UPDATE proposals SET status = 'rejected' WHERE job_id = $job_id AND id != $proposal_id";
    $conn->query($reject_sql);
    echo "<script>window.location.href = 'contracts.php';</script>";
}
if (isset($_GET['reject'])) {
    $proposal_id = $_GET['reject'];
    $sql = "UPDATE proposals SET status = 'rejected' WHERE id = $proposal_id";
    $conn->query($sql);
    echo "<script>window.location.href = 'view_proposals.php?job_id=$job_id';</script>";
}
// Fetch proposals
$sql = "SELECT p.*, u.username FROM proposals p JOIN users u ON p.freelancer_id = u.id WHERE p.job_id = $job_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Proposals</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        .proposal-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .accept { background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; margin-right: 10px; }
        .reject { background: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; }
        @media (max-width: 768px) { .proposal-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Proposals for Job</h2>
        <div class="proposal-list">
            <?php if ($result->num_rows > 0) { while ($prop = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($prop['username']); ?></h3>
                    <p>Bid: $<?php echo $prop['bid']; ?></p>
                    <p>Message: <?php echo htmlspecialchars($prop['message']); ?></p>
                    <p>Status: <?php echo ucfirst($prop['status']); ?></p>
                    <?php if ($prop['status'] == 'pending') { ?>
                        <button class="accept" onclick="window.location.href='view_proposals.php?job_id=<?php echo $job_id; ?>&accept=<?php echo $prop['id']; ?>&freelancer_id=<?php echo $prop['freelancer_id']; ?>'">Accept</button>
                        <button class="reject" onclick="window.location.href='view_proposals.php?job_id=<?php echo $job_id; ?>&reject=<?php echo $prop['id']; ?>'">Reject</button>
                    <?php } ?>
                </div>
            <?php }} else { echo "<p>No proposals yet.</p>"; } ?>
        </div>
    </div>
    <script>
        // JS
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// my_proposals.php - For freelancers to view their proposals
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$freelancer_id = $_SESSION['user_id'];
$sql = "SELECT p.*, j.title FROM proposals p JOIN jobs j ON p.job_id = j.id WHERE p.freelancer_id = $freelancer_id ORDER BY p.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Proposals</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        .proposal-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        @media (max-width: 768px) { .proposal-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>My Proposals</h2>
        <div class="proposal-list">
            <?php if ($result->num_rows > 0) { while ($prop = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3>Job: <?php echo htmlspecialchars($prop['title']); ?></h3>
                    <p>Bid: $<?php echo $prop['bid']; ?></p>
                    <p>Message: <?php echo htmlspecialchars($prop['message']); ?></p>
                    <p>Status: <?php echo ucfirst($prop['status']); ?></p>
                </div>
            <?php }} else { echo "<p>You have no proposals.</p>"; } ?>
        </div>
    </div>
    <script>
        // JS
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// messages.php - Messaging system
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$current_user = $_SESSION['user_id'];
// Send message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['to_id']) && isset($_POST['message'])) {
    $to_id = $_POST['to_id'];
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $sql = "INSERT INTO messages (from_id, to_id, message) VALUES ($current_user, $to_id, '$msg')";
    $conn->query($sql);
}
// Get to_id if set
$to_id = isset($_GET['to']) ? $_GET['to'] : null;
// Fetch conversations (unique users talked to)
$conv_sql = "SELECT DISTINCT CASE WHEN from_id = $current_user THEN to_id ELSE from_id END AS user_id, u.username 
             FROM messages m JOIN users u ON (CASE WHEN from_id = $current_user THEN to_id ELSE from_id END) = u.id 
             WHERE from_id = $current_user OR to_id = $current_user ORDER BY MAX(m.timestamp) DESC";
$convs = $conn->query($conv_sql);
// Fetch messages if to_id set
$msgs = [];
if ($to_id) {
    $msgs_sql = "SELECT m.*, uf.username AS from_name, ut.username AS to_name FROM messages m 
                 JOIN users uf ON m.from_id = uf.id JOIN users ut ON m.to_id = ut.id 
                 WHERE (from_id = $current_user AND to_id = $to_id) OR (from_id = $to_id AND to_id = $current_user) ORDER BY timestamp";
    $msgs = $conn->query($msgs_sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; display: flex; }
        .sidebar { width: 30%; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); padding: 20px; }
        .chat { width: 70%; padding: 20px; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); margin-left: 20px; }
        h2 { color: #28a745; }
        .conv-list { list-style: none; padding: 0; }
        .conv-list li { padding: 10px; border-bottom: 1px solid #dee2e6; cursor: pointer; transition: background 0.3s; }
        .conv-list li:hover { background: #e9ecef; }
        .msg { padding: 10px; margin: 10px 0; border-radius: 8px; }
        .sent { background: #d4edda; align-self: flex-end; }
        .received { background: #e9ecef; }
        form { display: flex; margin-top: 20px; }
        textarea { flex: 1; padding: 10px; border: 1px solid #ced4da; border-radius: 6px; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; margin-left: 10px; }
        @media (max-width: 768px) { body { flex-direction: column; } .sidebar, .chat { width: 100%; margin: 0 0 20px; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Conversations</h2>
        <ul class="conv-list">
            <?php while ($conv = $convs->fetch_assoc()) { ?>
                <li onclick="window.location.href='messages.php?to=<?php echo $conv['user_id']; ?>'"><?php echo htmlspecialchars($conv['username']); ?></li>
            <?php } ?>
        </ul>
    </div>
    <div class="chat">
        <?php if ($to_id) { ?>
            <h2>Chat with <?php echo htmlspecialchars($msgs->num_rows > 0 ? $msgs->fetch_assoc()['to_name'] : 'User'); ?></h2>
            <div class="msg-container">
                <?php mysqli_data_seek($msgs, 0); while ($msg = $msgs->fetch_assoc()) { ?>
                    <div class="msg <?php echo $msg['from_id'] == $current_user ? 'sent' : 'received'; ?>">
                        <strong><?php echo htmlspecialchars($msg['from_name']); ?>:</strong> <?php echo htmlspecialchars($msg['message']); ?>
                        <small><?php echo $msg['timestamp']; ?></small>
                    </div>
                <?php } ?>
            </div>
            <form method="POST">
                <input type="hidden" name="to_id" value="<?php echo $to_id; ?>">
                <textarea name="message" placeholder="Type message" required></textarea>
                <button type="submit">Send</button>
            </form>
        <?php } else { ?>
            <h2>Select a conversation</h2>
        <?php } ?>
    </div>
    <script>
        // Auto scroll to bottom
        const msgContainer = document.querySelector('.msg-container');
        if (msgContainer) msgContainer.scrollTop = msgContainer.scrollHeight;
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// contracts.php - Manage contracts
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$host = 'localhost';
$db = 'dbafe253qj7qtw';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
// Handle complete contract
if (isset($_GET['complete'])) {
    $contract_id = $_GET['complete'];
    // Check permission
    if ($role == 'client') {
        $check_sql = "SELECT * FROM contracts c JOIN jobs j ON c.job_id = j.id WHERE c.id = $contract_id AND j.client_id = $user_id";
    } else {
        $check_sql = "SELECT * FROM contracts WHERE id = $contract_id AND freelancer_id = $user_id";
    }
    if ($conn->query($check_sql)->num_rows > 0) {
        $sql = "UPDATE contracts SET status = 'completed', end_date = CURDATE() WHERE id = $contract_id";
        $conn->query($sql);
        echo "<script>window.location.href = 'contracts.php';</script>";
    }
}
// Fetch contracts
if ($role == 'client') {
    $sql = "SELECT c.*, j.title, u.username AS freelancer_name FROM contracts c JOIN jobs j ON c.job_id = j.id JOIN users u ON c.freelancer_id = u.id WHERE j.client_id = $user_id";
} else {
    $sql = "SELECT c.*, j.title, u.username AS client_name FROM contracts c JOIN jobs j ON c.job_id = j.id JOIN users u ON j.client_id = u.id WHERE c.freelancer_id = $user_id";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contracts</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        .contract-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        .completed { background: #6c757d; }
        @media (max-width: 768px) { .contract-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Contracts</h2>
        <div class="contract-list">
            <?php if ($result->num_rows > 0) { while ($contract = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3>Job: <?php echo htmlspecialchars($contract['title']); ?></h3>
                    <p><?php echo $role == 'client' ? 'Freelancer: ' . htmlspecialchars($contract['freelancer_name']) : 'Client: ' . htmlspecialchars($contract['client_name']); ?></p>
                    <p>Status: <?php echo ucfirst($contract['status']); ?></p>
                    <p>Start Date: <?php echo $contract['start_date']; ?></p>
                    <?php if ($contract['end_date']) { ?>
                        <p>End Date: <?php echo $contract['end_date']; ?></p>
                    <?php } ?>
                    <?php if ($contract['status'] == 'active') { ?>
                        <button onclick="window.location.href='contracts.php?complete=<?php echo $contract['id']; ?>'">Mark as Completed</button>
                    <?php } ?>
                    <button onclick="window.location.href='messages.php?to=<?php echo $role == "client" ? $contract["freelancer_id"] : $contract["client_id"] ?>'">Message</button>
                </div>
            <?php }} else { echo "<p>No contracts.</p>"; } ?>
        </div>
    </div>
    <script>
        // JS
    </script>
</body>
</html>
<?php $conn->close(); ?>
