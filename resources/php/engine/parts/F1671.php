<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1671 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 255);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F154::run($t3, $t4, $t5);
break 2;
} while (false);
$l5 = ($l3 + 128) & 0xFFFFFFFF;
F584::run(($l3 + 440) & 0xFFFFFFFF, $l1);
$l6 = __add64($l4, -1);
$l1 = ((__mul32((($l4 & 0xFFFFFFFF)), 112)) + 4294967184) & 0xFFFFFFFF;
$l7 = ($l3 + 336) & 0xFFFFFFFF;
$l8 = ($l3 + 16) & 0xFFFFFFFF;
$t6 = __loadI64($l3 + 456);
$l9 = $t6;
$t7 = __loadI64($l3 + 448);
$l4 = $t7;
$t8 = __loadI32($l3 + 440);
$l10 = $t8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t9 = ($l6 === -1);
if ($t9) { break 1; }
$t10 = __ltu64($l6, $l4);
if ($t10) { break 2; }
F48::run(1855588059, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F603::run($l10, $l4, $l9);
break 3;
} while (false);
do {
$t11 = ($l9 !== 0);
if ($t11) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l10);
F586::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 3711176119);
$t12 = __loadI64($l3 + 24);
$l9 = $t12;
$t13 = __loadI64($l3 + 16);
$l4 = $t13;
$t14 = __loadI32($l3 + 8);
$l10 = $t14;
} while (false);
$l11 = ($l10 + $l1) & 0xFFFFFFFF;
$t15 = __loadI328U($l11);
$l12 = $t15;
__copy($__bloodpdfEngineM, ($l3 + 329) & 0xFFFFFFFF, ($l11 + 1) & 0xFFFFFFFF, 111);
__storeI328($l11, 0);
do {
$t16 = ($l12 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfEngineM, $l8, $l7, 104);
__storeI328($l3 + 8, 0);
__fill($__bloodpdfEngineM, $l5, 0, 72);
__storeI3216($l3 + 200, 0);
__storeI32($l3 + 120, $l2);
F1667::run($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
