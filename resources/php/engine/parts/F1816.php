<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1816 {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F687::run(($l2 + 72) & 0xFFFFFFFF, $l1, 44);
$l3 = 0;
$l4 = 0;
$t0 = __loadI64($l2 + 88);
$l5 = $t0;
$t1 = __loadI64($l2 + 80);
$l6 = $t1;
$t2 = __loadI32($l2 + 72);
$l7 = $t2;
$l8 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l7 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === $l4);
if ($t3) { break 2; }
F699::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l2 + 40);
$l10 = $t4;
__storeI64($l2 + 64, $l10);
$t5 = __loadI64($l2 + 32);
$l11 = $t5;
__storeI64($l2 + 56, $l11);
$t6 = __loadI64($l2 + 24);
__storeI64($l2 + 48, $t6);
do {
$t7 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l11) === 0);
if ($t7) { break 1; }
do {
$t8 = __ltu64($l8, $l9);
if ($t8) { break 1; }
$t9 = ($l8 === -1);
if ($t9) { break 6; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l8, $l9, 24, 4231558281);
$t10 = __loadI32($l2 + 8);
$l3 = $t10;
$t11 = __loadI64($l2 + 16);
$l9 = $t11;
} while (false);
$l4 = __add64($l4, 1);
$l1 = ($l3 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t12 = __loadI64($l2 + 64);
__storeI64($l1 + 16, $t12);
$t13 = __loadI64($l2 + 56);
__storeI64($l1 + 8, $t13);
$t14 = __loadI64($l2 + 48);
__storeI64($l1, $t14);
$l8 = __add64($l8, 1);
continue 4;
} while (false);
do {
$t15 = ($l10 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F69::run($l7, $l6, $l5);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F44::run(2115779140, 16);
throw new \RuntimeException('wasm trap: unreachable');
}
}
