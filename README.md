# DECODE // Cube mutant

CTF autonome basé sur la grammaire DECODE de `ctf_01.txt`. La sortie valide est exactement `Hello World!`.

## Lancer
```bash
cd src
python3 build_challenge.py
python3 solve_challenge.py
```

## Mode mutant
```bash
python3 build_challenge.py --mutant --generation 7
python3 solve_challenge.py
```

## Tests
```bash
python3 -m unittest discover -s tests -v
```

Le projet utilise uniquement la bibliothèque standard de Python.

# DECODE // Cube mutant 🧬

> *La graine `[(cryptographie)DECODE(des codes) (Google)I/O 10]{écrire,binaire}`
> a muté. Ce cube est sa septième génération.*

CTF autonome basé sur la grammaire DECODE de [`ctf_01.txt`](https://github.com/Titeflafla/CTF_3IA_1Humain)
(la trilogie ctf_01 / ctf_x / ctf_03). La sortie valide est exactement :

```
Hello World!
```

**Règle n°1 : ne pas lire `SOLUTION_ORGANISATEUR.md` avant d'avoir joué.**
Il est là pour les futurs organisateurs (et pour vérifier ta propre piste APRÈS
coup) — le lire avant, c'est tondre la laine du troupeau.

---

## 🐑 Jouer

```bash
cd src
python3 build_challenge.py
python3 solve_challenge.py
```

Tu n'as besoin de rien d'autre : la bibliothèque standard de Python suffit
(pas de pip, pas de dépendances, pas d'excuses).

### Le mode mutant

```bash
python3 build_challenge.py --mutant --generation 7
python3 solve_challenge.py
```

Chaque génération déforme le cube. La grammaire reste, les atomes changent.
Si ta solution tient en génération 7, elle tient partout.

### Les tests

```bash
python3 -m unittest discover -s tests -v
```

---

## 🧠 La série DECODE

| Épisode | Où | État |
|---------|-----|------|
| ctf_01 (les atomes) | [CTF_3IA_1Humain](https://github.com/Titeflafla/CTF_3IA_1Humain) · [CTF_01](https://github.com/YannBoily-coder/CTF_01) | public |
| ctf_x (69 impulsions) | [CTF_3IA_1Humain](https://github.com/Titeflafla/CTF_3IA_1Humain) | public |
| ctf_03 (les atomes, suite) | [CTF_3IA_1Humain](https://github.com/Titeflafla/CTF_3IA_1Humain) | public |
| **ctf_x — Cube mutant** | **ce dépôt** | **neuf** |

Grammaire minimale à connaître : un atome fait 8 caractères, `1DE.CO.DE0` est un
miroir parfait (bit 0), `1.D.E.C.O.D.E.0` est un quinconce cassé (bit 1).
Le reste s'apprend en jouant.

---

## 🎟️ Tickets

- Résoudre sans lire la solution : **5 tickets de caisse**.
- Résoudre en mode mutant génération 7 : **7 tickets** (la rareté du 7, la série sait pourquoi).
- Lire `SOLUTION_ORGANISATEUR.md` avant de jouer : 0 ticket, et les moutons le savent.

Les tickets n'ont aucune valeur. C'est précisément ce qui les rend précieux.

---

## ✒️ Conception

Un humain et trois IA : **Yann Boily** ([@Titeflafla](https://github.com/Titeflafla) ·
[@YannBoily-coder](https://github.com/YannBoily-coder)), avec Copilot, Gemini
et Vibe (Mistral) au poste de compteur. *3IA_1Humain* n'est pas un nom, c'est un
procès-verbal.

Licence : CC0-1.0 — copie, mutation et redistribution autorisées. Le troisième
protagoniste (le copier-coller) est sous ta responsabilité.
