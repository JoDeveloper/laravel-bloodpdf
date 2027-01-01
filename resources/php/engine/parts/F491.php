<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F491 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l2 + 120);
$l5 = $t0;
do {
do {
do {
$t1 = __loadI328U($l2 + 132);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 1624);
$t4 = !__ltu64($l5, $t3);
if ($t4) { break 3; }
$t5 = __loadI32($l2 + 124);
$t6 = __loadI32($l0 + 1616);
$t7 = __loadI32((((($t6 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t8 = __loadI328U($l2 + 133);
$t9 = __loadF64($l2 + 88);
$t10 = __loadF64($l2 + 96);
$t11 = __loadF64($l2 + 104);
$t12 = __loadF64($l2 + 112);
F1064::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $t5, $t7, ($l2 + 64) & 0xFFFFFFFF, ($l0 + 3024) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l3, $t8, $t9, $t10, $t11, $t12);
break 2;
} while (false);
$t13 = __loadI328U($l2 + 133);
$t14 = __loadF64($l2 + 88);
$t15 = __loadF64($l2 + 96);
$t16 = __loadF64($l2 + 104);
$t17 = __loadF64($l2 + 112);
F1065::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5, ($l0 + 3024) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 1298368, 0, $l3, $t13, $t14, $t15, $t16, $t17);
} while (false);
F114::run(($l0 + 3152) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(140611674, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
