<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1367 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F19::run(($l4 + 48) & 0xFFFFFFFF, $l3, 0, 3, 0);
do {
$t0 = __loadI64($l4 + 56);
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 48);
F520::run(($l4 + 64) & 0xFFFFFFFF, $t2);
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
F88::run(($l4 + 64) & 0xFFFFFFFF, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
do {
$t7 = ($l1 > 65535);
if ($t7) { break 1; }
F88::run(($l4 + 64) & 0xFFFFFFFF, ($l1 >> (12 & 31)) | 4294967264);
F88::run(($l4 + 64) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
F88::run(($l4 + 64) & 0xFFFFFFFF, ($l1 >> (18 & 31)) | 4294967280);
F88::run(($l4 + 64) & 0xFFFFFFFF, (($l1 >> (12 & 31)) & 63) | 4294967168);
F88::run(($l4 + 64) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
} while (false);
F88::run(($l4 + 64) & 0xFFFFFFFF, $l1);
$l5 = __add64($l5, 1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F120::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t8 = __loadI32($l4 + 32);
$t9 = __loadI64($l4 + 40);
F598::run(($l4 + 8) & 0xFFFFFFFF, $t8, $t9);
$t10 = __loadI64($l4 + 8);
$l5 = $t10;
$t11 = __loadI64($l4 + 16);
$l2 = $t11;
$t12 = __loadI64($l4 + 24);
$l3 = $t12;
F118::run(($l4 + 64) & 0xFFFFFFFF);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1820125667, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
