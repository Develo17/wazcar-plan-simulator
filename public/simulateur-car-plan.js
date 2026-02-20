// ==============================================
// SIMULATEUR CAR PLAN - Calcul de financement automobile
// Version: 1.0.0
// Auteur: CAR PLAN
// ==============================================

// ==============================================
// CONFIGURATION ET CONSTANTES
// ==============================================

const CONFIG = {
    // Taux d'intérêt annuel (TAEG fixe de 15% TTC)
    ANNUAL_INTEREST_RATE: 0.15,
    
    // Règles d'éligibilité
    MAX_DEBT_RATIO: 0.33,           // Ratio d'endettement maximal (33%)
    SALARY_THRESHOLD: 500000,       // Seuil de salaire pour l'acompte minimum
    MIN_DEPOSIT_LOW_SALARY: 0.35,   // 35% d'acompte minimum si salaire < seuil
    MIN_SALARY: 250000,             // Salaire minimum requis
    
    // Plages de valeurs autorisées
    MIN_PRICE: 4500000,              // Prix minimum
    MAX_PRICE: 35000000,
    
    // Options des curseurs
    DEPOSIT_RANGE: { min: 0, max: 50, step: 5 },  // Acompte 0-50%
    DURATION_RANGE: { min: 6, max: 48, step: 6 },  // Durée 6-48 mois (step corrigé)
    
    // Coûts obligatoires (Assurance + GPS)
    INSURANCE: {
        mandatory: true,           // Coché par défaut
        insurance_monthly: 85000,  // 85.000 FCFA/mois
        gps_monthly: 20000,        // 20.000 FCFA/mois
        total_monthly: 105000      // Total assurance+GPS
    },
    
    // Valeurs par défaut
    DEFAULTS: {
        carPrice: 15000000,
        netSalary: 500000,
        depositPercentage: 20,
        loanDuration: 48              // Durée par défaut 48 mois
    }
};

// ==============================================
// ÉTAT DE LA SIMULATION
// ==============================================

let currentSimulation = {
    carPrice: CONFIG.DEFAULTS.carPrice,
    netSalary: CONFIG.DEFAULTS.netSalary,
    depositPercentage: CONFIG.DEFAULTS.depositPercentage,
    loanDuration: CONFIG.DEFAULTS.loanDuration,
    monthlyPayment: 0,
    depositAmount: 0,
    effectiveDepositPercentage: 20,
    debtRatio: 0,
    isEligible: false,
    lastUpdated: new Date()
};

// ==============================================
// FONCTIONS D'UTILITÉ
// ==============================================

/**
 * Formate un nombre en devise FCFA avec séparateurs de milliers
 * @param {number} amount - Montant à formater
 * @returns {string} Montant formaté en FCFA
 */
function formatCurrency(amount) {
    if (isNaN(amount) || amount === null) return 'FCFA 0';
    return `FCFA ${Math.round(amount).toLocaleString('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    })}`;
}

/**
 * Formate un pourcentage pour l'affichage
 * @param {number} percentage - Pourcentage à formater
 * @returns {string} Pourcentage formaté
 */
function formatPercentage(percentage) {
    if (isNaN(percentage)) return '0%';
    return `${percentage.toFixed(0)}%`;
}

/**
 * Vérifie si une valeur est numérique et dans une plage donnée
 * @param {*} value - Valeur à vérifier
 * @param {number} min - Valeur minimum
 * @param {number} max - Valeur maximum
 * @returns {boolean} True si la valeur est valide
 */
function isValidNumber(value, min = -Infinity, max = Infinity) {
    const num = parseFloat(value);
    return !isNaN(num) && num >= min && num <= max;
}

/**
 * Anime un élément lors d'un changement de valeur
 * @param {string} elementId - ID de l'élément à animer
 * @param {string} highlightClass - Classe CSS pour l'effet de surbrillance
 */
function animateValueChange(elementId, highlightClass = 'bg-yellow-100') {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    element.classList.add(highlightClass);
    setTimeout(() => {
        element.classList.remove(highlightClass);
    }, 500);
}

