<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM todos WHERE id = :id");
$stmt->execute([':id' => $id]);
$todo = $stmt->fetch();

if (!$todo) { die("Tugas tidak ditemukan!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    
    if (!empty($title)) {
        $updateStmt = $pdo->prepare("UPDATE todos SET title = :title, description = :description, status = :status WHERE id = :id");
        $updateStmt->execute([':title' => $title, ':description' => $description, ':status' => $status, ':id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - TaskFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 w-full max-w-lg p-6 md:p-8 form-animate-in">
        <div class="flex items-center gap-3 mb-6">
            <a href="index.php" class="text-slate-400 hover:text-slate-700 transition-colors">
                <i class="fa-solid fa-arrow-left text-lg"></i>
            </a>
            <h2 class="text-2xl font-bold text-slate-800">Edit Tugas</h2>
        </div>
        
        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Tugas <span class="text-red-500">*</span></label>
                <input type="text" name="title" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" value="<?= htmlspecialchars($todo['title']) ?>" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none transition-all resize-none"><?= htmlspecialchars($todo['description']) ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                <div class="flex gap-3">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="status" value="pending" class="peer sr-only" <?= $todo['status'] === 'pending' ? 'checked' : '' ?>>
                        <div class="text-center px-3 py-2 md:py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 peer-checked:bg-amber-50 peer-checked:border-amber-400 peer-checked:text-amber-700 hover:bg-slate-50 transition-all text-sm font-medium shadow-sm">
                            <i class="fa-regular fa-clock mr-1"></i> Pending
                        </div>
                    </label>

                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="status" value="selesai" class="peer sr-only" <?= $todo['status'] === 'selesai' ? 'checked' : '' ?>>
                        <div class="text-center px-3 py-2 md:py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-400 peer-checked:text-emerald-700 hover:bg-slate-50 transition-all text-sm font-medium shadow-sm">
                            <i class="fa-solid fa-check mr-1"></i> Selesai
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium py-2.5 rounded-lg btn-animate ripple-btn">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</body>
</html>