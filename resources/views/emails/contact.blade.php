<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de contact CAR PLAN</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 24px;">Demande de Contact CAR PLAN</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">Un client potentiel souhaite être contacté</p>
    </div>

    <div style="background: white; border: 1px solid #ddd; border-radius: 0 0 10px 10px; padding: 30px;">
        <p style="font-size: 16px; margin-bottom: 20px;">
            Bonjour,<br><br>
            Un visiteur du simulateur CAR PLAN souhaite être contacté concernant une simulation de financement automobile.
        </p>

        <!-- Informations de contact du client -->
        <div style="background: #e8f5e8; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #10b981;">
            <h3 style="color: #059669; margin-top: 0;">📧 Coordonnées du client</h3>
            <p style="margin: 10px 0; font-size: 16px; font-weight: bold; color: #059669;">
                Email : <a href="mailto:{{ $simulationData['userEmail'] }}" style="color: #059669; text-decoration: none;">{{ $simulationData['userEmail'] }}</a>
            </p>
            @if(isset($simulationData['userPhone']) && !empty($simulationData['userPhone']))
            <p style="margin: 10px 0; font-size: 16px; font-weight: bold; color: #059669;">
                📱 Téléphone : <a href="tel:{{ $simulationData['userPhone'] }}" style="color: #059669; text-decoration: none;">{{ $simulationData['userPhone'] }}</a>
            </p>
            @endif
            <div style="text-align: center; margin-top: 15px;">
                <a href="mailto:{{ $simulationData['userEmail'] }}?subject=Réponse à votre simulation CAR PLAN" style="background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                    Répondre au client
                </a>
            </div>
        </div>

        @if($simulationData)
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h3 style="color: #10b981; margin-top: 0;">Détails de la simulation :</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 8px;"><strong>Prix du véhicule :</strong> {{ number_format($simulationData['carPrice'] ?? 0, 0, ',', ' ') }} FCFA</li>
                <li style="margin-bottom: 8px;"><strong>Salaire mensuel :</strong> {{ number_format($simulationData['netSalary'] ?? 0, 0, ',', ' ') }} FCFA</li>
                <li style="margin-bottom: 8px;"><strong>Acompte :</strong> {{ $simulationData['depositPercent'] ?? 0 }}% ({{ number_format($simulationData['depositAmount'] ?? 0, 0, ',', ' ') }} FCFA)</li>
                <li style="margin-bottom: 8px;"><strong>Mensualité estimée :</strong> {{ number_format($simulationData['monthlyPayment'] ?? 0, 0, ',', ' ') }} FCFA</li>
                <li style="margin-bottom: 8px;"><strong>Durée :</strong> {{ $simulationData['loanDuration'] ?? 0 }} mois</li>
            </ul>
        </div>
        @endif

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/simulateur') }}" style="background: #10b981; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;">
                Voir la simulation complète
            </a>
        </div>

        <p style="font-size: 14px; color: #666; border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">
            Cet email a été envoyé automatiquement depuis le simulateur CAR PLAN.<br>
            Le client a fourni ses coordonnées (email et téléphone) et attend votre réponse.
        </p>
    </div>
</body>
</html>