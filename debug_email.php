<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "🔍 Test d'envoi d'email SendGrid...\n";
echo "📧 Destinataire : developrogram78@gmail.com\n";
echo "📨 Expéditeur : developrogram78@gmail.com\n\n";

try {
    Mail::raw('🧪 TEST TECHNIQUE - Simulateur CAR PLAN fonctionne parfaitement !', function($message) {
        $message->to('developrogram78@gmail.com')
                ->subject('🧪 Test Technique SendGrid - CAR PLAN');
    });

    echo "✅ SUCCÈS : Email envoyé via SendGrid !\n";
    echo "📬 Vérifiez votre boîte Gmail (y compris les spams)\n";
    echo "⏰ Délai : 10-30 secondes\n";
    echo "\n🔧 Si vous ne recevez rien :\n";
    echo "   1. Vérifiez les spams dans Gmail\n";
    echo "   2. Attendez 2-3 minutes\n";
    echo "   3. Vérifiez les logs SendGrid dans votre dashboard\n";

} catch (Exception $e) {
    echo "❌ ERREUR lors de l'envoi :\n";
    echo "   " . $e->getMessage() . "\n\n";

    echo "🔧 Solutions possibles :\n";
    echo "   1. Vérifiez votre API Key SendGrid\n";
    echo "   2. Vérifiez que l'adresse expéditeur est vérifiée\n";
    echo "   3. Vérifiez la configuration dans .env\n";
    echo "   4. Vérifiez les logs Laravel\n";
}