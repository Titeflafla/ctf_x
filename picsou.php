<?php
declare(strict_types=1);

/**
 * ============================================================
 *  PICSOU CIPHER  —  chiffrement fun de la série DECODE
 * ============================================================
 *  Graine : [(coffre)PICSOU(des pieces) (MoneyBin)I/O 10]
 *
 *  Grammaire (héritée de DECODE, 6 lettres comme PICSOU !) :
 *    - Bit 0 = atome miroir parfait   : `1PI.CO.PI0`   (10 car., [PI][CO][PI])
 *    - Bit 1 = atome quinconce cassé  : `1.P.I.C.S.O.U.0` (15 car., clin d'œil FLAG {})
 *    - Les atomes se soudent par leur jonction `01`.
 *    - Alphabet `PICSOU01`.
 *
 *  Cycle de clé (le truc de la maison) :
 *    A        = ASCII de "PICSOU"
 *    B        = miroir(A)
 *    M        = A ^ B
 *    TRUE_KEY = NAND(M, M) = NON(M)      // la porte universelle comme inverseur
 *    OUTPUT   = message XOR TRUE_KEY répété
 *
 *  Signature du miroir (vérifiée) : M = 050610100605 et TRUE_KEY = faf9efeff9fa
 *  sont des palindromes d'octets — même physique que 0x3773 (ctf_03) et 81…81
 *  (ctf email). B miroir de A => M symétrique => le NON préserve la symétrie.
 *
 *  Fausse piste (règle d'or : un flip par énigme, annoncé) :
 *    Le joueur qui lit la piste SANS la retourner quand la somme des bits est
 *    impaire tombe sur le faux fil. Et s'il regarde le miroir trop longtemps,
 *    il trouve le taunt : OUTPUT2 = NON("coffre_vide!") = 9c9099998d9aa089969b9ade
 *    (le miroir qui se regarde trop longtemps s'éteint).
 *
 *  Usage CLI :
 *    php picsou.php seal <fichier>   # md5 + longueur AVANT tout débat
 *    php picsou.php demo             # trame + chiffrement + faux fil + taunt
 * ============================================================
 */

const ATOME_0 = '1PI.CO.PI0';        // bit 0, miroir parfait
const ATOME_1 = '1.P.I.C.S.O.U.0';   // bit 1, quinconce cassé
const CLE      = 'PICSOU';
const TAUNT    = 'coffre_vide!';

/** Encode un octet en atomes Picsou (bits MSB en premier). */
function octet_vers_atomes(int $octet): string {
    $trame = '';
    for ($i = 7; $i >= 0; $i--) {
        $trame .= (($octet >> $i) & 1) ? ATOME_1 : ATOME_0;
    }
    return $trame;
}

/** Décode une trame d'atomes en octets. Lève une exception si atome inconnu. */
function atomes_vers_octets(string $trame): array {
    $octets = [];
    $i = 0;
    $n = strlen($trame);
    $tampon = 0;
    $pleins = 0;
    while ($i < $n) {
        if (substr($trame, $i, strlen(ATOME_1)) === ATOME_1) { $bit = 1; $i += strlen(ATOME_1); }
        elseif (substr($trame, $i, strlen(ATOME_0)) === ATOME_0) { $bit = 0; $i += strlen(ATOME_0); }
        else {
            throw new RuntimeException("atome invalide à l'offset $i : " . substr($trame, $i, 15));
        }
        $tampon = ($tampon << 1) | $bit;
        if (++$pleins === 8) { $octets[] = $tampon; $tampon = 0; $pleins = 0; }
    }
    if ($pleins !== 0) {
        throw new RuntimeException("trame incomplète : $pleins bit(s) orphelin(s)");
    }
    return $octets;
}

/** XOR cyclique d'une suite d'octets avec une clé répétée. */
function xor_cyclique(array $donnees, array $cle): array {
    $out = [];
    foreach ($donnees as $i => $octet) {
        $out[] = $octet ^ $cle[$i % count($cle)];
    }
    return $out;
}

/** Le miroir : renverse la suite d'octets. */
function miroir(array $octets): array {
    return array_reverse($octets);
}

