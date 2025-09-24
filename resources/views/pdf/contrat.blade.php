<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de location de véhicule</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            padding: 30px;
        }
        .titre {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 25px;
        }
        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature div {
            width: 45%;
        }
    </style>
</head>
<body>

    <div class="titre">CONTRAT DE LOCATION DE VÉHICULE</div>

    <div class="section">
        <p>Entre les soussignés :</p>
        <p><strong>La société :</strong> {{ config('entreprise.nom') }}<br>
        <strong>Adresse :</strong> {{ config('entreprise.adresse') }}<br>
        <strong>Téléphone :</strong> {{ config('entreprise.telephone') }}</p>
        <p>Ci-après désignée « le Loueur »,</p>

        <p><strong>ET</strong></p>

        <p><strong>M./Mme :</strong> {{ $contrat->client->nom }} {{ $contrat->client->prenoms }}<br>
        <strong>Titulaire de la CNI n° :</strong> {{ $contrat->client->numero_cni }}<br>
        <strong>Téléphone :</strong> {{ $contrat->client->contact_principal }}</p>
        <p>Ci-après désigné(e) « le Locataire »,</p>
    </div>

    <div class="section">
        <strong>IL A ÉTÉ CONVENU CE QUI SUIT :</strong>
    </div>

    <div class="section">
        <strong>Article 1 – Objet du contrat</strong><br>
        Le présent contrat a pour objet la location du véhicule suivant :
        <ul>
            <li><strong>Marque :</strong> {{ $contrat->voiture->marque }}</li>
            <li><strong>Modèle :</strong> {{ $contrat->voiture->modele }}</li>
            <li><strong>Immatriculation :</strong> {{ $contrat->voiture->plaque_immatriculation }}</li>
            <li><strong>Couleur :</strong> {{ $contrat->voiture->couleur }}</li>
        </ul>
    </div>

    <div class="section">
        <strong>Article 2 – Durée de la location</strong><br>
        La location est conclue du <strong>{{ $contrat->date_debut->format('d/m/Y') }}</strong> au <strong>{{ $contrat->date_fin->format('d/m/Y') }}</strong> inclus.
    </div>

    <div class="section">
        <strong>Article 3 – Prix</strong><br>
        <ul>
            <li><strong>Durée totale :</strong> {{ $contrat->nombre_jours }} jour(s)</li>
            <li><strong>Montant total dû :</strong> {{ number_format($contrat->total_montant, 0, ',', ' ') }} FCFA</li>
        </ul>
    </div>

    <div class="section">
        <strong>Article 4 – Obligations du Locataire</strong><br>
        Le Locataire s'engage à :
        <ul>
            <li>Conduire le véhicule conformément au Code de la route.</li>
            <li>Ne pas sous-louer ou prêter le véhicule.</li>
            <li>Assumer les frais en cas de perte de documents ou d’accident.</li>
            <li>Signaler immédiatement tout incident.</li>
        </ul>
    </div>

    <div class="section">
        <strong>Article 5 – État du véhicule</strong><br>
        Un état des lieux du véhicule est effectué à la remise et au retour.<br>
        Toute dégradation non signalée au départ sera à la charge du locataire.
    </div>

    <div class="section">
        <strong>Article 6 – Restitution</strong><br>
        Le Locataire s'engage à restituer le véhicule à la date prévue.<br>
        Tout jour de dépassement entraîne une pénalité équivalente au tarif journalier majoré de 25%.
    </div>

    <div class="signature">
        <div>
            <p><strong>Fait à {{ config('entreprise.ville', 'Abidjan') }}, le {{ now()->format('d/m/Y') }}</strong></p>
            <p><strong>Signature du Loueur</strong></p>
            <br><br>_________________________
        </div>

        <div>
            <p><strong>Signature du Locataire</strong></p>
            <br><br>_________________________
        </div>
    </div>

</body>
</html>
