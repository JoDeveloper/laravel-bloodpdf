<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2376 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F20::run(($l4 + 32) & 0xFFFFFFFF, $l3, 0, 3, 0);
do {
$t0 = __loadI64($l4 + 40);
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 32);
F97::run(($l4 + 56) & 0xFFFFFFFF, $t2);
$l5 = __sub64($l2, $l3);
$l5 = (__ltu64($l2, $l5)) ? 0 : $l5;
$l6 = ($l1 + (((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - ((((((__ltu64($l3, $l2)) ? $l3 : $l2) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !__ltu64($l5, $l2);
if ($t3) { break 2; }
do {
$t4 = __loadI32($l6);
$l1 = $t4;
$t5 = ($l1 <= 127);
if ($t5) { break 1; }
do {
$t6 = ($l1 > 2047);
if ($t6) { break 1; }
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
do {
$t7 = ($l1 > 65535);
if ($t7) { break 1; }
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (12 & 31)) | 4294967264);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (18 & 31)) | 4294967280);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (12 & 31)) & 63) | 4294967168);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
} while (false);
F99::run(($l4 + 56) & 0xFFFFFFFF, $l1);
$l5 = __add64($l5, 1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t8 = __loadI32($l4 + 56);
$l7 = $t8;
$t9 = __loadI64($l4 + 64);
$l5 = $t9;
F641::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1298368 : $l7, $l5);
$t10 = __loadI64($l4 + 24);
$l5 = $t10;
$t11 = __loadI64($l4 + 16);
$l2 = $t11;
$t12 = __loadI32($l4 + 12);
$l1 = $t12;
$t13 = __loadI32($l4 + 8);
$l6 = $t13;
do {
$t14 = __loadI64($l4 + 72);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
F85::run($l7);
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l2);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1820125667, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
