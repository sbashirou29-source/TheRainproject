<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. DATABASE CONNECTION (Ensuring $conn is defined)
// If confi.php doesn't define $conn, we define it here as a fallback
require_once 'confi.php'; 

if (!isset($conn) || $conn->connect_error) {
    $conn = new mysqli('localhost', 'root', '', 'hfinder');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
}

// 2. DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM agents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>window.location.href='Dashboard.php?page=agent';</script>";
    exit;
}

// 3. SAVE/UPDATE LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_agent'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone']);
    $region = $_POST['region'];
    $quarter = trim($_POST['quarter']);
    $is_trusted = isset($_POST['is_trusted']) ? 1 : 0;
    $agent_id = $_POST['agent_id'] ?? '';

    // Default image fallback
    $image_name = !empty($_POST['existing_image']) ? $_POST['existing_image'] : 'default-agent.png';

    // Image Upload Handler
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/agents/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $clean_name = preg_replace("/[^A-Za-z0-9.]/", "_", basename($_FILES['image']['name']));
        $new_image_name = time() . "_" . $clean_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $new_image_name)) {
            $image_name = $new_image_name;
        }
    }

    if (!empty($agent_id)) {
        // UPDATE (8 parameters)
        $stmt = $conn->prepare("UPDATE agents SET name=?, email=?, phone=?, region=?, quarter=?, image=?, is_trusted=? WHERE id=?");
        $stmt->bind_param("ssssssii", $name, $email, $phone, $region, $quarter, $image_name, $is_trusted, $agent_id);
    } else {
        // INSERT (7 parameters)
        $stmt = $conn->prepare("INSERT INTO agents (name, email, phone, region, quarter, image, is_trusted) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $name, $email, $phone, $region, $quarter, $image_name, $is_trusted);
    }
    $stmt->execute();
    echo "<script>window.location.href='Dashboard.php?page=agent';</script>";
    exit;
}

