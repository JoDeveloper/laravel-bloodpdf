<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1638 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineG0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l13 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F1629::run(($l13 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, 0, 1);
$l14 = 0.0;
F143::run(($l13 + 40) & 0xFFFFFFFF, $l4, 0.0);
F551::run(($l13 + 8) & 0xFFFFFFFF, $l4, 0.0);
$t0 = namespace\__loadF64($l13 + 64);
$t1 = namespace\__loadF64($l13 + 48);
$l15 = ($t0 + $t1) + $l10;
$l16 = 0.0;
$l17 = (namespace\__loadF64($l13 + 32));
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B18; }
$l16 = $l17;
if ((($l17 != (0.0)))) { goto B18; }
$l16 = 0.0;
B18:
$l17 = $l15 + $l9;
$l15 = (namespace\__loadF64($l13 + 16));
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B29; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B29; }
$l14 = 0.0;
B29:
$l15 = 0.0;
$t8 = namespace\__loadF64($l13 + 72);
$l16 = $l16 + $l14;
$l14 = ($t8 - $l17) - $l16;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B40; }
$l15 = $l14;
if ((($l14 != (0.0)))) { goto B40; }
$l15 = 0.0;
B40:
$l14 = $l15;
$l17 = ((namespace\__loadF64($l13 + 80)) - $l17) - $l16;
if ((($l15 > $l17))) { goto B52; }
$l14 = $l15;
if ((($l17 != $l17))) { goto B52; }
if ((($l15 == $l17))) { goto B60; }
$l14 = $l17;
goto B52;
B60:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B52:
$l18 = 0;
$l19 = 0;
$t16 = ((namespace\__loadI328U($l5 + 16)) + 4294967291) & 0xFFFFFFFF;
if ($t16 === 0) { goto B72; } elseif ($t16 === 1) { goto B76; } elseif ($t16 === 2) { goto B75; } elseif ($t16 === 3) { goto B74; } else { goto B70; }
B76:
$l19 = \unpack('q', \pack('e', $l14))[1];
goto B71;
B75:
$l17 = 0.0;
$t17 = namespace\__loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t18 = namespace\__loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l16 = (($l6 - (($t17) ? $l12 : (0.0))) - (($t18) ? $l11 : (0.0))) - ($l9 + ($l10 + ($l8 + $l7)));
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B85; }
$l17 = $l16;
if ((($l16 != (0.0)))) { goto B85; }
$l17 = 0.0;
B85:
if ((($l15 > $l17))) { goto B96; }
if ((($l15 == $l17))) { goto B99; }
$l15 = $l17;
goto B96;
B99:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B96:
if ((($l15 < $l14))) { goto B72; }
if ((($l14 != $l14))) { goto B72; }
if ((($l15 != $l14))) { goto B73; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B72;
B74:
$t26 = namespace\__loadI328U((($l4 + 3037) & 0xFFFFFFFF));
$t27 = namespace\__loadF64($l5);
$t28 = namespace\__loadF64($l5 + 8);
$l17 = (F553::run($t26, $t27 + ($l6 * (namespace\__fdiv($t28, (100.0)))), $l7, $l8, $l9, $l10));
if ((($l15 > $l17))) { goto B116; }
if ((($l17 != $l17))) { goto B116; }
if ((($l15 == $l17))) { goto B126; }
$l15 = $l17;
goto B116;
B126:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B116:
if ((($l15 < $l14))) { goto B72; }
if ((($l14 != $l14))) { goto B72; }
if ((($l15 != $l14))) { goto B73; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B72;
B73:
$l15 = $l14;
B72:
$l19 = \unpack('q', \pack('e', $l15))[1];
B71:
$l18 = 1;
B70:
namespace\__storeI64($l0 + 8, $l19);
namespace\__storeI64($l0, $l18);
$__bloodpdfEngineG0 = ($l13 + 112) & 0xFFFFFFFF;
}
}
