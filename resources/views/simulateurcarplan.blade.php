<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Simulateur WAZ'CAR PLAN</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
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
                }
            }
        }
    </script>
    
    <!-- Police Inter -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        
        .shadow-car {
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.1), 0 4px 6px -2px rgba(16, 185, 129, 0.05);
        }
        
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            background: #10b981;
            cursor: pointer;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        input[type="range"]::-moz-range-thumb {
            width: 20px;
            height: 20px;
            background: #10b981;
            cursor: pointer;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        /* Animation pour les résultats */
        .animate-result {
            transition: all 0.3s ease;
        }
        
        /* Style pour le focus */
        .input-focus:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            outline: none;
        }
    </style>
</head>
<body class="bg-car-background min-h-screen p-4 sm:p-8 font-sans">

    <div class="container mx-auto max-w-6xl">
        <!-- Header -->
        <div class="text-center mb-10 pt-6">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">
                <span class="text-car-primary">Simulateur</span> de Coûts Waz'CAR PLAN
            </h1>
            <p class="text-lg text-gray-600 mb-6">Votre accès simple à la propriété automobile en FCFA</p>
            
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-green-100 text-green-800 text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Calcul en temps réel
                </span>
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-800 text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Résultats instantanés
                </span>
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-purple-100 text-purple-800 text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Données sécurisées
                </span>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid lg:grid-cols-2 gap-8">
            
            <!-- LEFT COLUMN: Paramètres -->
            <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8">
                <div class="flex items-center mb-8">
                    <div class="bg-car-primary/10 p-3 rounded-xl mr-4">
                        <svg class="w-8 h-8 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.942 3.333.837 2.305 2.305a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.942 1.543-.837 3.333-2.305 2.305a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.942-3.333-.837-2.305-2.305a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.942-1.543.837-3.333 2.305-2.305a1.724 1.724 0 002.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Paramètres de Simulation</h2>
                        <p class="text-gray-500">Ajustez les valeurs selon votre situation</p>
                    </div>
                </div>

                <!-- Prix du Véhicule -->
                <div class="mb-8">
                    <label for="carPrice" class="block text-lg font-semibold text-gray-700 mb-3">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Prix TTC du Véhicule (FCFA)
                        </span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               id="carPrice" 
                               value="15000000" 
                               min="4500000" 
                               max="35000000"
                               step="100000"
                               class="w-full p-4 pl-12 text-lg border-2 border-gray-200 rounded-xl input-focus transition-all duration-300"
                               placeholder="Ex: 15 000 000">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Plage autorisée : 7.000.000 FCFA à 35.000.000 FCFA
                    </p>
                </div>

                <!-- Salaire Net -->
                <div class="mb-8">
                    <label for="netSalary" class="block text-lg font-semibold text-gray-700 mb-3">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Votre Salaire Mensuel Net (FCFA)
                        </span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               id="netSalary" 
                               value="500000" 
                               min="250000"
                               step="50000"
                               class="w-full p-4 pl-12 text-lg border-2 border-gray-200 rounded-xl input-focus transition-all duration-300"
                               placeholder="Ex: 500 000">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Plage typique : 250.000 FCFA et plus
                    </p>
                </div>

                <!-- Adresse Email -->
                <div class="mb-8">
                    <label for="userEmail" class="block text-lg font-semibold text-gray-700 mb-3">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Votre Adresse Email
                        </span>
                    </label>
                    <div class="relative">
                        <input type="email" 
                               id="userEmail" 
                               class="w-full p-4 pl-12 text-lg border-2 border-gray-200 rounded-xl input-focus transition-all duration-300"
                               placeholder="Ex: votre.email@example.com">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Requis pour que le conseiller puisse vous contacter
                    </p>
                </div>

                <!-- Numéro de Téléphone -->
                <div class="mb-8">
                    <label for="userPhone" class="block text-lg font-semibold text-gray-700 mb-3">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            Votre Numéro de Téléphone
                        </span>
                    </label>
                    <div class="relative">
                        <input type="tel" 
                               id="userPhone" 
                               class="w-full p-4 pl-12 text-lg border-2 border-gray-200 rounded-xl input-focus transition-all duration-300"
                               placeholder="Ex: 06 12 34 56 78 ou +33 6 12 34 56 78">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Format français ou international (ex: 06 12 34 56 78, +33 6 12 34 56 78)
                    </p>
                </div>

                <!-- Coûts Obligatoires (Assurance + GPS) -->
                <div class="mb-8">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                        <h3 class="text-lg font-bold text-blue-800 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Options Obligatoires Incluses
                        </h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center justify-between bg-white p-3 rounded-lg">
                                <div class="flex items-center">
                                    <input type="checkbox" id="insuranceOption" checked disabled
                                           class="w-5 h-5 text-blue-600 rounded border-gray-300">
                                    <label for="insuranceOption" class="ml-3 font-medium text-gray-700">
                                        🛡️ Assurance tous risques
                                    </label>
                                </div>
                                <span class="font-bold text-blue-600">85.000 FCFA/mois</span>
                            </div>
                            
                            <div class="flex items-center justify-between bg-white p-3 rounded-lg">
                                <div class="flex items-center">
                                    <input type="checkbox" id="gpsOption" checked disabled
                                           class="w-5 h-5 text-blue-600 rounded border-gray-300">
                                    <label for="gpsOption" class="ml-3 font-medium text-gray-700">
                                        📍 Traceur GPS
                                    </label>
                                </div>
                                <span class="font-bold text-blue-600">20.000 FCFA/mois</span>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-blue-200">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-blue-800 text-lg">Total mensuel obligatoire :</span>
                                    <span class="font-bold text-blue-800 text-xl">105.000 FCFA</span>
                                </div>
                                <p class="text-sm text-blue-600 mt-2">
                                    Ces coûts sont inclus automatiquement dans votre mensualité totale
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acompte Pourcentage -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <label class="text-lg font-semibold text-gray-700">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Pourcentage d'Acompte Initial en %
                            </span>
                        </label>
                        <span id="depositValue" class="text-2xl font-bold text-car-primary bg-car-primary/10 px-4 py-1 rounded-lg">20%</span>
                    </div>
                    
                    <input type="range" 
                           id="depositPercentage" 
                           min="0" 
                           max="50" 
                           value="20" 
                           step="5"
                           class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer range-lg">
                    
                    <div class="flex justify-between mt-3 text-sm text-gray-500">
                        <span class="font-medium">0 (Min)</span>
                        <span class="font-medium">5</span>
                        <span class="font-medium">10</span>
                        <span class="font-medium">15</span>
                        <span class="font-medium">20</span>
                        <span class="font-medium">25</span>
                        <span class="font-medium">30</span>
                        <span class="font-medium">35</span>
                        <span class="font-medium">40</span>
                        <span class="font-medium">45</span>
                        <span class="font-medium">50 (Max)</span>
                    </div>
                    
                    <div id="depositMinRule" class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hidden">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <p class="text-yellow-700 text-sm">
                                <span class="font-semibold">Règle importante :</span> Pour un salaire inférieur à 500.000 FCFA, l'acompte minimum requis est de 35%.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Durée du Prêt -->
                <div class="mb-10">
                    <div class="flex justify-between items-center mb-4">
                        <label class="text-lg font-semibold text-gray-700">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Durée du Prêt (en mois)
                            </span>
                        </label>
                        <span id="durationValue" class="text-2xl font-bold text-car-primary bg-car-primary/10 px-4 py-1 rounded-lg">36 mois</span>
                    </div>
                    
                    <input type="range" 
                           id="loanDuration" 
                           min="6" 
                           max="48" 
                           value="48" 
                           step="6"
                           class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer range-lg">
                    
                    <div class="flex justify-between mt-3 text-sm text-gray-500">
                        <span class="font-medium">6</span>
                        <span class="font-medium">12</span>
                        <span class="font-medium">18</span>
                        <span class="font-medium">24</span>
                        <span class="font-medium">30</span>
                        <span class="font-medium">36</span>
                        <span class="font-medium">42</span>
                        <span class="font-medium">48</span>
                    </div>
                </div>

                <!-- Règles d'éligibilité -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-5 rounded-xl border border-blue-200">
                    <h3 class="text-lg font-bold text-blue-800 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Règles d'Éligibilité Waz'CAR PLAN
                    </h3>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">La mensualité <strong class="text-blue-700">ne doit pas dépasser 33%</strong> de votre salaire net</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Salaire <strong class="text-blue-700">inférieur à 500.000 FCFA</strong> = Acompte minimum de <strong class="text-blue-700">35%</strong></span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Taux d'intérêt annuel fixe : <strong class="text-blue-700">15% TAEG</strong> (Taux Annuel Effectif Global)</span>
                        </li>
                    </ul>
                </div>

                <!-- Bouton Réinitialiser -->
                <button id="resetBtn" class="w-full mt-8 py-4 px-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-300 flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-3 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Réinitialiser les valeurs par défaut
                </button>
            </div>

            <!-- RIGHT COLUMN: Résultats -->
            <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8">
                <div class="flex items-center mb-8">
                    <div class="bg-car-primary/10 p-3 rounded-xl mr-4">
                        <svg class="w-8 h-8 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Résultats de Simulation</h2>
                        <p class="text-gray-500">Estimation détaillée de votre financement</p>
                    </div>
                </div>

                <!-- Carte 1: Prix Total -->
                <div class="mb-6 p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200 animate-result">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-gray-600 font-medium mb-1">Prix Total du Véhicule</p>
                            <p class="text-sm text-gray-500">TTC, Import, Assurance inclus</p>
                        </div>
                        <div class="text-right">
                            <p id="totalCarCost" class="text-3xl font-bold text-gray-800">FCFA 15,000,000</p>
                        </div>
                    </div>
                </div>

                <!-- Carte 2: Acompte -->
                <div class="mb-6 p-5 bg-gradient-to-r from-car-primary/10 to-car-secondary/10 rounded-xl border border-car-primary/30 animate-result">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-car-secondary font-semibold mb-1">
                                Acompte Initial (<span id="effectiveDepositPercentDisplay">20</span>%)
                            </p>
                            <p id="depositPolicyNote" class="text-sm text-gray-600">Versé une seule fois au démarrage</p>
                        </div>
                        <div class="text-right">
                            <p id="depositCost" class="text-3xl font-bold text-car-secondary">FCFA 3,000,000</p>
                        </div>
                    </div>
                </div>

                <!-- Carte 3: Mensualités Détaillées -->
                <div class="mb-6 p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200 animate-result">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-green-700 font-semibold mb-1">💳 Mensualités Totales</p>
                            <p class="text-sm text-gray-600">Crédit + Assurance + GPS</p>
                        </div>
                        <div class="text-right">
                            <p id="totalMonthlyPayment" class="text-3xl font-bold text-green-600">FCFA 555,000</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2 mt-4 pt-4 border-t border-green-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">🏦 Mensualité crédit :</span>
                            <span id="monthlyPayment" class="font-medium">FCFA 450,000</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">🛡️ Assurance tous risques :</span>
                            <span class="font-medium text-blue-600">FCFA 85,000</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">📍 Traceur GPS :</span>
                            <span class="font-medium text-blue-600">FCFA 20,000</span>
                        </div>
                    </div>
                </div>

                <!-- Carte 4: Coût Total Assurance -->
                <div class="mb-6 p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 animate-result">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="text-blue-700 font-semibold mb-1">🛡️ Coût Total Assurance</p>
                            <p class="text-sm text-gray-600">Sur toute la durée du contrat</p>
                        </div>
                        <div class="text-right">
                            <p id="totalInsuranceCost" class="text-3xl font-bold text-blue-600">FCFA 3,780,000</p>
                        </div>
                    </div>
                    <div class="text-sm text-blue-600">
                        <span id="insuranceDurationInfo">105.000 FCFA × 36 mois = 3,780,000 FCFA</span>
                    </div>
                </div>

                <!-- Carte 5: Éligibilité -->
                <div class="mb-8 p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 animate-result">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-blue-800 font-semibold mb-1">
                                Mensualité Estimée
                                <span class="text-gray-600 font-normal ml-2">(sur <span id="monthlyDuration">36</span> mois)</span>
                            </p>
                            <p class="text-sm text-gray-600">Prêt + Intérêts à 15% TAEG</p>
                        </div>
                        <div class="text-right">
                            <p id="monthlyPayment" class="text-3xl font-bold text-blue-700">FCFA 408,405</p>
                        </div>
                    </div>

                    <!-- Barre de progression du ratio d'endettement -->
                    <div class="mt-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Ratio d'endettement</span>
                            <span id="debtRatioValue" class="text-sm font-bold text-blue-700">16%</span>
                        </div>
                        
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div id="debtRatioBar" class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" style="width: 16%"></div>
                        </div>
                        
                        <div class="flex justify-between mt-2 text-xs text-gray-500">
                            <span>0%</span>
                            <span class="text-red-600 font-semibold">Limite : 33%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>

                <!-- Notification d'éligibilité -->
                <div id="affordabilityNote" class="mb-8 p-4 bg-green-50 border border-green-200 rounded-xl animate-result">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="font-semibold text-green-800 mb-1">Félicitations !</p>
                            <p class="text-green-700">Votre mensualité représente environ <span class="font-bold">16%</span> de votre salaire net, ce qui est en dessous de la limite de 33%.</p>
                        </div>
                    </div>
                </div>

                <!-- Récapitulatif des conditions -->
                <div class="mb-8 p-5 bg-gray-50 rounded-xl">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Conditions du Financement
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <span class="text-blue-700 font-bold">15%</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">TAEG fixe</p>
                                <p class="font-medium text-gray-800">Taux annuel</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <span class="text-green-700 font-bold">33%</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Endettement max</p>
                                <p class="font-medium text-gray-800">Ratio mensuel</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <span class="text-purple-700 font-bold">36</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Durée max</p>
                                <p class="font-medium text-gray-800">Mois</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                <span class="text-yellow-700 font-bold">20%</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Acompte min</p>
                                <p class="font-medium text-gray-800">Du prix</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bouton d'action -->
                <button id="contactBtn" class="w-full py-4 px-6 bg-gradient-to-r from-car-primary to-car-secondary hover:from-car-secondary hover:to-car-primary text-white font-bold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Contacter un conseiller Waz'CAR PLAN
                </button>

                <!-- Note légale -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-xs text-gray-500 leading-relaxed">
                        <span class="font-semibold text-gray-700">Important :</span> Cette simulation utilise un Taux Annuel Effectif Global (TAEG) fixe de 15% TTC et intègre les frais de dossier. Il s'agit d'une simulation indicative et non contractuelle. Les conditions définitives sont soumises à l'approbation de notre service financier. Dernière mise à jour : <span id="currentDate"></span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-gray-300 text-center">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="font-bold text-gray-800 text-lg">Waz'CAR PLAN</h3>
                    <p class="text-gray-600">Programme de Financement Automobile</p>
                </div>
                
                <div class="mb-4 md:mb-0">
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="https://www.linkedin.com/company/lebonwaz/" target="_blank" rel="noopener noreferrer" class="text-gray-600 hover:text-car-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="https://x.com/lebonwaz" target="_blank" rel="noopener noreferrer" class="text-gray-600 hover:text-car-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/lebonwaz" target="_blank" rel="noopener noreferrer" class="text-gray-600 hover:text-car-primary transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <div class="text-gray-600">
                    <p>© 2024 Waz'CAR PLAN. Tous droits réservés.</p>
                    <p class="text-sm mt-1">carplan@lebonwaz.com • +241 065 73 71 22</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript -->
    <script src="simulateur-car-plan.js"></script>
    
    <!-- Modal d'inscription -->
    <div id="registrationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="p-6">
                <div class="text-center mb-6">
                    <div class="bg-car-primary/10 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-car-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Rejoignez Waz'CAR PLAN !</h3>
                    <p class="text-gray-600 text-sm">Créez votre compte pour bénéficier de nombreux avantages</p>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 text-sm">Suivi personnalisé</h4>
                            <p class="text-gray-600 text-xs">Accédez à vos simulations sauvegardées et suivez l'évolution de votre dossier</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 text-sm">Offres exclusives</h4>
                            <p class="text-gray-600 text-xs">Bénéficiez de taux préférentiels et de conditions avantageuses</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 text-sm">Notifications instantanées</h4>
                            <p class="text-gray-600 text-xs">Soyez informé en temps réel de l'état de votre demande</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button id="declineRegistration" class="flex-1 py-3 px-4 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium">
                        Plus tard
                    </button>
                    <button id="acceptRegistration" class="flex-1 py-3 px-4 bg-gradient-to-r from-car-primary to-car-secondary text-white rounded-xl hover:from-car-secondary hover:to-car-primary transition-all duration-300 font-medium">
                        S'inscrire
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Initialisation de la date -->
    <script>
        // Afficher la date actuelle
        const now = new Date();
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        document.getElementById('currentDate').textContent = now.toLocaleDateString('fr-FR', options);
    </script>
</body>
</html>