// 4. FETCH DATA (Now safe because $conn is verified above)
$trusted_agents = $conn->query("SELECT * FROM agents WHERE is_trusted = 1")->fetch_all(MYSQLI_ASSOC);
$all_agents = $conn->query("SELECT * FROM agents ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);

// Helper function to display image correctly
function getAgentImage($agent) {
    if (is_array($agent)) {
        $img = $agent['image'] ?? '';
    } else {
        $img = $agent;
    }
    $path = "uploads/agents/" . $img;
    return (file_exists($path) && !empty($img)) ? $path : "img/default-agent.png";
}
?>


<!-- UI & STYLING -->
<link href="https://jsdelivr.net" rel="stylesheet">
<link rel="stylesheet" href="https://cloudflare.com">

<style>
    .agent-page { width: 100%; padding: 10px; background: #fdfdfd; }
    .t-card { background: #fff; border-radius: 20px; border: 1px solid #eee; padding: 25px; text-align: center; position: relative; transition: 0.3s; }
    .t-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    
    .table-container { background: #fff; border-radius: 20px; border: 1px solid #eee; overflow: hidden; margin-top: 20px; }
    .table thead th { background: #f8f9fa; color: #888; font-size: 11px; text-transform: uppercase; padding: 15px; border: none; }
    .table td { padding: 15px; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }

    #agentModalOverlay { 
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); 
        z-index: 9999; align-items: center; justify-content: center; padding: 15px;
    }
    #agentModalOverlay.active { display: flex; }
    .modal-box { background: #fff; width: 100%; max-width: 550px; border-radius: 25px; overflow: hidden; animation: fadeIn 0.3s ease; }
</style>

<div class="agent-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Agents</h2>
        <button onclick="openModal()" class="btn btn-primary px-4 py-2 fw-bold rounded-pill">
            <i class="fas fa-plus-circle me-2"></i> Register Agent
        </button>
    </div>

    <!-- Trusted Grid -->
    <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-star text-warning me-2"></i> TRUSTED AGENTS</h6>
    <div class="row g-3 mb-5">
        <?php foreach($trusted_agents as $agent): ?>
        <div class="col-6 col-md-3">
            <div class="t-card">
                <img src="<?= getAgentImage($agent) ?>" class="rounded-circle border mb-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" alt="<?= htmlspecialchars($agent['name']) ?>">
                <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($agent['name']) ?></h6>
                <p class="text-muted small mb-3"><?= $agent['phone'] ?></p>
                <div class="d-flex justify-content-center gap-2">
                    <button onclick='editAgent(<?= json_encode($agent) ?>)' class="btn btn-sm btn-light border text-primary"><i class="fas fa-edit"></i></button>
                    <a href="?page=agent&delete=<?= $agent['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete agent?')"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Full Table -->
    <h6 class="fw-bold text-secondary mb-3">ALL STAFF</h6>
    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Agent Profile</th>
                        <th class="d-none d-md-table-cell">Region</th>
                        <th>Contact</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($all_agents as $agent): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= getAgentImage($agent) ?>" class="rounded-circle me-3 border" style="width: 40px; height: 40px; object-fit: cover;" alt="<?= htmlspecialchars($agent['name']) ?>">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($agent['name']) ?></div>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell text-muted small"><?= $agent['quarter'] ?>, <?= $agent['region'] ?></td>
                        <td class="fw-semibold small"><?= $agent['phone'] ?></td>
                        <td class="text-end">
                            <button onclick='editAgent(<?= json_encode($agent) ?>)' class="btn btn-sm btn-link text-primary me-2"><i class="fas fa-pen"></i></button>
                            <a href="?page=agent&delete=<?= $agent['id'] ?>" class="btn btn-sm btn-link text-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL OVERLAY -->
<div id="agentModalOverlay">
    <div class="modal-box shadow-lg">
        <div class="p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold m-0" id="modalTitle">Register Agent</h5>
            <button onclick="closeModal()" class="btn-close"></button>
        </div>
        <form method="POST" enctype="multipart/form-data" class="p-4">
            <input type="hidden" name="agent_id" id="agent_id">
            <input type="hidden" name="existing_image" id="existing_image">
            
            <div class="text-center mb-4">
                <div class="position-relative d-inline-block">
                    <img id="imgPrev" src="img/default-agent.png" class="rounded-circle border shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                    <label class="position-absolute bottom-0 end-0 bg-primary text-white p-2 rounded-circle shadow cursor-pointer" style="width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-camera small"></i>
                        <input type="file" name="image" onchange="preview(this)" class="d-none">
                    </label>
                </div>
                <p class="small text-muted mt-2">Click icon to change photo</p>
            </div>

            <div class="row g-3">
                <div class="col-12"><label class="small fw-bold text-muted">FULL NAME</label><input type="text" name="name" id="name" class="form-control bg-light" required></div>
                <div class="col-md-6"><label class="small fw-bold text-muted">EMAIL</label><input type="email" name="email" id="email" class="form-control bg-light"></div>
                <div class="col-md-6"><label class="small fw-bold text-muted">PHONE</label><input type="text" name="phone" id="phone" class="form-control bg-light" required></div>
                <div class="col-md-6"><label class="small fw-bold text-muted">REGION</label>
    <select name="region" id="region" class="form-select bg-light">
    <option value="" disabled selected>Select Region</option>
    <option value="Adamawa">Adamawa</option>
    <option value="Centre">Centre</option>
    <option value="East">East</option>
    <option value="Far North">Far North</option>
    <option value="Littoral">Littoral</option>
    <option value="North">North</option>
    <option value="Northwest">Northwest</option>
    <option value="South">South</option>
    <option value="Southwest">Southwest</option>
    <option value="West">West</option>
     </select>
                </div>
                <div class="col-md-6"><label class="small fw-bold text-muted">QUARTER</label><input type="text" name="quarter" id="quarter" class="form-control bg-light"></div>
            </div>

            <label class="mt-4 p-3 bg-light rounded-4 d-flex align-items-center cursor-pointer">
                <input type="checkbox" name="is_trusted" id="is_trusted" class="form-check-input me-3">
                <span class="small fw-bold text-dark m-0">Feature as Trusted Agent</span>
            </label>

            <button type="submit" name="save_agent" class="btn btn-primary w-100 py-3 mt-4 rounded-pill fw-bold shadow">Save Agent Profile</button>
        </form>
    </div>
</div>

<script>
const overlay = document.getElementById('agentModalOverlay');

function openModal() {
    document.getElementById('modalTitle').innerText = 'Register New Agent';
    document.getElementById('agent_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('quarter').value = '';
    document.getElementById('existing_image').value = 'default-agent.png';
    document.getElementById('is_trusted').checked = false;
    document.getElementById('imgPrev').src = 'img/default-agent.png';
    overlay.classList.add('active');
}

function closeModal() { overlay.classList.remove('active'); }

function editAgent(agent) {
    document.getElementById('modalTitle').innerText = 'Update Agent Profile';
    document.getElementById('agent_id').value = agent.id;
    document.getElementById('name').value = agent.name;
    document.getElementById('email').value = agent.email;
    document.getElementById('phone').value = agent.phone;
    document.getElementById('region').value = agent.region;
    document.getElementById('quarter').value = agent.quarter;
    document.getElementById('existing_image').value = agent.image;
    document.getElementById('is_trusted').checked = (agent.is_trusted == 1);
    
    // Check if image exists before showing
    let imgPath = agent.image ? 'uploads/agents/' + agent.image : 'img/default-agent.png';
    document.getElementById('imgPrev').src = imgPath;
    overlay.classList.add('active');
}

function preview(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { document.getElementById('imgPrev').src = e.target.result; }
        reader.readAsDataURL(input.files[0]);
    }
}
window.onclick = function(e) { if (e.target == overlay) closeModal(); }
</script>
