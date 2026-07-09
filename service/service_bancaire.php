<?php

// Acteur secondaire "Systeme Bancaire" : paiement du passager et versement au conducteur

function traiterPaiementCarte($montant, $numeroCarte, $dateExpiration, $cvv) {
    // Ici, on brancherait un vrai prestataire (Stripe, PayTech, Wave, Orange Money, etc.)
    return [
        'succes'    => true,
        'reference' => 'PAY-' . strtoupper(uniqid()),
        'montant'   => $montant,
    ];
}

function verserArgentAuConducteur($conducteurId, $montant) {
    return [
        'succes'    => true,
        'reference' => 'VER-' . strtoupper(uniqid()),
        'montant'   => $montant,
    ];
}
