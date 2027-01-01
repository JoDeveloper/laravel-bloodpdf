<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1478 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadF64($l5 + 24));
$l14 = (namespace\__loadF64($l5 + 8));
$l15 = (namespace\__loadF64($l6 + 24));
$l16 = (namespace\__loadF64($l6 + 8));
$l17 = (($l13 + $l14) + $l15) + $l16;
if (((($l9 & 255) !== 1))) { goto B20; }
$l13 = 0.0;
$l7 = $l10 - $l17;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B24; }
$l13 = $l7;
if ((($l7 != (0.0)))) { goto B24; }
$l13 = 0.0;
B24:
$l17 = $l17 + $l13;
goto B19;
B20:
$l18 = (namespace\__loadI328U((($l4 + 1632) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l4 + 1680) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64($l11 + 8));
$l21 = (namespace\__loadF64($l11 + 24));
F1631::run(($l12 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l4 + 1448) & 0xFFFFFFFF, $l7, $l14, $l13, $l16, $l15, $l20, $l21);
if ((((namespace\__loadI64($l12 + 16)) !== 1))) { goto B46; }
$t13 = namespace\__loadI64($l12 + 24);
$l10 = \unpack('e', \pack('q', $t13))[1];
goto B45;
B46:
$l22 = (namespace\__loadF64($l4 + 2928));
if (((((int)(($l22 > (0.001)))) === 0))) { goto B54; }
namespace\f569($l12, ($l4 + 1472) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l12)) !== 1))) { goto B54; }
$t18 = namespace\__loadI64($l12 + 8);
$l10 = (F1719::run($l4, \unpack('e', \pack('q', $t18))[1], $l8, $l5, $l6));
goto B45;
B54:
$l10 = 0.0;
$l23 = (($l7 - (($l19 & 255) ? $l21 : (0.0))) - (($l18 & 255) ? $l20 : (0.0))) - $l17;
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B69; }
$l10 = $l23;
if ((($l23 != (0.0)))) { goto B69; }
$l10 = 0.0;
B69:
if (((((int)(($l22 > (0.001)))) === 0))) { goto B45; }
if (((namespace\__loadI328U((($l4 + 1488) & 0xFFFFFFFF))))) { goto B45; }
F1036::run(($l12 + 32) & 0xFFFFFFFF, $l4, $l7, $l8, $l5, $l6);
$l5 = (namespace\__loadI328U($l12 + 32));
if ((((namespace\__loadI328U($l12 + 48)) !== 1))) { goto B86; }
$l8 = (namespace\__loadF64($l12 + 56));
if ((($l10 < $l8))) { goto B86; }
if ((($l8 != $l8))) { goto B86; }
if ((($l10 == $l8))) { goto B96; }
$l10 = $l8;
goto B86;
B96:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B86:
if (((($l5 & 255) !== 1))) { goto B45; }
$l8 = (namespace\__loadF64($l12 + 40));
if ((($l10 > $l8))) { goto B45; }
if ((($l8 != $l8))) { goto B45; }
if ((($l10 == $l8))) { goto B112; }
$l10 = $l8;
goto B45;
B112:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B45:
$l13 = (F1531::run($l1, $l2, $l3, $l4, $l10, $l7, $l14, $l13, $l16, $l15, $l20, $l21));
$l17 = $l17 + $l13;
if (($l9 & 255)) { goto B19; }
F572::run((int)((($l19 & 255) === 0)), (int)((($l18 & 255) === 0)), $l7, $l17, $l11);
B19:
namespace\__storeF64($l0 + 8, $l17);
namespace\__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
