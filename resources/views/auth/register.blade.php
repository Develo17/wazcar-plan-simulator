<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CAR PLAN</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'car-primary': '#10b981',
                        'car-secondary': '#059669',
                        'car-background': '#f9fafb',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                    },
                }
            }
        }
    </script>
    
    <!-- Police Inter -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        /* Styles personnalisés */
        .step-circle {
            width: 40px;
            height: 40px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .step-circle.active {
            border-color: #10b981;
            background-color: #10b981;
            color: white;
        }
        
        .step-circle.completed {
            border-color: #10b981;
            background-color: #10b981;
            color: white;
        }
        
        .form-step {
            display: none;
            animation: slideUp 0.5s ease-out;
        }
        
        .form-step.active {
            display: block;
        }
        
        .input-error {
            border-color: #ef4444;
        }
        
        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .success-check {
            animation: bounce 0.5s;
        }
        
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
</head>
<body class="bg-car-background min-h-screen font-sans">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-car-primary rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">CAR PLAN</span>
                </div>
                <div class="text-sm text-gray-600">
                    <span class="hidden md:inline">Déjà client ?</span>
                    <a href="#" class="text-car-primary font-medium hover:text-car-secondary ml-2">Se connecter</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu Principal -->
    <div class="container mx-auto px-4 py-8 md:py-12">
        <div class="max-w-4xl mx-auto">
            
            <!-- En-tête -->
            <div class="text-center mb-10 animate-fade-in">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Créez votre compte <span class="text-car-primary">CAR PLAN</span>
                </h1>
                <p class="text-lg text-gray-600 mb-6">
                    Accédez à notre simulateur de financement automobile et bénéficiez d'un accompagnement personnalisé
                </p>
                
                <!-- Indicateur de progression -->
                <div class="flex justify-center mb-10">
                    <div class="flex items-center">
                        <!-- Étape 1 -->
                        <div class="flex items-center">
                            <div id="step1-circle" class="step-circle rounded-full flex items-center justify-center font-semibold">
                                1
                            </div>
                            <span id="step1-label" class="ml-2 text-sm font-medium text-gray-600">Identité</span>
                        </div>
                        
                        <!-- Ligne -->
                        <div class="w-16 h-0.5 bg-gray-300 mx-2"></div>
                        
                        <!-- Étape 2 -->
                        <div class="flex items-center">
                            <div id="step2-circle" class="step-circle rounded-full flex items-center justify-center font-semibold">
                                2
                            </div>
                            <span id="step2-label" class="ml-2 text-sm font-medium text-gray-600">Profession</span>
                        </div>
                        
                        <!-- Ligne -->
                        <div class="w-16 h-0.5 bg-gray-300 mx-2"></div>
                        
                        <!-- Étape 3 -->
                        <div class="flex items-center">
                            <div id="step3-circle" class="step-circle rounded-full flex items-center justify-center font-semibold">
                                3
                            </div>
                            <span id="step3-label" class="ml-2 text-sm font-medium text-gray-600">Projet</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-slide-up">
                <form id="inscription-form" class="p-6 md:p-8">
                    
                    <!-- Étape 1: Identité -->
                    <div id="step1" class="form-step active">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Votre identité</h2>
                            <p class="text-gray-600">Renseignez vos informations personnelles</p>
                        </div>
                        
                        <!-- Civilité -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">
                                Civilité <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-car-primary transition-colors">
                                    <input type="radio" name="civilite" value="M" class="mr-3" required>
                                    <div>
                                        <span class="font-medium">Monsieur</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-car-primary transition-colors">
                                    <input type="radio" name="civilite" value="Mme" class="mr-3">
                                    <div>
                                        <span class="font-medium">Madame</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Nom & Prénom -->
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="nom" class="block text-gray-700 font-medium mb-2">
                                    Nom de famille <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="nom" 
                                       name="nom" 
                                       required
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="nom-error" class="error-message hidden"></div>
                            </div>
                            
                            <div>
                                <label for="prenom" class="block text-gray-700 font-medium mb-2">
                                    Prénoms <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="prenom" 
                                       name="prenom" 
                                       required
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="prenom-error" class="error-message hidden"></div>
                            </div>
                        </div>
                        
                        <!-- Contact -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label for="email" class="block text-gray-700 font-medium mb-2">
                                    Adresse email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="email-error" class="error-message hidden"></div>
                            </div>
                            
                            <div>
                                <label for="telephone" class="block text-gray-700 font-medium mb-2">
                                    Téléphone mobile <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                                        +241
                                    </div>
                                    <input type="tel" 
                                           id="telephone" 
                                           name="telephone" 
                                           required
                                           pattern="[0-9]{8}"
                                           placeholder="062 XX XX XX"
                                           class="w-full p-4 pl-20 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                </div>
                                <div id="telephone-error" class="error-message hidden"></div>
                                <p class="text-sm text-gray-500 mt-2">Nous utiliserons WhatsApp pour vous contacter</p>
                            </div>

                            <div>
                                <label for="password" class="block text-gray-700 font-medium mb-2">
                                    Mot de passe <span class="text-red-500">*</span>
                                </label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required
                                       minlength="8"
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="password-error" class="error-message hidden"></div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-gray-700 font-medium mb-2">
                                    Confirmer le mot de passe <span class="text-red-500">*</span>
                                </label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="password_confirmation-error" class="error-message hidden"></div>
                            </div>
                        </div>
                        
                        <!-- Boutons étape 1 -->
                        <div class="flex justify-end">
                            <button type="button" 
                                    id="next-step1" 
                                    class="px-8 py-4 bg-car-primary text-white font-semibold rounded-xl hover:bg-car-secondary transition-colors duration-300 flex items-center">
                                Continuer
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Étape 2: Profession -->
                    <div id="step2" class="form-step">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Votre situation professionnelle</h2>
                            <p class="text-gray-600">Ces informations nous aident à évaluer votre profil d'emprunteur</p>
                        </div>
                        
                        <!-- Profession -->
                        <div class="mb-6">
                            <label for="profession" class="block text-gray-700 font-medium mb-2">
                                Statut professionnel <span class="text-red-500">*</span>
                            </label>
                            <select id="profession" 
                                    name="profession" 
                                    required
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez votre statut</option>
                                <option value="salarie_prive">Salarié du secteur privé</option>
                                <option value="fonctionnaire">Fonctionnaire</option>
                                <option value="commercant">Commerçant/Artisan</option>
                                <option value="chef_entreprise">Chef d'entreprise</option>
                                <option value="profession_liberale">Profession libérale</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        
                        <!-- Entreprise -->
                        <div class="mb-6">
                            <label for="entreprise" class="block text-gray-700 font-medium mb-2">
                                Nom de l'entreprise/organisation <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="entreprise" 
                                   name="entreprise" 
                                   required
                                   class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                            <div id="entreprise-error" class="error-message hidden"></div>
                        </div>
                        
                        <!-- Secteur d'activité -->
                        <div class="mb-6">
                            <label for="secteur" class="block text-gray-700 font-medium mb-2">
                                Secteur d'activité <span class="text-red-500">*</span>
                            </label>
                            <select id="secteur" 
                                    name="secteur" 
                                    required
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez un secteur</option>
                                <option value="agriculture">Agriculture</option>
                                <option value="banque_finance">Banque & Finance</option>
                                <option value="commerce">Commerce</option>
                                <option value="construction">Construction & BTP</option>
                                <option value="education">Éducation</option>
                                <option value="sante">Santé</option>
                                <option value="telecom">Télécom & IT</option>
                                <option value="transport">Transport & Logistique</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        
                        <!-- Poste & Ancienneté -->
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="poste" class="block text-gray-700 font-medium mb-2">
                                    Poste occupé <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="poste" 
                                       name="poste" 
                                       required
                                       placeholder="Ex: Directeur commercial"
                                       class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <div id="poste-error" class="error-message hidden"></div>
                            </div>
                            
                            <div>
                                <label for="anciennete" class="block text-gray-700 font-medium mb-2">
                                    Ancienneté <span class="text-red-500">*</span>
                                </label>
                                <select id="anciennete" 
                                        name="anciennete" 
                                        required
                                        class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                    <option value="">Sélectionnez</option>
                                    <option value="moins_1an">Moins d'1 an</option>
                                    <option value="1_3ans">1 à 3 ans</option>
                                    <option value="3_5ans">3 à 5 ans</option>
                                    <option value="5_10ans">5 à 10 ans</option>
                                    <option value="plus_10ans">Plus de 10 ans</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Revenu mensuel -->
                        <div class="mb-8">
                            <label for="revenu_mensuel" class="block text-gray-700 font-medium mb-2">
                                Revenu mensuel net (FCFA) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">
                                    FCFA
                                </div>
                                <input type="number" 
                                       id="revenu_mensuel" 
                                       name="revenu_mensuel" 
                                       required
                                       min="150000"
                                       step="50000"
                                       placeholder="500000"
                                       class="w-full p-4 pl-20 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                            </div>
                            <div id="revenu_mensuel-error" class="error-message hidden"></div>
                            <p class="text-sm text-gray-500 mt-2">Votre salaire après impôts et charges</p>
                        </div>
                        
                        <!-- Boutons étape 2 -->
                        <div class="flex justify-between">
                            <button type="button" 
                                    id="prev-step2" 
                                    class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-gray-400 transition-colors duration-300 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Retour
                            </button>
                            
                            <button type="button" 
                                    id="next-step2" 
                                    class="px-8 py-4 bg-car-primary text-white font-semibold rounded-xl hover:bg-car-secondary transition-colors duration-300 flex items-center">
                                Continuer
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Étape 3: Projet & Résidence -->
                    <div id="step3" class="form-step">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Votre projet automobile</h2>
                            <p class="text-gray-600">Décrivez-nous le véhicule que vous recherchez</p>
                        </div>
                        
                        <!-- Ville de résidence -->
                        <div class="mb-6">
                            <label for="ville" class="block text-gray-700 font-medium mb-2">
                                Ville de résidence <span class="text-red-500">*</span>
                            </label>
                            <select id="ville" 
                                    name="ville" 
                                    required
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez votre ville</option>
                                <option value="Akanda">Akanda</option>
                                <option value="Bitam">Bitam</option>
                                <option value="Booué">Booué</option>
                                <option value="Cocobeach">Cocobeach</option>
                                <option value="Fougamou">Fougamou</option>
                                <option value="Franceville">Franceville</option>
                                <option value="Gamba">Gamba</option>
                                <option value="Kango">Kango</option>
                                <option value="Koulamoutou">Koulamoutou</option>
                                <option value="Lambaréné">Lambaréné</option>
                                <option value="Lastourville">Lastourville</option>
                                <option value="Lékoni">Lékoni</option>
                                <option value="Libreville">Libreville</option>
                                <option value="Makokou">Makokou</option>
                                <option value="Mayumba">Mayumba</option>
                                <option value="Mbigou">Mbigou</option>
                                <option value="Medouneu">Medouneu</option>
                                <option value="Mékambo">Mékambo</option>
                                <option value="Mimongo">Mimongo</option>
                                <option value="Minvoul">Minvoul</option>
                                <option value="Mitzic">Mitzic</option>
                                <option value="Mouanda">Mouanda</option>
                                <option value="Mouila">Mouila</option>
                                <option value="Mounana">Mounana</option>
                                <option value="Ndjolé">Ndjolé</option>
                                <option value="Ndendé">Ndendé</option>
                                <option value="Nkan">Nkan</option>
                                <option value="Ntoum">Ntoum</option>
                                <option value="Okondja">Okondja</option>
                                <option value="Omboué">Omboué</option>
                                <option value="Owendo">Owendo</option>
                                <option value="Oyem">Oyem</option>
                                <option value="Port-Gentil">Port-Gentil</option>
                                <option value="Tchibanga">Tchibanga</option>
                                <option value="Tsogni">Tsogni</option>
                            </select>
                        </div>
                        
                        <!-- Quartier -->
                        <div class="mb-6">
                            <label for="quartier" class="block text-gray-700 font-medium mb-2">
                                Quartier/Commune
                            </label>
                            <select type="text" 
                                    id="quartier" 
                                    name="quartier"
                                    placeholder="Ex: Glass, Batterie IV, etc."
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez votre quartier</option>
                                <option value="Akebe">Akebe</option>
                                <option value="Toulon">Toulon</option>
                                <option value="Léna-kiri">Léna-kiri</option>
                                <option value="Iai">Iai</option>
                                <option value="Cité des ailes">Cité des ailes</option>
                                <option value="Okala">Okala</option>
                                <option value="Nzeng-Ayong">Nzeng-Ayong</option>
                                <option value="Tsogni">Angondje</option>
                            </select>       
                        </div>
                        
                        <!-- Type de logement -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">
                                Vous êtes <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-3 gap-4">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-car-primary transition-colors">
                                    <input type="radio" name="logement" value="proprietaire" class="mr-3" required>
                                    <div>
                                        <span class="font-medium">Propriétaire</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-car-primary transition-colors">
                                    <input type="radio" name="logement" value="locataire" class="mr-3">
                                    <div>
                                        <span class="font-medium">Locataire</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-car-primary transition-colors">
                                    <input type="radio" name="logement" value="chez_parents" class="mr-3">
                                    <div>
                                        <span class="font-medium">Chez parents</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Type de véhicule -->
                        <div class="mb-6">
                            <label for="type_vehicule" class="block text-gray-700 font-medium mb-2">
                                Type de véhicule recherché <span class="text-red-500">*</span>
                            </label>
                            <select id="type_vehicule" 
                                    name="type_vehicule" 
                                    required
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez un type</option>
                                <option value="berline">Berline</option>
                                <option value="suv">SUV / 4x4</option>
                                <option value="break">Break</option>
                                <option value="monospace">Monospace</option>
                                <option value="pickup">Pick-up</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        
                        <!-- Budget estimé -->
                        <div class="mb-6">
                            <label for="budget" class="block text-gray-700 font-medium mb-2">
                                Budget estimé (FCFA) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">
                                    FCFA
                                </div>
                                <input type="number" 
                                       id="budget" 
                                       name="budget" 
                                       required
                                       min="3000000"
                                       step="1000000"
                                       placeholder="15000000"
                                       class="w-full p-4 pl-20 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                            </div>
                            <div id="budget-error" class="error-message hidden"></div>
                        </div>
                        
                        <!-- Délai d'achat -->
                        <div class="mb-8">
                            <label for="delai" class="block text-gray-700 font-medium mb-2">
                                Délai d'achat prévu <span class="text-red-500">*</span>
                            </label>
                            <select id="delai" 
                                    name="delai_achat" 
                                    required
                                    class="w-full p-4 border-2 border-gray-200 rounded-xl focus:border-car-primary focus:ring-2 focus:ring-car-primary/20 outline-none transition-all duration-300">
                                <option value="">Sélectionnez un délai</option>
                                <option value="immediat">Immédiat (dans 1 mois)</option>
                                <option value="3_mois">Dans 3 mois</option>
                                <option value="6_mois">Dans 6 mois</option>
                                <option value="1_an">Dans 1 an</option>
                                <option value="plus_1an">Plus d'1 an</option>
                            </select>
                        </div>
                        
                        <!-- Consentements -->
                        <div class="mb-8 p-5 bg-gray-50 rounded-xl">
                            <h3 class="font-bold text-gray-800 mb-4">Vos préférences de contact</h3>
                            
                            <div class="space-y-3">
                                <label class="flex items-start">
                                    <input type="checkbox" 
                                           id="conditions" 
                                           name="conditions" 
                                           required
                                           class="mt-1 mr-3">
                                    <span class="text-gray-700">
                                        J'accepte les <a href="#" class="text-car-primary hover:text-car-secondary font-medium">conditions générales d'utilisation</a> et la <a href="#" class="text-car-primary hover:text-car-secondary font-medium">politique de confidentialité</a> <span class="text-red-500">*</span>
                                    </span>
                                </label>
                                
                                <label class="flex items-start">
                                    <input type="checkbox" 
                                           id="contact_telephone" 
                                           name="contact_telephone" 
                                           class="mt-1 mr-3"
                                           checked>
                                    <span class="text-gray-700">
                                        J'autorise CAR PLAN à me contacter par téléphone pour mon accompagnement personnalisé
                                    </span>
                                </label>
                                
                                <label class="flex items-start">
                                    <input type="checkbox" 
                                           id="newsletter" 
                                           name="newsletter" 
                                           class="mt-1 mr-3"
                                           checked>
                                    <span class="text-gray-700">
                                        Je souhaite recevoir les offres exclusives et conseils de CAR PLAN par email
                                    </span>
                                </label>
                                
                                <label class="flex items-start">
                                    <input type="checkbox" 
                                           id="whatsapp" 
                                           name="whatsapp" 
                                           class="mt-1 mr-3"
                                           checked>
                                    <span class="text-gray-700">
                                        Je souhaite recevoir des notifications sur WhatsApp
                                    </span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Boutons étape 3 -->
                        <div class="flex justify-between">
                            <button type="button" 
                                    id="prev-step3" 
                                    class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-gray-400 transition-colors duration-300 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Retour
                            </button>
                            
                            <button type="submit" 
                                    id="submit-form" 
                                    class="px-8 py-4 bg-gradient-to-r from-car-primary to-car-secondary text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-300 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Créer mon compte
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Avantages -->
            <div class="mt-10 grid md:grid-cols-3 gap-6 animate-fade-in">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Simulation instantanée</h4>
                    <p class="text-gray-600 text-sm">Obtenez vos résultats de financement en quelques secondes</p>
                </div>
                
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Conseiller dédié</h4>
                    <p class="text-gray-600 text-sm">Un expert vous accompagne tout au long de votre projet</p>
                </div>
                
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Données sécurisées</h4>
                    <p class="text-gray-600 text-sm">Vos informations sont protégées et confidentielles</p>
                </div>
            </div>
            
            <!-- Déjà inscrit -->
            <div class="mt-10 text-center">
                <p class="text-gray-600">
                    Déjà inscrit ? 
                    <a href="#" class="text-car-primary hover:text-car-secondary font-medium">Connectez-vous à votre espace</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <div class="flex items-center space-x-2 mb-3">
                        <div class="w-8 h-8 bg-car-primary rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold">CAR PLAN</span>
                    </div>
                    <p class="text-gray-400 text-sm">Votre partenaire de financement automobile</p>
                </div>
                
                <div class="text-center md:text-right">
                    <p class="text-gray-400 mb-2">contact@carplan.ci • +241 XX XX XX XX</p>
                    <p class="text-gray-400 text-sm"> 2024 CAR PLAN. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modale de succès -->
    <div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all duration-500 scale-95 opacity-0">
            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 success-check">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Félicitations !</h3>
                <p class="text-gray-600 mb-6">
                    Votre compte CAR PLAN a été créé avec succès. 
                    <span id="user-firstname" class="font-semibold text-car-primary"></span>, vous pouvez maintenant accéder à notre simulateur.
                </p>
                
                <div class="space-y-3">
                    <a href="index.html" 
                       class="block w-full py-4 bg-gradient-to-r from-car-primary to-car-secondary text-white font-semibold rounded-xl hover:opacity-90 transition-opacity">
                        Accéder au simulateur
                    </a>
                    
                    <button id="close-modal" 
                            class="block w-full py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-gray-400 transition-colors">
                        Compléter plus tard
                    </button>
                </div>
                
                <p class="text-sm text-gray-500 mt-6">
                    Un email de confirmation vous a été envoyé. 
                    Votre conseiller vous contactera dans les 24h.
                </p>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Variables globales
        let currentStep = 1;
        const totalSteps = 3;
        let formData = {};

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            initializeForm();
            setupEventListeners();
            updateProgress();
        });

        // Initialiser le formulaire
        function initializeForm() {
            // Afficher seulement la première étape
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });
            document.getElementById('step1').classList.add('active');
        }

        // Configurer les écouteurs d'événements
        function setupEventListeners() {
            // Navigation des étapes
            document.getElementById('next-step1').addEventListener('click', () => validateStep1());
            document.getElementById('next-step2').addEventListener('click', () => validateStep2());
            document.getElementById('prev-step2').addEventListener('click', () => goToStep(1));
            document.getElementById('prev-step3').addEventListener('click', () => goToStep(2));
            
            // Soumission du formulaire
            document.getElementById('inscription-form').addEventListener('submit', handleSubmit);
            
            // Fermer la modale
            document.getElementById('close-modal').addEventListener('click', closeSuccessModal);
            
            // Validation en temps réel
            setupRealTimeValidation();
        }

        // Validation en temps réel
        function setupRealTimeValidation() {
            const inputs = document.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    clearError(this);
                });
            });
        }

        // Valider un champ individuel
        function validateField(field) {
            if (!field) return false;
            
            if (!field.value.trim()) {
                showError(field, 'Ce champ est obligatoire');
                return false;
            }
            
            // Validations spécifiques
            switch(field.id) {
                case 'email':
                    if (!isValidEmail(field.value)) {
                        showError(field, 'Veuillez entrer un email valide');
                        return false;
                    }
                    break;
                    
                case 'telephone':
                    if (!isValidPhone(field.value)) {
                        showError(field, 'Veuillez entrer un numéro valide (8 chiffres)');
                        return false;
                    }
                    break;
                    
                case 'revenu_mensuel':
                    if (parseInt(field.value) < 150000) {
                        showError(field, 'Le revenu minimum est de 150.000 FCFA');
                        return false;
                    }
                    break;
                    
                case 'budget':
                    if (parseInt(field.value) < 3000000) {
                        showError(field, 'Le budget minimum est de 3.000.000 FCFA');
                        return false;
                    }
                    break;
            }
            
            clearError(field);
            return true;
        }

        // Valider étape 1
        function validateStep1() {
            console.log('Validation étape 1...');
            
            let isValid = true;
            
            // 1. Valider la civilité
            const civilite = document.querySelector('input[name="civilite"]:checked');
            if (!civilite) {
                showCustomError('Veuillez sélectionner une civilité');
                isValid = false;
            } else {
                formData.civilite = civilite.value;
                console.log('Civilité:', civilite.value);
            }
            
            // 2. Valider les champs textuels
            const textFields = ['nom', 'prenom', 'email', 'telephone', 'password', 'password_confirmation'];
            
            textFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field) {
                    console.error('Champ non trouvé:', fieldId);
                    return;
                }
                
                console.log('Validation champ', fieldId, ':', field.value);
                
                if (!field.value.trim()) {
                    showFieldError(field, 'Ce champ est obligatoire');
                    isValid = false;
                } else {
                    clearFieldError(field);
                    
                    // Validation spécifique
                    if (fieldId === 'email' && !isValidEmail(field.value)) {
                        showFieldError(field, 'Veuillez entrer un email valide');
                        isValid = false;
                    }
                    
                    if (fieldId === 'telephone' && !isValidPhone(field.value)) {
                        showFieldError(field, 'Veuillez entrer un numéro valide (8 chiffres)');
                        isValid = false;
                    }

                    if (fieldId === 'password' && field.value.length < 8) {
                        showFieldError(field, 'Le mot de passe doit contenir au moins 8 caractères');
                        isValid = false;
                    }

                    if (fieldId === 'password_confirmation') {
                        const password = document.getElementById('password').value;
                        if (field.value !== password) {
                            showFieldError(field, 'Les mots de passe ne correspondent pas');
                            isValid = false;
                        }
                    }
                    
                    // Sauvegarder la valeur si valide
                    if (isValid) {
                        formData[fieldId] = field.value;
                    }
                }
            });
            
            console.log('Validation étape 1 résultat:', isValid ? 'SUCCÈS' : 'ÉCHEC');
            
            if (isValid) {
                saveStepData(1);
                goToStep(2);
            }
        }

        // Fonctions utilitaires à ajouter
        function showFieldError(field, message) {
            field.classList.add('input-error');
            const errorId = `${field.id}-error`;
            let errorElement = document.getElementById(errorId);
            
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.id = errorId;
                errorElement.className = 'error-message';
                field.parentNode.appendChild(errorElement);
            }
            
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }

        function clearFieldError(field) {
            field.classList.remove('input-error');
            const errorElement = document.getElementById(`${field.id}-error`);
            if (errorElement) {
                errorElement.classList.add('hidden');
            }
        }

        // Valider étape 2
        function validateStep2() {
            console.log('Validation étape 2...');
            
            let isValid = true;
            
            // Champs à valider
            const fields = [
                { id: 'profession', name: 'Profession' },
                { id: 'entreprise', name: 'Entreprise' },
                { id: 'secteur', name: 'Secteur d\'activité' },
                { id: 'poste', name: 'Poste occupé' },
                { id: 'anciennete', name: 'Ancienneté' },
                { id: 'revenu_mensuel', name: 'Revenu mensuel' }
            ];
            
            fields.forEach(field => {
                const element = document.getElementById(field.id);
                if (!element) {
                    console.error('Champ non trouvé:', field.id);
                    return;
                }
                
                console.log('Validation champ', field.id, ':', element.value);
                
                if (!element.value.trim()) {
                    showFieldError(element, `${field.name} est obligatoire`);
                    isValid = false;
                } else {
                    clearFieldError(element);
                    
                    // Validation spécifique pour le revenu
                    if (field.id === 'revenu_mensuel') {
                        const revenuNum = parseInt(element.value);
                        if (isNaN(revenuNum) || revenuNum < 150000) {
                            showFieldError(element, 'Le revenu minimum est de 150.000 FCFA');
                            isValid = false;
                        } else {
                            formData[field.id] = revenuNum;
                        }
                    } else {
                        formData[field.id] = element.value;
                    }
                }
            });
            
            console.log('Validation étape 2 résultat:', isValid ? 'SUCCÈS' : 'ÉCHEC');
            
            if (isValid) {
                saveStepData(2);
                goToStep(3);
            }
            
            return isValid;
        }

        // Sauvegarder les données d'une étape
        function saveStepData(step) {
            // Sauvegarde dans localStorage
            localStorage.setItem(`carplan_step${step}`, JSON.stringify(formData));
        }

        // Aller à une étape spécifique
        function goToStep(step) {
            // Masquer toutes les étapes
            document.querySelectorAll('.form-step').forEach(s => {
                s.classList.remove('active');
            });
            
            // Afficher l'étape cible
            document.getElementById(`step${step}`).classList.add('active');
            
            // Mettre à jour la progression
            currentStep = step;
            updateProgress();
            
            // Animer l'entrée
            document.getElementById(`step${step}`).style.animation = 'slideUp 0.5s ease-out';
        }

        // Mettre à jour l'indicateur de progression
        function updateProgress() {
            // Mettre à jour les cercles
            for (let i = 1; i <= totalSteps; i++) {
                const circle = document.getElementById(`step${i}-circle`);
                const label = document.getElementById(`step${i}-label`);
                
                circle.classList.remove('active', 'completed');
                label.classList.remove('font-bold', 'text-car-primary');
                
                if (i < currentStep) {
                    circle.classList.add('completed');
                    circle.innerHTML = '✓';
                    label.classList.add('font-bold', 'text-car-primary');
                } else if (i === currentStep) {
                    circle.classList.add('active');
                    circle.innerHTML = i;
                    label.classList.add('font-bold', 'text-car-primary');
                }
            }
        }

        // Gérer la soumission du formulaire
        function handleSubmit(event) {
            event.preventDefault();
            
            console.log('Début de la soumission du formulaire');
            
            // Récupérer les données sauvegardées des étapes précédentes
            const step1Data = JSON.parse(localStorage.getItem('carplan_step1') || '{}');
            const step2Data = JSON.parse(localStorage.getItem('carplan_step2') || '{}');
            
            // Récupérer les données de l'étape 3
            const ville = document.getElementById('ville').value;
            const quartier = document.getElementById('quartier').value;
            const logement = document.querySelector('input[name="logement"]:checked')?.value;
            const type_vehicule = document.getElementById('type_vehicule').value;
            const budget = document.getElementById('budget').value;
            const delai = document.getElementById('delai').value;
            const conditions = document.getElementById('conditions').checked;
            
            console.log('Données étape 3:', { ville, quartier, logement, type_vehicule, budget, delai, conditions });
            
            // Combiner toutes les données
            const formDataToSend = {
                ...step1Data,
                ...step2Data,
                ville,
                quartier,
                logement,
                type_vehicule,
                budget,
                delai,
                conditions,
                contact_telephone: document.getElementById('contact_telephone').checked,
                newsletter: document.getElementById('newsletter').checked,
                whatsapp: document.getElementById('whatsapp').checked
            };

            // Envoyer au serveur
            simulateServerSubmission(formDataToSend);
        }

        // Fonction d'envoi au serveur
        function simulateServerSubmission(formDataToSend) {
            console.log('=== DÉBUT SIMULATE SERVER SUBMISSION ===');
            console.log('FormDataToSend reçu:', formDataToSend);

            // Afficher l'animation de chargement
            const submitBtn = document.getElementById('submit-form');
            console.log('Bouton submit trouvé:', submitBtn ? 'OUI' : 'NON');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin w-5 h-5 mr-2 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Envoi en cours...
            `;
            submitBtn.disabled = true;
            
            // 1. Préparer les données pour Laravel
            const dataToSend = {
                // Champs principaux pour Laravel
                name: `${formDataToSend.prenom || ''} ${formDataToSend.nom || ''}`,
                email: formDataToSend.email,
                password: formDataToSend.password,
                password_confirmation: formDataToSend.password_confirmation,
                
                // Champs supplémentaires
                civilite: formDataToSend.civilite,
                nom: formDataToSend.nom,
                prenom: formDataToSend.prenom,
                telephone: formDataToSend.telephone,
                profession: formDataToSend.profession,
                entreprise: formDataToSend.entreprise,
                secteur: formDataToSend.secteur,
                poste: formDataToSend.poste,
                anciennete: formDataToSend.anciennete,
                revenu_mensuel: formDataToSend.revenu_mensuel,
                ville: formDataToSend.ville,
                quartier: formDataToSend.quartier,
                logement: formDataToSend.logement,
                type_vehicule: formDataToSend.type_vehicule,
                budget: formDataToSend.budget,
                delai: formDataToSend.delai,
                conditions: formDataToSend.conditions,
                contact_telephone: formDataToSend.contact_telephone,
                newsletter: formDataToSend.newsletter,
                whatsapp: formDataToSend.whatsapp
            };
            
            console.log('Données à envoyer:', dataToSend);
            
            // Récupérer le CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            console.log('CSRF Token trouvé:', csrfToken ? 'OUI' : 'NON');
            
            // 2. ENVOI VERS LARAVEL
            console.log('Tentative d\'envoi fetch vers /register...');
            
            fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(dataToSend)
            })
            .then(response => {
                console.log('=== RÉPONSE REÇUE ===');
                console.log('Status:', response.status);
                console.log('StatusText:', response.statusText);
                console.log('Headers:', Object.fromEntries(response.headers.entries()));
                
                // Laravel peut retourner du HTML en cas d'erreur de validation
                if (response.headers.get('content-type')?.includes('text/html')) {
                    console.log('Réponse HTML détectée - probablement une erreur Laravel');
                    throw new Error('Erreur de validation Laravel');
                }
                
                return response.json();
            })
            .then(data => {
                console.log('=== DONNÉES JSON REÇUES ===');
                console.log('Data:', data);
                
                if (data.success || response.status === 200) {
                    console.log('SUCCÈS détecté, affichage de la modale');
                    // SUCCÈS - Afficher la modale
                    document.getElementById('user-firstname').textContent = dataToSend.prenom || 'Cher client';
                    
                    const modal = document.getElementById('success-modal');
                    modal.classList.remove('hidden');
                    
                    // Animation d'entrée
                    setTimeout(() => {
                        const modalContent = modal.querySelector('.bg-white');
                        modalContent.classList.remove('scale-95', 'opacity-0');
                        modalContent.classList.add('scale-100', 'opacity-100');
                    }, 10);
                    
                    // Sauvegarder les données utilisateur
                    localStorage.setItem('carplan_user_data', JSON.stringify(dataToSend));
                    localStorage.setItem('carplan_user_prenom', dataToSend.prenom);
                    localStorage.setItem('carplan_user_email', dataToSend.email);
                    
                } else {
                    console.log('ÉCHEC détecté, affichage de l\'erreur');
                    // ÉCHEC - Afficher l'erreur
                    console.error('Erreur serveur:', data);
                    
                    let errorMessage = 'Erreur lors de l\'inscription';
                    
                    // Gérer les erreurs Laravel
                    if (data.errors) {
                        console.log('Erreurs de validation:', data.errors);
                        const firstError = Object.values(data.errors)[0];
                        errorMessage = Array.isArray(firstError) ? firstError[0] : firstError;
                        console.log('Message d\'erreur affiché:', errorMessage);
                    } else if (data.message) {
                        errorMessage = data.message;
                    }
                    
                    showCustomError(errorMessage);
                    
                    // Réinitialiser le bouton
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch((error, response) => {
                console.error('=== ERREUR CATCH ===');
                console.error('Erreur fetch:', error);
                console.error('Response status:', response ? response.status : 'N/A');
                
                // En cas d'erreur réseau ou de validation Laravel
                let errorMessage = 'Erreur de connexion au serveur. Veuillez réessayer.';
                
                if (error.message === 'Erreur de validation Laravel') {
                    errorMessage = 'Veuillez vérifier vos informations et réessayer.';
                }
                
                // Si c'est une erreur 422 (validation), essayer de lire les erreurs
                if (response && response.status === 422) {
                    errorMessage = 'Erreurs de validation détectées. Vérifiez vos informations.';
                }
                
                showCustomError(errorMessage);
                
                // Réinitialiser le bouton
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }

        // Fonction pour afficher les erreurs
        function showCustomError(message) {
            // Créer une notification temporaire
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            notification.textContent = message;
            notification.id = 'error-notification';
            
            document.body.appendChild(notification);
            
            // Animation d'entrée
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Animation de sortie après 5 secondes
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 5000);
        }

        // Fermer la modale de succès
        function closeSuccessModal() {
            const modal = document.getElementById('success-modal');
            const modalContent = modal.querySelector('.bg-white');
            
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Validation complète des données
        function validateAllData(data) {
            const errors = [];
            
            // Validation email
            if (!data.email || !isValidEmail(data.email)) {
                errors.push('Email invalide');
            }
            
            // Validation téléphone
            if (!data.telephone || !/^[0-9]{8}$/.test(data.telephone)) {
                errors.push('Téléphone doit contenir exactement 8 chiffres');
            }

            // Validation mot de passe
            if (!data.password || data.password.length < 8) {
                errors.push('Mot de passe doit contenir au moins 8 caractères');
            }

            if (data.password !== data.password_confirmation) {
                errors.push('Les mots de passe ne correspondent pas');
            }

            // Validation revenu
            const revenu = parseInt(data.revenu_mensuel);
            if (isNaN(revenu) || revenu < 150000) {
                errors.push('Revenu doit être d\'au moins 150.000 FCFA');
            }
            
            // Validation budget
            const budget = parseInt(data.budget);
            if (isNaN(budget) || budget < 3000000) {
                errors.push('Budget doit être d\'au moins 3.000.000 FCFA');
            }
            
            // Validation logement
            if (!data.logement || !['proprietaire', 'locataire', 'chez_parents'].includes(data.logement)) {
                errors.push('Type de logement invalide');
            }
            
            // Validation conditions
            if (!data.conditions) {
                errors.push('Vous devez accepter les conditions générales');
            }
            
            return errors;
        }

        // Utilitaires de validation
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function isValidPhone(phone) {
            const re = /^[0-9]{8}$/;
            return re.test(phone);
        }

        function showError(field, message) {
            field.classList.add('input-error');
            const errorElement = document.getElementById(`${field.id}-error`);
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
        }

        function clearError(field) {
            field.classList.remove('input-error');
            const errorElement = document.getElementById(`${field.id}-error`);
            if (errorElement) {
                errorElement.classList.add('hidden');
            }
        }

        function showCustomError(message) {
            // Créer une notification temporaire
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            notification.textContent = message;
            notification.id = 'error-notification';
            
            document.body.appendChild(notification);
            
            // Animation d'entrée
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Animation de sortie après 5 secondes
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 5000);
        }

        // Charger les données sauvegardées (si retour en arrière)
        function loadSavedData() {
            for (let i = 1; i <= 3; i++) {
                const saved = localStorage.getItem(`carplan_step${i}`);
                if (saved) {
                    const data = JSON.parse(saved);
                    Object.assign(formData, data);
                }
            }
            
            // Pré-remplir les champs
            Object.keys(formData).forEach(key => {
                const element = document.getElementById(key);
                if (element) {
                    element.value = formData[key];
                }
            });
        }

        // Charger les données au démarrage
        loadSavedData();
    </script>
</body>
</html>