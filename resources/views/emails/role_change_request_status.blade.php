<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Status da solicitação</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; line-height: 1.6; color: #333;">

    <p>Olá, <strong>{{ $userName }}</strong>!</p>

    @if ($status === 'aprovada')
        <p>
            Sua solicitação para se tornar <strong>colaborador</strong> foi
            <strong style="color: #16a34a;">aprovada</strong>.
        </p>

        <p>
            A partir de agora, você já pode acessar o sistema com a mesma conta
            e <strong>contribuir com sugestões de preços de combustíveis</strong>,
            ajudando a manter as informações sempre atualizadas para todos os usuários.
        </p>

        <p>
            Agradecemos por fazer parte da nossa comunidade!
        </p>
    @else
        <p>
            Sua solicitação para se tornar colaborador foi
            <strong style="color: #dc2626;">rejeitada</strong> desta vez.
        </p>

        <p>
            Isso não significa que você não possa tentar novamente.
            Caso deseje, você poderá <strong>enviar outra solicitação</strong>
            para uma nova análise.
        </p>

        <p>
            Agradecemos o seu interesse em contribuir com a aplicação.
        </p>
    @endif
</body>
</html>