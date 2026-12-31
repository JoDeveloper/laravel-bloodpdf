<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1117 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = __loadI328U($l0 + 3297);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
__storeI328($l0 + 3297, 1);
$l2 = ($l0 + 2312) & 0xFFFFFFFF;
$l3 = ($l0 + 1360) & 0xFFFFFFFF;
$l4 = ($l1 + 80) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 1512);
$l5 = $t2;
$l6 = 26;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === $l8);
if ($t3) { break 2; }
$t4 = __loadI64($l0 + 1512);
$t5 = !__ltu64($l8, $t4);
if ($t5) { break 3; }
do {
$t6 = __loadI32($l0 + 1504);
$t7 = __loadI328U((($t6 + $l6) & 0xFFFFFFFF));
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
__storeI64($l1 + 40, 0);
__storeI64($l1 + 32, 2);
__storeI32($l1 + 28, 0);
__storeI32($l1 + 24, 271830);
F157::run(($l1 + 72) & 0xFFFFFFFF, $l3, $l7, ($l1 + 24) & 0xFFFFFFFF);
$t9 = __loadI328U($l1 + 72);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 16);
__storeI64($l1 + 120, $t11);
$t12 = __loadI64($l4 + 8);
__storeI64($l1 + 112, $t12);
$t13 = __loadI64($l4);
__storeI64($l1 + 104, $t13);
F59::run($l1, ($l1 + 104) & 0xFFFFFFFF);
$t14 = __loadI64($l1 + 16);
$l9 = $t14;
$t15 = __loadI64($l1 + 8);
$l10 = $t15;
$t16 = __loadI32($l1 + 4);
$l11 = $t16;
$t17 = __loadI32($l1);
$l12 = $t17;
do {
$t18 = __loadI64($l1 + 120);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l1 + 104) & 0xFFFFFFFF);
} while (false);
__storeI32($l1 + 52, $l11);
__storeI32($l1 + 48, $l12);
__storeI64($l1 + 64, $l9);
__storeI64($l1 + 56, $l10);
do {
do {
$t20 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) === 0);
if ($t20) { break 1; }
$t21 = F872::run($l2, ($l1 + 48) & 0xFFFFFFFF);
$t22 = $t21 & 1;
if ($t22) { break 2; }
F403::run($l2, $l12, $l11, $l10, $l9, $l7);
break 3;
} while (false);
$t23 = ($l9 < 1);
if ($t23) { break 2; }
F61::run(($l1 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t24 = ($l9 < 1);
if ($t24) { break 1; }
F61::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, 1);
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 128) & 0xFFFFFFFF;
return;
} while (false);
F41::run(565689463, 23);
throw new \RuntimeException('wasm trap: unreachable');
}
}
