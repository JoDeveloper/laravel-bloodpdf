<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1672 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($l4 & 255)) { goto B15; }
F884::run($l0, $l1, $l2, $l3);
goto B14;
B15:
$t1 = namespace\__loadI328U($l1 + 3);
$l6 = namespace\__fdiv(((float)$t1), (255.0));
$t2 = namespace\__loadI328U($l2 + 3);
$l7 = namespace\__fdiv(((float)$t2), (255.0));
$l8 = $l6 + ($l3 * ($l7 - $l6));
if (((((int)(($l8 <= (1.0E-6)))) === 0))) { goto B21; }
namespace\__storeI32($l0, 0);
goto B14;
B21:
$t4 = namespace\__loadI328U($l1);
$l9 = (F1658::run(namespace\__fdiv(((float)$t4), (255.0))));
$t6 = namespace\__loadI328U($l1 + 1);
$l10 = (F1658::run(namespace\__fdiv(((float)$t6), (255.0))));
$t8 = namespace\__loadI328U($l1 + 2);
$l11 = (F1658::run(namespace\__fdiv(((float)$t8), (255.0))));
$t10 = namespace\__loadI328U($l2);
$l12 = (F1658::run(namespace\__fdiv(((float)$t10), (255.0))));
$t12 = namespace\__loadI328U($l2 + 1);
$l13 = (F1658::run(namespace\__fdiv(((float)$t12), (255.0))));
$t14 = namespace\__loadI328U($l2 + 2);
$l14 = (F1658::run(namespace\__fdiv(((float)$t14), (255.0))));
$l2 = $l4 & 255;
if ((($l2 === 1))) { goto B51; }
F1660::run(($l5 + 56) & 0xFFFFFFFF, $l9, $l10, $l11);
$l9 = (namespace\__loadF64($l5 + 72));
$l10 = (namespace\__loadF64($l5 + 64));
F1660::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l13, $l14);
$t19 = namespace\__loadF64($l5 + 56);
$l11 = $l6 * $t19;
$t20 = namespace\__loadF64($l5 + 32);
$l13 = namespace\__fdiv(($l11 + ($l3 * (($l7 * $t20) - $l11))), $l8);
$l11 = (namespace\__loadF64($l5 + 48));
$l12 = (namespace\__loadF64($l5 + 40));
if ((($l2 !== 3))) { goto B70; }
$l14 = (F911::run($l10, $l9));
$l15 = (F911::run($l12, $l11));
$l10 = (F1675::run($l9, $l10));
$l9 = (F22::run(((F1675::run($l11, $l12)) - $l10) + (3.141592653589793), 6.283185307179586));
if (((((int)(($l9 < (0.0)))) === 0))) { goto B79; }
$l9 = $l9 + (6.283185307179586);
if ((($l9 != (6.283185307179586)))) { goto B79; }
$l9 = 0.0;
B79:
$l9 = $l10 + ($l3 * ($l9 + (-3.141592653589793)));
$l10 = (F218::run($l9));
$l6 = $l6 * $l14;
$l3 = namespace\__fdiv(($l6 + ($l3 * (($l7 * $l15) - $l6))), $l8);
$t32 = F219::run($l9);
$l9 = $l3 * $t32;
$l3 = $l10 * $l3;
goto B69;
B70:
$l9 = $l6 * $l9;
$l9 = namespace\__fdiv(($l9 + ($l3 * (($l7 * $l11) - $l9))), $l8);
$l6 = $l6 * $l10;
$l3 = namespace\__fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
B69:
F1662::run(($l5 + 8) & 0xFFFFFFFF, $l13, $l3, $l9);
$l11 = (namespace\__loadF64($l5 + 24));
$l10 = (namespace\__loadF64($l5 + 16));
$l3 = (namespace\__loadF64($l5 + 8));
goto B50;
B51:
$l11 = $l6 * $l11;
$l11 = namespace\__fdiv(($l11 + ($l3 * (($l7 * $l14) - $l11))), $l8);
$l10 = $l6 * $l10;
$l10 = namespace\__fdiv(($l10 + ($l3 * (($l7 * $l13) - $l10))), $l8);
$l6 = $l6 * $l9;
$l3 = namespace\__fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
B50:
$l2 = (F1676::run((F1663::run($l3)) * (255.0)));
$l1 = (F1676::run((F1663::run($l10)) * (255.0)));
$l4 = (F1676::run((F1663::run($l11)) * (255.0)));
namespace\__storeI328($l0 + 3, (F1676::run($l8 * (255.0))));
namespace\__storeI328($l0 + 2, $l4);
namespace\__storeI328($l0 + 1, $l1);
namespace\__storeI328($l0, $l2);
B14:
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
