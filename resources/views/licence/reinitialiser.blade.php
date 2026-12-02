<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser ma licence — GESTPHAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 to-green-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-6">
            <div class="text-5xl mb-3">🔄</div>
            <h1 class="text-2xl font-bold text-gray-900">Réinitialiser ma licence</h1>
            <p class="text-gray-600 text-sm mt-2">
                Vous avez changé d'ordinateur ou formaté votre PC ?<br>
                Réinitialisez votre licence pour l'activer sur une nouvelle machine.
            </p>
        </div>
        <div id="message" class="hidden mb-4 p-4 rounded-lg text-sm"></div>
        <form id="reset-form" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Code de licence</label>
                <input type="text" name="code" id="code" placeholder="GEST-XXXXXXXXXX"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-600 focus:outline-none font-mono text-center tracking-wider"
                    maxlength="15" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email utilisé lors de l'achat</label>
                <input type="email" name="email" id="email" placeholder="votre@email.com"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-600 focus:outline-none"
                    required>
            </div>
            <button type="submit" id="submit-btn"
                class="w-full py-3 bg-gradient-to-r from-green-700 to-green-600 hover:from-green-800 hover:to-green-700 text-white font-bold rounded-lg transition">
                🔄 Réinitialiser ma licence
            </button>
        </form>
        <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded text-sm text-blue-800">
            <strong>ℹ️ Informations :</strong><br>
            • Vous pouvez réinitialiser votre licence <strong>3 fois maximum</strong><br>
            • Un délai de <strong>24h</strong> est requis entre chaque réinitialisation
        </div>
        <p class="text-center text-xs text-gray-400 mt-6">
            © {{ date('Y') }} GESTPHAR — Kinshasa, RDC
        </p>
    </div>
    <script>
        const form = document.getElementById('reset-form');
        const messageEl = document.getElementById('message');
        const submitBtn = document.getElementById('submit-btn');
        document.getElementById('code').addEventListener('input', function(e) {
            let val = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (!val.startsWith('GEST')) val = 'GEST' + val;
            if (val.length > 4) {
                const prefix = val.substring(0, 4);
                const rest = val.substring(4).substring(0, 10);
                e.target.value = prefix + '-' + rest;
            } else {
                e.target.value = val;
            }
        });
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const code = document.getElementById('code').value.trim();
            const email = document.getElementById('email').value.trim();
            if (!code || code.length !== 15) {
                showMessage('Le code doit être au format GEST-XXXXXXXXXX (15 caractères).', 'error');
                return;
            }
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Réinitialisation...';
            messageEl.classList.add('hidden');
            try {
                const response = await fetch('/api/licence/reinitialiser', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ code, email }),
                });
                const data = await response.json();
                if (data.success) {
                    showMessage(`✅ ${data.message}<br><br>Réinitialisations restantes : <strong>${data.reinitialisations_restantes}</strong>`, 'success');
                } else {
                    showMessage(`❌ ${data.message}`, 'error');
                }
            } catch (err) {
                showMessage('❌ Erreur de connexion au serveur. Réessayez.', 'error');
            }
            submitBtn.disabled = false;
            submitBtn.textContent = '🔄 Réinitialiser ma licence';
        });
        function showMessage(html, type) {
            messageEl.innerHTML = html;
            messageEl.className = type === 'success'
                ? 'mb-4 p-4 rounded-lg text-sm bg-green-50 border-l-4 border-green-500 text-green-800'
                : 'mb-4 p-4 rounded-lg text-sm bg-red-50 border-l-4 border-red-500 text-red-800';
            messageEl.classList.remove('hidden');
        }
    </script>
</body>
</html>