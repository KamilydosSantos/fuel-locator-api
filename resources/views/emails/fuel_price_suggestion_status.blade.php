<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Olá, {{ $userName }}!</p>

    <p>
        Sua sugestão de preço para o combustível
        <strong>{{ $fuelName }}</strong>
        no posto <strong>{{ $stationName }}</strong>
        no valor <strong>R$ {{ number_format($suggestedPrice, 2, ',', '.') }}</strong>
        foi
        <strong>
            {{ $status === 'approved' ? 'aprovada' : ($status === 'rejected' ? 'rejeitada' : $status) }}
        </strong>.
    </p>

    <p>Obrigado por contribuir para manter nossos dados sempre atualizados!</p>
</body>
</html>
