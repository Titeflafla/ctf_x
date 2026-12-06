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
