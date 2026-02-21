<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime XML Exporter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="max-w-4xl mx-auto py-12 px-6">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-semibold tracking-tight">Exportador de Datos <span class="text-indigo-600">XML</span></h1>
            <p class="text-slate-500 mt-2">Práctica de Ingeniería en Informática - Desarrollo Web</p>
        </header>

        <main class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-xl font-medium">Reporte de Base de Datos</h2>
                    <p class="text-sm text-slate-400">Fuente: MariaDB (anime_db)</p>
                </div>
                <a href="export.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Descargar XML
                </a>
            </div>
<div class="overflow-hidden rounded-xl border border-slate-100 overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">ID</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Título</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Género</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Estudio</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-center">Puntuación</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-center">Año</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
            <?php
            require_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();

            // Seleccionamos todos los campos
            $query = "SELECT * FROM animes ORDER BY id ASC";
            $stmt = $db->prepare($query);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
            ?>
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3 text-slate-400 font-mono">
                    <?php echo str_pad($row['id'], 2, "0", STR_PAD_LEFT); ?>
                </td>
                <td class="px-4 py-3 font-medium text-slate-900">
                    <?php echo htmlspecialchars($row['titulo']); ?>
                </td>
                <td class="px-4 py-3 text-slate-600">
                    <?php echo htmlspecialchars($row['genero']); ?>
                </td>
                <td class="px-4 py-3 text-slate-600">
                    <?php echo htmlspecialchars($row['estudio']); ?>
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded-md text-xs font-bold">
                        <?php echo $row['puntuacion']; ?>
                    </span>
                </td>
                <td class="px-4 py-3 text-center text-slate-500">
                    <?php echo $row['estreno']; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
        </main>

        <footer class="mt-12 text-center text-xs text-slate-400">
            <p>Desplegado en Ubuntu Server 24.04 LTS (LEMP Stack)</p>
        </footer>
    </div>
</body>
</html>
