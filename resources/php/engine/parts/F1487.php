<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1487 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F142::run(($l12 + 112) & 0xFFFFFFFF, $l0, $l9);
F143::run(($l12 + 80) & 0xFFFFFFFF, $l0);
F510::run(($l12 + 48) & 0xFFFFFFFF, $l0, $l9);
do {
do {
$t0 = __loadI328U($l0 + 3076);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 2880);
$l13 = $t2;
$t3 = __loadF64($l0 + 2896);
$l14 = $t3;
break 2;
} while (false);
__storeI64($l0 + 2896, 0);
__storeF64($l0 + 2880, $l10);
$l14 = 0.0;
$l13 = $l10;
} while (false);
$t4 = __loadF64($l12 + 56);
$t5 = __loadF64($l12 + 88);
$t6 = __loadF64($l12 + 120);
$l15 = ($t4 + $t5) + $t6;
$t7 = __loadF64($l12 + 72);
$t8 = __loadF64($l12 + 104);
$t9 = __loadF64($l12 + 136);
$l16 = ($t7 + $t8) + $t9;
$l11 = $l11 & 1;
F1488::run(($l12 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7, $l8, ($l11) ? $l15 : $l16, ($l11) ? $l16 : $l15, $l10, $l13 + ($l9 * (__fdiv($l14, (100.0)))));
$l11 = ($l0 + 2048) & 0xFFFFFFFF;
do {
$t10 = __loadI64($l0 + 2064);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI6432U($l11);
F85::run($t12);
} while (false);
$t13 = __loadI64($l12 + 40);
__storeI64($l11 + 16, $t13);
$t14 = __loadI64($l12 + 32);
__storeI64($l11 + 8, $t14);
$t15 = __loadI64($l12 + 24);
__storeI64($l11, $t15);
F1489::run($l12, $l5, $l6, $l7, $l8);
$t16 = __loadI32($l0 + 2096);
$t17 = __loadI64($l0 + 2104);
$t18 = __loadI64($l0 + 2112);
F1024::run($t16, $t17, $t18);
__storeI328($l0 + 3077, 0);
$t19 = __loadI64($l12 + 16);
__storeI64($l0 + 2112, $t19);
$t20 = __loadI64($l12 + 8);
__storeI64($l0 + 2104, $t20);
$t21 = __loadI64($l12);
__storeI64($l0 + 2096, $t21);
$__bloodpdfEngineG0 = ($l12 + 144) & 0xFFFFFFFF;
}
}