// ==============================================
// FONCTIONS DE MISE À JOUR DE L'INTERFACE
// ==============================================

/**
 * Met à jour l'affichage de la durée du prêt
 */
function updateDurationDisplay() {
    const durationElement = document.getElementById('loanDuration');
    const duration = durationElement ? parseInt(durationElement.value) : CONFIG.DEFAULTS.loanDuration;
    
    document.getElementById('durationValue').textContent = duration;
    document.getElementById('monthlyDuration').textContent = duration;
}

/**
 * Met à jour l'affichage du pourcentage d'acompte
 */
function updateDepositDisplay() {
    const depositElement = document.getElementById('depositPercentage');
    const deposit = depositElement ? parseFloat(depositElement.value) : CONFIG.DEFAULTS.depositPercentage;
    
    document.getElementById('depositValue').textContent = deposit;
    
    // Masquer systématiquement la règle de l'acompte minimum car elle a été supprimée
    const depositMinRule = document.getElementById('depositMinRule');
    depositMinRule.classList.add('hidden');
}

/**
 * Met à jour la barre de progression du ratio d'endettement
 * @param {number} debtRatio - Ratio d'endettement actuel
 */
function updateDebtRatioBar(debtRatio) {
    const debtRatioBar = document.getElementById('debtRatioBar');
    const debtRatioValue = document.getElementById('debtRatioValue');
    
    if (!debtRatioBar || !debtRatioValue) return;
    
    // Limite à 100% pour l'affichage de la barre
    const displayRatio = Math.min(debtRatio, 100);
    debtRatioBar.style.width = `${displayRatio}%`;
    debtRatioValue.textContent = formatPercentage(debtRatio);
    
    // Change la couleur en fonction du ratio
    if (debtRatio > CONFIG.MAX_DEBT_RATIO * 100) {
        debtRatioBar.className = 'bg-red-500 h-2 rounded-full';
    } else if (debtRatio > CONFIG.MAX_DEBT_RATIO * 100 * 0.8) {
        debtRatioBar.className = 'bg-yellow-500 h-2 rounded-full';
    } else {
        debtRatioBar.className = 'bg-green-500 h-2 rounded-full';
    }
}

// ==============================================
// FONCTIONS DE CALCUL FINANCIER
// ==============================================

/**
 * Calcule la mensualité selon la formule des annuités
 * @param {number} loanAmount - Montant à financer
 * @param {number} annualRate - Taux d'intérêt annuel
 * @param {number} months - Nombre de mois
 * @returns {number} Mensualité arrondie
 */
function calculateMonthlyPayment(loanAmount, annualRate, months) {
    if (months <= 0 || loanAmount <= 0) return 0;
    
    const monthlyRate = annualRate / 12;
    
    if (monthlyRate === 0) {
        return Math.round(loanAmount / months);
    }
    
    try {
        // Formule des annuités : M = P × [i(1+i)^n] / [(1+i)^n - 1]
        const numerator = monthlyRate * Math.pow(1 + monthlyRate, months);
        const denominator = Math.pow(1 + monthlyRate, months) - 1;
        
        if (denominator === 0) {
            console.error('Erreur de calcul : dénominateur nul');
            return 0;
        }
        
        const monthlyPayment = loanAmount * (numerator / denominator);
        return Math.round(monthlyPayment);
    } catch (error) {
        console.error('Erreur dans le calcul de la mensualité:', error);
        return 0;
    }
}

/**
 * Applique les règles métier pour l'acompte
 * @param {number} selectedDeposit - Pourcentage d'acompte sélectionné (0-1)
 * @param {number} netSalary - Salaire net mensuel
 * @returns {object} {percentage: number, message: string, ruleApplied: boolean}
 */
function applyDepositRules(selectedDeposit, netSalary) {
    let effectiveDeposit = selectedDeposit;
    let message = 'Versé une seule fois. Plus l\'acompte est élevé, plus les mensualités sont faibles.';
    let ruleApplied = false;
    
    // Plus de restriction basée sur le salaire - tous peuvent choisir leur acompte
    // La règle des 35% est supprimée pour plus d'inclusion
    
    return {
        percentage: effectiveDeposit,
        message: message,
        ruleApplied: ruleApplied
    };
}