/** Dériver TRUE_KEY façon DECODE : NAND(miroir(A), miroir(A)) = NON(miroir(A)). */
function deriver_cle(string $mot): array {
    $A = array_map('ord', str_split($mot));
    $rev = array_reverse($A);
    $M = [];
    foreach ($A as $i => $a) { $M[] = $a ^ $rev[$i]; }
    return array_map(fn($m) => ~$m & 0xFF, $M);   // NAND(M,M) = NON(M)
}

function vers_hex(array $octets): string {
    return implode('', array_map(fn($b) => sprintf('%02x', $b), $octets));
}

/** Chiffre une chaîne : trame d'atomes + OUTPUT scellé en hex. */
function picsou_chiffrer(string $message): array {
    $cle = deriver_cle(CLE);
    $trame = '';
    foreach (str_split($message) as $car) { $trame .= octet_vers_atomes(ord($car)); }
    $bits = 0;
    foreach (str_split($message) as $car) {
        for ($i = 7; $i >= 0; $i--) { $bits += (ord($car) >> $i) & 1; }   // somme des 1 de la piste binaire
    }
    $piste = array_map('ord', str_split($message));
    $output = xor_cyclique($piste, $cle);
    return [
        'trame'       => $trame,
        'somme_des_1' => $bits,                       // paire = direct, impaire = miroir de la piste
        'output_hex'  => vers_hex($output),
        'faux_fil'    => vers_hex(miroir($output)),   // le joueur qui oublie le flip
    ];
}

/** Déchiffre un OUTPUT hex avec la clé Picsou. */
function picsou_dechiffrer(string $output_hex): string {
    $cle = deriver_cle(CLE);
    $octets = [];
    foreach (str_split($output_hex, 2) as $p) { $octets[] = hexdec($p); }
    return implode('', array_map('chr', xor_cyclique($octets, $cle)));
}

/** Protocole de la série : sceller md5 + longueur AVANT tout débat. */
function sceller(string $fichier): string {
    $contenu = file_get_contents($fichier);
    if ($contenu === false) { throw new RuntimeException("fichier illisible : $fichier"); }
    return sprintf("longueur %d octets, md5 %s", strlen($contenu), md5($contenu));
}

// ------------------------------------------------------------
//  Mode CLI
// ------------------------------------------------------------
if (PHP_SAPI === 'cli' && isset($argv[1])) {
    switch ($argv[1]) {
        case 'seal':
            echo sceller($argv[2] ?? 'php://stdin'), "\n";
            break;

        case 'demo':
        default:
            $A = array_map('ord', str_split(CLE));
            $B = array_reverse($A);
            echo "== PICSOU CIPHER ==\n";
            echo "Graine   : [(coffre)PICSOU(des pieces) (MoneyBin)I/O 10]\n";
            echo "Atome 0  : " . ATOME_0 . "  (miroir [PI][CO][PI])\n";
            echo "Atome 1  : " . ATOME_1 . "  (quinconce)\n";
            echo "A        : " . vers_hex($A) . "\n";
            echo "M = A^B  : " . vers_hex(array_map(fn($a, $b) => $a ^ $b, $A, $B)) . "\n";
            echo "TRUE_KEY : " . vers_hex(deriver_cle(CLE)) . "  (palindrome d'octets, signature du miroir)\n\n";

            $r = picsou_chiffrer('picsou!');
            echo "Message  : picsou!\n";
            echo "Trame    : {$r['trame']}\n";
            $parite = $r['somme_des_1'] % 2 === 0 ? 'paire => lecture directe' : 'impaire => miroir de la piste';
            echo "Somme 1  : {$r['somme_des_1']} ($parite)\n";
            echo "OUTPUT   : {$r['output_hex']}\n";
            echo "Déchiffré: " . picsou_dechiffrer($r['output_hex']) . "\n";
            echo "Faux fil : {$r['faux_fil']}  (lecture sans retourner la piste)\n\n";

            $taunt = array_map(fn($c) => ~ord($c) & 0xFF, str_split(TAUNT));
            echo "Taunt    : " . TAUNT . " chiffré clé pleine = " . vers_hex($taunt) . "\n";
            echo "         : le miroir qui se regarde trop longtemps s'éteint :=)\n";
    }
}