<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1578 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F142::run(($l4 + 80) & 0xFFFFFFFF, $l2, 0.0);
F143::run(($l4 + 48) & 0xFFFFFFFF, $l2);
F510::run(($l4 + 8) & 0xFFFFFFFF, $l2, 0.0);
$t0 = __loadF64($l4 + 104);
$l5 = $t0;
$t1 = __loadF64($l4 + 88);
$l6 = $t1;
$t2 = __loadF64($l4 + 72);
$l7 = $t2;
$t3 = __loadF64($l4 + 56);
$l8 = $t3;
$t4 = __loadF64($l4 + 32);
$t5 = F152::run(0.0, $t4);
$t6 = __loadF64($l4 + 16);
$t7 = F152::run(0.0, $t6);
$l9 = (((($l5 + $l6) + $l7) + $l8) + $t5) + $t7;
do {
do {
$t8 = __loadI328U($l2 + 1464);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI328U((($l2 + 3037) & 0xFFFFFFFF));
$t11 = __loadF64($l2 + 1448);
$t12 = F512::run($t10, $t11, $l6, $l5, $l8, $l7);
$l9 = $l9 + $t12;
$l5 = $l9;
break 2;
} while (false);
F1501::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l3, $l2);
$t13 = __loadF64($l4 + 16);
$l5 = $l9 + $t13;
$t14 = __loadF64($l4 + 8);
$l9 = $l9 + $t14;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l9);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
