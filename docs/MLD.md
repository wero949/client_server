# Modèle logique de données (MLD)

Clés primaires soulignées → **PK**, clés étrangères → *#*. Schéma entité-association : `schema.png` (source `schema.mmd`).

```
moto(id PK, immatriculation UNIQUE, modele)
livreur(id PK, nom, prenom)
depot(id PK, nom UNIQUE)
zone(id PK, nom UNIQUE)
distance(#depot_id PK, #zone_id PK, distance_km)                    -- aller ; retour supposé identique
affectation(id PK, jour, #moto_id, #livreur_id,
            UNIQUE(jour, moto_id), UNIQUE(jour, livreur_id))         -- 1 moto = 1 livreur par jour
tournee(id PK, #affectation_id, #depot_id, #zone_id, debut, fin, recette, carburant,
        CHECK(fin > debut), FK(depot_id, zone_id) -> distance)
panne(id PK, #moto_id, date_debut, date_fin, motif, CHECK(date_fin >= date_debut))
taux_salaire(date_effet PK, taux_haut, taux_bas)                     -- historisé
versement_minimum(#moto_id PK, date_effet PK, montant)               -- historisé
```

## Règles de gestion
1. Une tournée = un ALLER dépôt → zone puis le RETOUR au dépôt ; km effectués = 2 × `distance_km`.
2. Un livreur peut changer de moto d'un jour à l'autre, jamais en cours de journée/tournée (`affectation`).
3. Une moto ne peut pas rouler un jour où elle est en panne ; deux tournées d'une même moto ne se chevauchent pas.
4. Bénéfice = recette − carburant.
5. Versement du jour = somme des recettes de la moto ce jour-là.
6. Salaire = `taux_haut` (25 %) × versement si versement ≥ minimum de la moto, sinon `taux_bas` (8 %) × versement.
7. Taux et minimums sont historisés (date d'effet) : modifier = ajouter une ligne, les salaires passés ne changent pas.
8. Taux de pannes mensuel = jours de panne du mois / 25 jours de travail.
