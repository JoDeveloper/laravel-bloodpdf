<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1978 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l0 + 456);
$l1 = $t0;
$t1 = !__ltu64(1, $l1);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 448);
$l2 = $t2;
$l1 = __add64($l1, -1);
$t3 = __loadI32((($l2 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t3;
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l0 + 456);
$t6 = !__ltu64($l1, $t5);
if ($t6) { break 1; }
__storeI64($l0 + 456, $l1);
} while (false);
do {
do {
$t7 = __loadI64($l0 + 312);
$t8 = !__ltu64($l3, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 304);
$l3 = ($t9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t10 = __loadI328U($l3 + 27);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
$t12 = __loadI32($l0 + 520);
$l2 = $t12;
$t13 = ($l2 === 0);
if ($t13) { break 2; }
__storeI32($l0 + 520, ($l2 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
F41::run(1922018177, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = __loadI3216U($l3 + 24);
$l3 = $t14;
$t15 = __loadI3216U($l0 + 546);
$t16 = ($l3 !== $t15);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 524);
$l2 = $t17;
$t18 = ($l2 === 0);
if ($t18) { break 1; }
__storeI32($l0 + 524, ($l2 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
$t19 = __loadI3216U($l0 + 548);
$t20 = ($l3 !== $t19);
if ($t20) { break 1; }
$t21 = __loadI32($l0 + 528);
$l3 = $t21;
$t22 = ($l3 === 0);
if ($t22) { break 1; }
__storeI32($l0 + 528, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
}
}