/**
 * Vérifie l'éligibilité selon le ratio d'endettement
 * @param {number} monthlyPayment - Mensualité calculée
 * @param {number} netSalary - Salaire net mensuel
 * @returns {object} {isEligible: boolean, message: string, debtRatio: number}
 */
function checkAffordability(monthlyPayment, netSalary) {
    // Ajouter les coûts obligatoires (assurance + GPS)
    const totalMonthlyPayment = monthlyPayment + CONFIG.INSURANCE.total_monthly;
    
    // Calcul du ratio d'endettement avec tous les coûts
    const debtRatio = netSalary > 0 ? (totalMonthlyPayment * 100) / netSalary : 0;
    
    // Vérification du salaire minimum
    if (netSalary < CONFIG.MIN_SALARY) {
        return {
            isEligible: false,
            message: `Veuillez entrer votre salaire net (minimum ${CONFIG.MIN_SALARY.toLocaleString('fr-FR')} FCFA) pour vérifier l'éligibilité.`,
            debtRatio: debtRatio
        };
    }
    
    const maxAffordable = netSalary * CONFIG.MAX_DEBT_RATIO;
    
    // Vérification du ratio d'endettement
    if (totalMonthlyPayment > maxAffordable) {
        return {
            isEligible: false,
            message: `Attention : La mensualité (≈ ${Math.round(debtRatio)}% du salaire) dépasse le ratio maximal de ${Math.round(CONFIG.MAX_DEBT_RATIO * 100)}% autorisé. Pour être éligible, vous pouvez : augmenter l'acompte, choisir une durée plus longue ou un modèle moins cher.`,
            debtRatio: debtRatio
        };
    }
    
    return {
        isEligible: true,
        message: `Félicitations ! La mensualité (seulement ≈ ${Math.round(debtRatio)}% de votre salaire net) est dans la limite d'éligibilité.`,
        debtRatio: debtRatio
    };
}

// ==============================================
// FONCTION PRINCIPALE DE SIMULATION
// ==============================================

/**
 * Fonction principale qui orchestre tous les calculs et mises à jour
 */
