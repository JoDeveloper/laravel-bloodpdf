<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F437 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64($l1 + 88);
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
F285::run(($l2 + 8) & 0xFFFFFFFF, 32, $l6, 3209860323);
$t2 = __loadI32($l2 + 8);
$l5 = $t2;
$t3 = __loadI64($l2 + 16);
$l4 = $t3;
} while (false);
__storeI64($l2 + 72, $l4);
__storeI64($l2 + 64, 0);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, $l5);
$l7 = 0;
$l4 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l4);
if ($t4) { break 2; }
$t5 = __loadI64($l1 + 112);
$t6 = !__ltu64($l4, $t5);
if ($t6) { break 3; }
$t7 = __loadI32($l1 + 104);
$t8 = __loadI32((($t7 + $l7) & 0xFFFFFFFF));
$l8 = $t8;
$t9 = __loadI32($l1 + 80);
$l5 = ($t9 + $l3) & 0xFFFFFFFF;
$t10 = __loadI64($l5 + 16);
$l9 = $t10;
__storeI64($l2 + 40, $l9);
$t11 = __loadI64($l5 + 8);
__storeI64($l2 + 32, $t11);
$t12 = __loadI64($l5);
__storeI64($l2 + 24, $t12);
do {
do {
$t13 = ($l9 > 0);
if ($t13) { break 1; }
$t14 = ($l9 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 48, $l8);
$t15 = F68::run(($l2 + 56) & 0xFFFFFFFF, 32, 2263002861);
$l5 = $t15;
$t16 = __loadI64($l2 + 48);
__storeI64($l5 + 24, $t16);
$t17 = __loadI64($l2 + 40);
__storeI64($l5 + 16, $t17);
$t18 = __loadI64($l2 + 32);
__storeI64($l5 + 8, $t18);
$t19 = __loadI64($l2 + 24);
__storeI64($l5, $t19);
$l4 = __add64($l4, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t20 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t20);
$t21 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t21);
$t22 = __loadI64($l2 + 56);
__storeI64($l0, $t22);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1690315253, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
