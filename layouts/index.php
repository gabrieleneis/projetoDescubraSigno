<?php include 'header.php'; ?>
<body>
    <div class="app-shell">
        <div class="page-panel">
            <h1 class="page-title">Descubra seu signo:</h1>
            <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="form-panel">
                <div class="mb-3">
                    <label for="data_nascimento" class="form-label">Data de nascimento</label>
                    <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" placeholder="Selecione ou digite DD/MM/YYYY" required>
                </div>
                <button type="submit" class="btn btn-primary btn-submit">Descobrir</button>
            </form>
        </div>
    </div>
</body>
</html>