function simulateCost() {
    try {
        // 1. LECTURE ET VALIDATION DES VALEURS DES INPUTS
        const carPriceInput = document.getElementById('carPrice');
        const netSalaryInput = document.getElementById('netSalary');
        const loanDurationInput = document.getElementById('loanDuration');
        const depositInput = document.getElementById('depositPercentage');
        
        if (!carPriceInput || !netSalaryInput || !loanDurationInput || !depositInput) {
            console.error('Un ou plusieurs éléments HTML sont introuvables');
            return;
        }
        
        const carPrice = parseFloat(carPriceInput.value) || CONFIG.DEFAULTS.carPrice;
        const netSalary = parseFloat(netSalaryInput.value) || CONFIG.DEFAULTS.netSalary;
        const durationMonths = parseInt(loanDurationInput.value) || CONFIG.DEFAULTS.loanDuration;
        const selectedDepositPercentage = (parseFloat(depositInput.value) || CONFIG.DEFAULTS.depositPercentage) / 100;
        
        // Mise à jour de l'état courant
        currentSimulation.carPrice = carPrice;
        currentSimulation.netSalary = netSalary;
        currentSimulation.loanDuration = durationMonths;
        currentSimulation.depositPercentage = selectedDepositPercentage * 100;
        currentSimulation.lastUpdated = new Date();
        
        // 2. VALIDATION DU PRIX DU VÉHICULE
        if (carPrice < CONFIG.MIN_PRICE || carPrice > CONFIG.MAX_PRICE) {
            displayValidationError(carPrice, selectedDepositPercentage);
            return;
        }
        
        // 3. APPLICATION DES RÈGLES D'ACOMPTE
        const depositRules = applyDepositRules(selectedDepositPercentage, netSalary);
        const effectiveDeposit = depositRules.percentage;
        
        // 4. MISE À JOUR DE L'AFFICHAGE DU PRIX TOTAL
        document.getElementById('totalCarCost').textContent = formatCurrency(carPrice);
        animateValueChange('totalCarCost', 'bg-blue-50');
        
        // 5. CALCUL ET AFFICHAGE DE L'ACOMPTE
        const depositAmount = carPrice * effectiveDeposit;
        currentSimulation.depositAmount = depositAmount;
        currentSimulation.effectiveDepositPercentage = effectiveDeposit * 100;
        
        document.getElementById('depositCost').textContent = formatCurrency(depositAmount);
        document.getElementById('depositPolicyNote').innerHTML = depositRules.message;
        document.getElementById('effectiveDepositPercentDisplay').textContent = (effectiveDeposit * 100).toFixed(0);
        
        animateValueChange('depositCost', 'bg-green-50');
        
        // 6. CALCUL DE LA MENSUALITÉ
        const loanAmount = carPrice * (1 - effectiveDeposit);
        const monthlyPayment = calculateMonthlyPayment(loanAmount, CONFIG.ANNUAL_INTEREST_RATE, durationMonths);
        
        currentSimulation.monthlyPayment = monthlyPayment;
        
        // 7. AFFICHAGE DE LA MENSUALITÉ
        const totalMonthlyPayment = monthlyPayment + CONFIG.INSURANCE.total_monthly;
        const totalInsuranceCost = CONFIG.INSURANCE.total_monthly * durationMonths;
        
        document.getElementById('monthlyPayment').textContent = formatCurrency(monthlyPayment);
        document.getElementById('totalMonthlyPayment').textContent = formatCurrency(totalMonthlyPayment);
        document.getElementById('totalInsuranceCost').textContent = formatCurrency(totalInsuranceCost);
        document.getElementById('insuranceDurationInfo').textContent = `${formatCurrency(CONFIG.INSURANCE.total_monthly)} × ${durationMonths} mois = ${formatCurrency(totalInsuranceCost)}`;
        
        animateValueChange('monthlyPayment', 'bg-green-50');
        animateValueChange('totalMonthlyPayment', 'bg-green-50');
        animateValueChange('totalInsuranceCost', 'bg-blue-50');
        
        // 8. VÉRIFICATION DE L'ÉLIGIBILITÉ ET MISE À JOUR DE L'INTERFACE
        const affordability = checkAffordability(monthlyPayment, netSalary);
        currentSimulation.debtRatio = affordability.debtRatio;
        currentSimulation.isEligible = affordability.isEligible;
        
        const affordabilityNote = document.getElementById('affordabilityNote');
        const debtRatio = Math.round(affordability.debtRatio);
        
        // Mise à jour du style et du message
        affordabilityNote.className = `text-sm mt-4 p-2 rounded font-semibold ${
            affordability.isEligible 
                ? 'bg-green-50 text-green-700 border border-green-200' 
                : 'bg-red-50 text-red-700 border border-red-200'
        }`;
        
        affordabilityNote.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                    affordability.isEligible 
                        ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"'
                        : 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"'
                }" />
            </svg>
            ${affordability.message}
        `;
        
        // Mise à jour de la barre de progression du ratio d'endettement
        updateDebtRatioBar(debtRatio);
        
        // 9. SAUVEGARDE DE LA SIMULATION (optionnel)
        saveCurrentSimulation();
        
        // 10. JOURNALISATION POUR LE DÉBOGAGE
        console.log('Simulation mise à jour:', {
            prix: carPrice,
            acompte: `${(effectiveDeposit * 100).toFixed(0)}%`,
            mensualité: monthlyPayment,
            ratioEndettement: `${debtRatio}%`,
            éligible: affordability.isEligible
        });
        
    } catch (error) {
        console.error('Erreur lors de la simulation:', error);
        displayErrorMessage('Une erreur est survenue lors du calcul. Veuillez vérifier vos saisies.');
    }
}

/**
 * Affiche une erreur de validation du prix
 * @param {number} carPrice - Prix du véhicule
 * @param {number} selectedDepositPercentage - Pourcentage d'acompte sélectionné
 */
function displayValidationError(carPrice, selectedDepositPercentage) {
    document.getElementById('totalCarCost').textContent = formatCurrency(carPrice);
    document.getElementById('depositCost').textContent = formatCurrency(0);
    document.getElementById('monthlyPayment').textContent = formatCurrency(0);
    document.getElementById('totalMonthlyPayment').textContent = formatCurrency(0);
    document.getElementById('totalInsuranceCost').textContent = formatCurrency(0);
    
    const affordabilityNote = document.getElementById('affordabilityNote');
    affordabilityNote.className = 'text-sm mt-4 p-2 rounded bg-red-50 text-red-700 border border-red-200 font-semibold';
    affordabilityNote.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
        </svg>
        Erreur : Le prix doit être entre ${CONFIG.MIN_PRICE.toLocaleString('fr-FR')} et ${CONFIG.MAX_PRICE.toLocaleString('fr-FR')} FCFA.
    `;
    
    document.getElementById('depositPolicyNote').textContent = 'Veuillez corriger le prix du véhicule.';
    document.getElementById('effectiveDepositPercentDisplay').textContent = (selectedDepositPercentage * 100).toFixed(0);
    
    // Réinitialisation de la barre de progression
    updateDebtRatioBar(0);
}

