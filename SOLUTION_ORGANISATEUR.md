# Solution organisateur

1. Décoder les tokens DECODE en bits.
2. Regrouper les bits par octets et parser le JSON.
3. Vérifier l'empreinte du paquet.
4. Recalculer `key_4` depuis les sous-clefs et `submeta`.
5. Recalculer la route déterministe du cube.
6. Réaffecter les octets à leurs coordonnées.
7. Recalculer les clefs X, Y et Z.
8. Lire les cellules dans l'ordre naturel.
9. Recalculer les quatre témoins.
10. Afficher `Hello World!`.

Commande :
```bash
cd src
python3 solve_challenge.py
```
