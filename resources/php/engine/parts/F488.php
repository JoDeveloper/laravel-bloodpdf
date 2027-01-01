<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F488 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI32($l2 + 120));
if ((((namespace\__loadI328U($l2 + 132)) !== 1))) { goto B8; }
$t3 = namespace\__loadI64($l0 + 1624);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B6; }
$t5 = namespace\__loadI32($l2 + 124);
$t7 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t8 = namespace\__loadI328U($l2 + 133);
$t9 = namespace\__loadF64($l2 + 88);
$t10 = namespace\__loadF64($l2 + 96);
$t11 = namespace\__loadF64($l2 + 104);
$t12 = namespace\__loadF64($l2 + 112);
F1111::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $t5, $t7, ($l2 + 64) & 0xFFFFFFFF, ($l0 + 3024) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l3, $t8, $t9, $t10, $t11, $t12);
goto B7;
B8:
$t13 = namespace\__loadI328U($l2 + 133);
$t14 = namespace\__loadF64($l2 + 88);
$t15 = namespace\__loadF64($l2 + 96);
$t16 = namespace\__loadF64($l2 + 104);
$t17 = namespace\__loadF64($l2 + 112);
F1112::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5, ($l0 + 3024) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 1298688, 0, $l3, $t13, $t14, $t15, $t16, $t17);
B7:
namespace\f113(($l0 + 3152) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
B6:
namespace\f48(140611674, 9);
namespace\__trap();
}
}
