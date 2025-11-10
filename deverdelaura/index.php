<?php
$pais = isset($_GET['pais']) ? $_GET['pais'] : null;
$info = null;

if ($pais) {
    $url = "https://restcountries.com/v3.1/name/" . urlencode($pais);
    $response = @file_get_contents($url);

    if ($response) {
        $data = json_decode($response, true);
        $info = $data[0] ?? null;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Busca de Países</title>
<style>
    body {
        font-family: Arial, sans-serif;
        text-align: center;
        padding: 20px;
    }
    form input, form button {
        padding: 10px;
        font-size: 16px;
    }
    .card {
        margin-top: 30px;
        display: inline-block;
        text-align: left;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: #fafafa;
        width: 300px;
    }
    img {
        display: block;
        margin: 10px auto;
        border: 1px solid #ccc;
    }
</style>
</head>
<body>

<h1>Digite o nome do País pra ver as Informações</h1>

<form method="GET">
    <input type="text" name="pais" placeholder="Digite o país" required>
    <button type="submit">Buscar</button>
</form>

<?php if ($info): ?>
    <?php
        $nome = $info["name"]["common"] ?? "Não encontrado";
        $capital = $info["capital"][0] ?? "Não informado";
        $regiao = $info["region"] ?? "Não informado";
        $populacao = number_format($info["population"], 0, ',', '.');
        $bandeira = $info["flags"]["png"] ?? "";
    ?>

    <div class="card">
        <h2>Informações sobre: <?php echo $nome; ?></h2>
        <p><strong>Capital:</strong> <?php echo $capital; ?></p>
        <p><strong>Região:</strong> <?php echo $regiao; ?></p>
        <p><strong>População:</strong> <?php echo $populacao; ?> habitantes</p>
        <?php if ($bandeira): ?>
            <img src="<?php echo $bandeira; ?>" width="250">
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>