/**
 * Affiche un message d'erreur générique
 * @param {string} message - Message d'erreur à afficher
 */
function displayErrorMessage(message) {
    const affordabilityNote = document.getElementById('affordabilityNote');
    if (affordabilityNote) {
        affordabilityNote.className = 'text-sm mt-4 p-2 rounded bg-red-50 text-red-700 border border-red-200 font-semibold';
        affordabilityNote.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            ${message}
        `;
    }
}

// ==============================================
// GESTION DES ÉVÉNEMENTS ET INTERACTIONS
// ==============================================

/**
 * Réinitialise tous les champs à leurs valeurs par défaut
 */
function resetToDefaults() {
    // Réinitialisation des inputs
    document.getElementById('carPrice').value = CONFIG.DEFAULTS.carPrice;
    document.getElementById('netSalary').value = CONFIG.DEFAULTS.netSalary;
    document.getElementById('depositPercentage').value = CONFIG.DEFAULTS.depositPercentage;
    document.getElementById('loanDuration').value = CONFIG.DEFAULTS.loanDuration;
    
    // Mise à jour des affichages
    updateDurationDisplay();
    updateDepositDisplay();
    
    // Lancement de la simulation
    simulateCost();
    
    // Animation de confirmation
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.classList.add('bg-green-100', 'border-green-300');
        setTimeout(() => {
            resetBtn.classList.remove('bg-green-100', 'border-green-300');
        }, 1000);
    }
    
    // Notification
    showNotification('Simulation réinitialisée avec succès !', 'success');
}

/**
 * Affiche une notification temporaire
 * @param {string} message - Message à afficher
 * @param {string} type - Type de notification (success, error, info)
 */
function showNotification(message, type = 'info') {
    // Création de l'élément de notification
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-transform duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    notification.textContent = message;
    notification.id = 'temp-notification';
    
    // Ajout au document
    document.body.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 10);
    
    // Suppression après 3 secondes
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

/**
 * Simule un clic sur le bouton de contact
 */
function simulateContact() {
    showNotification('Un conseiller CAR PLAN vous contactera dans les 24h !', 'success');
    
    // Animation du bouton
    const contactBtn = document.getElementById('contactBtn');
    if (contactBtn) {
        contactBtn.classList.add('bg-car-secondary');
        setTimeout(() => {
            contactBtn.classList.remove('bg-car-secondary');
        }, 1000);
    }
}

/**
 * Initialise tous les écouteurs d'événements
 */
function initializeEventListeners() {
    // Écouteurs pour les inputs numériques
    document.getElementById('carPrice').addEventListener('input', simulateCost);
    document.getElementById('netSalary').addEventListener('input', simulateCost);
    
    // Écouteurs pour les curseurs avec mise à jour de l'affichage
    document.getElementById('loanDuration').addEventListener('input', () => {
        updateDurationDisplay();
        simulateCost();
    });
    
    document.getElementById('depositPercentage').addEventListener('input', () => {
        updateDepositDisplay();
        simulateCost();
    });
    
    // Bouton de réinitialisation
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', resetToDefaults);
    }
    
    // Bouton de contact
    const contactBtn = document.getElementById('contactBtn');
    if (contactBtn) {
        contactBtn.addEventListener('click', simulateContact);
    }
    
    // Validation en temps réel des inputs numériques
    document.getElementById('carPrice').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (value < CONFIG.MIN_PRICE) {
            this.value = CONFIG.MIN_PRICE;
            simulateCost();
        } else if (value > CONFIG.MAX_PRICE) {
            this.value = CONFIG.MAX_PRICE;
            simulateCost();
        }
    });
    
    document.getElementById('netSalary').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (value < 0) {
            this.value = CONFIG.DEFAULTS.netSalary;
            simulateCost();
        }
    });
    
    // Formatage automatique du téléphone
    document.getElementById('userPhone').addEventListener('input', function() {
        let value = this.value.replace(/\s/g, '');
        let formattedValue = '';
        
        // Gérer les préfixes internationaux (+33, +225, etc.)
        if (value.startsWith('+')) {
            formattedValue = '+';
            value = value.substring(1);
            
            // Ajouter un espace après l'indicatif pays (2-3 chiffres)
            let countryCodeLength = value.length >= 2 && value.substring(0, 2) === '33' ? 2 : 
                                   value.length >= 3 && value.substring(0, 3) === '225' ? 3 : 2;
            
            for (let i = 0; i < Math.min(countryCodeLength, value.length); i++) {
                formattedValue += value[i];
            }
            
            if (value.length > countryCodeLength) {
                formattedValue += ' ';
                value = value.substring(countryCodeLength);
            }
        }
        
        // Ajouter un espace tous les 2 chiffres pour le reste
        for (let i = 0; i < value.length; i++) {
            if (i > 0 && i % 2 === 0) {
                formattedValue += ' ';
            }
            formattedValue += value[i];
        }
        
        this.value = formattedValue;
    });
    
    // Touche Entrée pour lancer la simulation
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && 
            (event.target.id === 'carPrice' || event.target.id === 'netSalary')) {
            simulateCost();
        }
    });
}

// ==============================================
// FONCTIONNALITÉS DE PERSISTANCE (LOCALSTORAGE)
// ==============================================

/**
 * Sauvegarde la simulation courante dans le localStorage
 */
function saveCurrentSimulation() {
    try {
        localStorage.setItem('carPlanLastSimulation', JSON.stringify(currentSimulation));
        localStorage.setItem('carPlanLastUpdate', new Date().toISOString());
    } catch (error) {
        console.warn('Impossible de sauvegarder la simulation:', error);
    }
}

/**
 * Charge la dernière simulation depuis le localStorage
 */
function loadLastSimulation() {
    try {
        const saved = localStorage.getItem('carPlanLastSimulation');
        if (saved) {
            const data = JSON.parse(saved);
            const lastUpdate = localStorage.getItem('carPlanLastUpdate');
            
            // Vérifier si la sauvegarde est récente (moins de 7 jours)
            if (lastUpdate) {
                const daysSinceUpdate = (new Date() - new Date(lastUpdate)) / (1000 * 60 * 60 * 24);
                if (daysSinceUpdate > 7) {
                    console.log('Sauvegarde trop ancienne, utilisation des valeurs par défaut');
                    return;
                }
            }
            
            // Mettre à jour les inputs avec les valeurs sauvegardées
            if (data.carPrice) document.getElementById('carPrice').value = data.carPrice;
            if (data.netSalary) document.getElementById('netSalary').value = data.netSalary;
            if (data.depositPercentage) document.getElementById('depositPercentage').value = data.depositPercentage;
            if (data.loanDuration) document.getElementById('loanDuration').value = data.loanDuration;
            
            // Mettre à jour l'affichage et recalculer
            updateDurationDisplay();
            updateDepositDisplay();
            simulateCost();
            
            showNotification('Dernière simulation chargée', 'info');
        }
    } catch (error) {
        console.warn('Erreur lors du chargement de la dernière simulation:', error);
    }
}

/**
 * Exporte la simulation courante au format JSON
 */
function exportSimulation() {
    const dataStr = JSON.stringify(currentSimulation, null, 2);
    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
    
    const exportFileDefaultName = `simulation-car-plan-${new Date().toISOString().slice(0,10)}.json`;
    
    const linkElement = document.createElement('a');
    linkElement.setAttribute('href', dataUri);
    linkElement.setAttribute('download', exportFileDefaultName);
    linkElement.click();
}

// ==============================================
// INITIALISATION DE L'APPLICATION
// ==============================================

/**
 * Initialise l'application au chargement du DOM
 */
function initializeApplication() {
    console.log('Initialisation du simulateur CAR PLAN...');
    
    // Vérifier que tous les éléments nécessaires sont présents
    const requiredElements = [
        'carPrice', 'netSalary', 'depositPercentage', 'loanDuration',
        'totalCarCost', 'depositCost', 'monthlyPayment', 'affordabilityNote'
    ];
    
    const missingElements = requiredElements.filter(id => !document.getElementById(id));
    
    if (missingElements.length > 0) {
        console.error('Éléments manquants:', missingElements);
        displayErrorMessage('Erreur d\'initialisation. Veuillez recharger la page.');
        return;
    }
    
    // Initialiser les écouteurs d'événements
    initializeEventListeners();
    
    // Mettre à jour les affichages initiaux
    updateDurationDisplay();
    updateDepositDisplay();
    
    // Charger la dernière simulation (optionnel)
    // loadLastSimulation();
    
    // Lancer la première simulation
    simulateCost();
    
    // Ajouter un raccourci clavier pour l'export (Ctrl+E)
    document.addEventListener('keydown', (event) => {
        if (event.ctrlKey && event.key === 'e') {
            event.preventDefault();
            exportSimulation();
            showNotification('Simulation exportée !', 'success');
        }
    });
    
    console.log('Simulateur CAR PLAN initialisé avec succès !');
}

// ==============================================
// DÉMARRAGE DE L'APPLICATION
// ==============================================

// Attendre que le DOM soit complètement chargé
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApplication);
} else {
    initializeApplication();
}

// ==============================================
// GESTION DU CONTACT
// ==============================================

// Gestionnaire du bouton de contact
document.getElementById('contactBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Validation de l'email
    const userEmail = document.getElementById('userEmail').value.trim();
    if (!userEmail) {
        showNotification('Veuillez saisir votre adresse email pour être contacté.', 'error');
        document.getElementById('userEmail').focus();
        return;
    }
    
    // Validation basique de l'email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(userEmail)) {
        showNotification('Veuillez saisir une adresse email valide.', 'error');
        document.getElementById('userEmail').focus();
        return;
    }
    
    // Validation du téléphone
    const userPhone = document.getElementById('userPhone').value.trim();
    if (!userPhone) {
        showNotification('Veuillez saisir votre numéro de téléphone pour être contacté.', 'error');
        document.getElementById('userPhone').focus();
        return;
    }
    
    // Validation du format du téléphone (français ou international)
    const cleanPhone = userPhone.replace(/\s/g, '');
    const phoneRegex = /^(\+?[0-9]{1,3})?[0-9]{9,15}$/;
    if (!phoneRegex.test(cleanPhone)) {
        showNotification('Veuillez saisir un numéro de téléphone valide (format français ou international).', 'error');
        document.getElementById('userPhone').focus();
        return;
    }
    
    // Désactiver le bouton pendant l'envoi
    const button = this;
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<svg class="w-5 h-5 mr-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>Envoi en cours...';
    
    // Préparer les données de simulation
    const contactData = {
        carPrice: parseInt(document.getElementById('carPrice').value.replace(/[^0-9]/g, '')),
        netSalary: parseInt(document.getElementById('netSalary').value.replace(/[^0-9]/g, '')),
        depositPercent: currentSimulation.effectiveDepositPercentage,
        depositAmount: currentSimulation.depositAmount,
        monthlyPayment: currentSimulation.monthlyPayment,
        loanDuration: currentSimulation.loanDuration,
        userEmail: userEmail,
        userPhone: userPhone.replace(/\s/g, '') // Nettoyer les espaces
    };
    
    // Envoyer la requête AJAX
    fetch('/contact', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(contactData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Afficher un message de succès
            showNotification(data.message, 'success');
            // Vider les champs après succès
            document.getElementById('userEmail').value = '';
            document.getElementById('userPhone').value = '';
            // Afficher le modal d'inscription après un court délai
            setTimeout(() => {
                showRegistrationModal();
            }, 1500);
        } else {
            throw new Error(data.message || 'Erreur lors de l\'envoi');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Une erreur s\'est produite. Veuillez réessayer.', 'error');
    })
    .finally(() => {
        // Réactiver le bouton
        button.disabled = false;
        button.innerHTML = originalText;
    });
});

// Fonction pour afficher les notifications
function showNotification(message, type = 'info') {
    // Supprimer les notifications existantes
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notif => notif.remove());
    
    // Créer la notification
    const notification = document.createElement('div');
    notification.className = `notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full`;
    
    if (type === 'success') {
        notification.classList.add('bg-green-500', 'text-white');
    } else if (type === 'error') {
        notification.classList.add('bg-red-500', 'text-white');
    } else {
        notification.classList.add('bg-blue-500', 'text-white');
    }
    
    notification.innerHTML = `
        <div class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' ? 
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>' :
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>'
                }
            </svg>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animer l'entrée
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto-suppression après 5 secondes
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

// ==============================================
// EXPOSITION DES FONCTIONS POUR LE DÉBOGAGE
// ==============================================

// Exposer certaines fonctions pour le débogage dans la console
window.CAR_PLAN_SIMULATOR = {
    simulate: simulateCost,
    reset: resetToDefaults,
    export: exportSimulation,
    getConfig: () => CONFIG,
    getState: () => currentSimulation,
    testCalculation: (price, salary, deposit, duration) => {
        // Fonction de test pour la console
        document.getElementById('carPrice').value = price;
        document.getElementById('netSalary').value = salary;
        document.getElementById('depositPercentage').value = deposit;
        document.getElementById('loanDuration').value = duration;
        updateDurationDisplay();
        updateDepositDisplay();
        simulateCost();
    }
};

// ==============================================
// GESTION DU MODAL D'INSCRIPTION
// ==============================================

/**
 * Affiche le modal d'inscription
 */
function showRegistrationModal() {
    const modal = document.getElementById('registrationModal');
    const modalContent = document.getElementById('modalContent');
    
    modal.classList.remove('hidden');
    
    // Animation d'entrée
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

/**
 * Masque le modal d'inscription
 */
function hideRegistrationModal() {
    const modal = document.getElementById('registrationModal');
    const modalContent = document.getElementById('modalContent');
    
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Gestionnaires d'événements pour le modal
document.addEventListener('DOMContentLoaded', function() {
    // Bouton "Plus tard"
    const declineBtn = document.getElementById('declineRegistration');
    if (declineBtn) {
        declineBtn.addEventListener('click', hideRegistrationModal);
    }
    
    // Bouton "S'inscrire"
    const acceptBtn = document.getElementById('acceptRegistration');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            // Rediriger vers la page d'inscription
            window.location.href = '/register';
        });
    }
    
    // Fermer le modal en cliquant sur le fond
    const modal = document.getElementById('registrationModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideRegistrationModal();
            }
        });
    }
});

console.log('CAR PLAN Simulator v1.0.0 chargé. Tapez CAR_PLAN_SIMULATOR dans la console pour accéder aux outils de débogage.');