<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1618 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0.0;
F142::run(($l4 + 80) & 0xFFFFFFFF, $l2, 0.0);
F143::run(($l4 + 48) & 0xFFFFFFFF, $l2);
F507::run(($l4 + 8) & 0xFFFFFFFF, $l2, 0.0);
$l6 = (namespace\__loadF64($l4 + 104));
$l7 = (namespace\__loadF64($l4 + 88));
$l8 = (namespace\__loadF64($l4 + 72));
$l9 = (namespace\__loadF64($l4 + 56));
$l10 = (($l6 + $l7) + $l8) + $l9;
$l11 = 0.0;
$l12 = (namespace\__loadF64($l4 + 32));
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B25; }
$l11 = $l12;
if ((($l12 != (0.0)))) { goto B25; }
$l11 = 0.0;
B25:
$l11 = $l10 + $l11;
$l10 = (namespace\__loadF64($l4 + 16));
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B36; }
$l5 = $l10;
if ((($l10 != (0.0)))) { goto B36; }
$l5 = 0.0;
B36:
$l5 = $l11 + $l5;
if ((((namespace\__loadI328U($l2 + 1464)) !== 1))) { goto B48; }
$t12 = namespace\__loadI328U((($l2 + 3037) & 0xFFFFFFFF));
$t13 = namespace\__loadF64($l2 + 1448);
$t14 = F509::run($t12, $t13, $l7, $l6, $l9, $l8);
$l5 = $l5 + $t14;
$l11 = $l5;
goto B47;
B48:
F1541::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l3, $l2);
$t15 = namespace\__loadF64($l4 + 16);
$l11 = $l5 + $t15;
$t16 = namespace\__loadF64($l4 + 8);
$l5 = $l5 + $t16;
B47:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeF64($l0, $l5);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
