<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1531 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F143::run(($l12 + 112) & 0xFFFFFFFF, $l0, $l9);
F144::run(($l12 + 80) & 0xFFFFFFFF, $l0);
F551::run(($l12 + 48) & 0xFFFFFFFF, $l0, $l9);
if ((((namespace\__loadI328U($l0 + 3076)) !== 1))) { goto B12; }
$l13 = (namespace\__loadF64($l0 + 2880));
$l14 = (namespace\__loadF64($l0 + 2896));
goto B11;
B12:
namespace\__storeI64($l0 + 2896, 0);
namespace\__storeF64($l0 + 2880, $l10);
$l14 = 0.0;
$l13 = $l10;
B11:
$t4 = namespace\__loadF64($l12 + 56);
$t5 = namespace\__loadF64($l12 + 88);
$t6 = namespace\__loadF64($l12 + 120);
$l15 = ($t4 + $t5) + $t6;
$t7 = namespace\__loadF64($l12 + 72);
$t8 = namespace\__loadF64($l12 + 104);
$t9 = namespace\__loadF64($l12 + 136);
$l16 = ($t7 + $t8) + $t9;
$l11 = $l11 & 1;
F1532::run(($l12 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7, $l8, ($l11) ? $l15 : $l16, ($l11) ? $l16 : $l15, $l10, $l13 + ($l9 * (namespace\__fdiv($l14, (100.0)))));
$l11 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B38; }
namespace\f85((namespace\__loadI6432U($l11)));
B38:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l12 + 40)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l12 + 32)));
namespace\__storeI64($l11, (namespace\__loadI64($l12 + 24)));
F1533::run($l12, $l5, $l6, $l7, $l8);
$t16 = namespace\__loadI32($l0 + 2096);
$t17 = namespace\__loadI64($l0 + 2104);
$t18 = namespace\__loadI64($l0 + 2112);
F1081::run($t16, $t17, $t18);
namespace\__storeI328($l0 + 3077, 0);
namespace\__storeI64($l0 + 2112, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l0 + 2104, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l0 + 2096, (namespace\__loadI64($l12)));
$__bloodpdfEngineG0 = ($l12 + 144) & 0xFFFFFFFF;
}
}
