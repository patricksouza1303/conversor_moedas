<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Euro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Conversor de Moedas v2.0</h1>
        <?php 
            date_default_timezone_set('America/Sao_Paulo');
            $inicio = date("m-d-Y", strtotime("-7 days"));
            $final = date("m-d-Y");
            $dateFormatBr = date("d/m/Y H:i");
            $urlEuro = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoMoedaPeriodo(moeda=@moeda,dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@moeda=\'EUR\'&@dataInicial=\''. $inicio .'\'&@dataFinalCotacao=\''. $final .'\'&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';
            $dadosEuro = json_decode(file_get_contents($urlEuro), true);
            $real = $_GET["din"] ?? 0;

            $cotacaoEuro = $dadosEuro["value"][0]["cotacaoCompra"];
            $euro = $real / $cotacaoEuro;

            $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);

            echo "<p>Seus " . numfmt_format_currency($padrao, $real, "BRL") . " valem <strong>" . numfmt_format_currency($padrao, $euro, "EUR") . "</strong>!</p>";
            
            echo "<p><strong>R$ 1,00 = ". numfmt_format_currency($padrao, $cotacaoEuro, "EUR") ."</strong></p>";
            echo "<p>**Cotação Oficial do Banco Central do Brasil.</p>";
        ?>
        <button onclick="javascript:history.go(-1)">Voltar</button>
    </main>
</body>
</html>