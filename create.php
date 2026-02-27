<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO todos (title, description) VALUES (:title, :description)");
        $stmt->execute([':title' => $title, ':description' => $description]);
        header('Location: index.php');
        exit;
    } else {
        $error = "Judul tugas tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas - TaskFlow</title>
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
            <h2 class="text-2xl font-bold text-slate-800">Tugas Baru</h2>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-4 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="POST" class="space-y-5">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Tugas <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Apa yang ingin Anda kerjakan?" required autofocus>
            </div>
            
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all resize-none" placeholder="Tambahkan detail tugas di sini..."></textarea>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium py-2.5 rounded-lg btn-animate ripple-btn">
                    Simpan Tugas
                </button>
            </div>
        </form>
    </div>

</body>
</html>