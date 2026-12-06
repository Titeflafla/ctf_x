# Fiche complète du jeu

## Titre
**DECODE // Cube mutant : le premier écho**

## Pitch
Deux écritures de `DECODE` transportent un paquet JSON. Le paquet décrit un cube de 12 cellules, trois clefs d'axes, une clef globale et quatre témoins. Le joueur doit retirer la couche DECODE, reconstruire le cube et prouver le pattern. Sortie finale : `Hello World!`.

## Grammaire
```text
1DE.CO.DE0       = 0
1.D.E.C.O.D.E.0  = 1
```
En génération mutante impaire, le miroir inverse les valeurs.

## Objectifs pédagogiques
- distinguer encodage, permutation, intégrité et chiffrement ;
- décoder une représentation binaire personnalisée ;
- lire un JSON et suivre une chaîne de validation ;
- comprendre une mutation déterministe et réversible.

## Déroulement
1. Extraire les deux tokens et reconstruire les octets.
2. Parser le JSON et vérifier `packet_proof`.
3. Reconstituer le cube `3 x 2 x 2`.
4. Vérifier X, Y, Z avec `key_1`, `key_2`, `key_3`.
5. Recalculer `key_4` avec les sous-métadonnées.
6. Reproduire la route du cube.
7. Vérifier `d5a`, `d5b`, `d5c`, `d5d`.
8. Afficher `Hello World!`.

## Indices progressifs
1. Il n'existe que deux motifs complets.
2. Pense binaire, puis octets.
3. La bonne lecture produit du JSON valide.
4. La route dépend de `key4`.
5. Les quatre `d5` sont des témoins, pas le message.

## Conditions de victoire
Toutes les preuves correspondent et la sortie UTF-8 vaut exactement `Hello World!`.

## Variantes
- Découverte : fournir la grammaire.
- Standard : fournir uniquement `dist/challenge.txt`.
- Mutante : `--mutant --generation 7`.
- Atelier : remplacer le message par une autre chaîne de 12 octets.

## Note
C'est un jeu pédagogique, pas un chiffrement destiné à protéger de vraies données sensibles.
