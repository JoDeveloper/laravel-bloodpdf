<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1964 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__storeI64($l6 + 152, 0);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, 16);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, 305333);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
F93::run(($l6 + 128) & 0xFFFFFFFF, $l1 & 255);
__storeI64($l6 + 96, 0);
$l1 = $l2 & 1;
__storeI64($l6 + 88, ($l1) ? 34 : 33);
__storeI32($l6 + 84, 0);
__storeI32($l6 + 80, ($l1) ? 273057 : 273092);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 80) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 === $l7);
if ($t0) { break 2; }
do {
$t1 = ($l7 === 0);
if ($t1) { break 1; }
F88::run(($l6 + 128) & 0xFFFFFFFF, 32);
} while (false);
$t2 = __loadF64($l3);
F94::run(($l6 + 128) & 0xFFFFFFFF, $t2);
$l7 = __add64($l7, 1);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, 12);
__storeI32($l6 + 60, 0);
__storeI32($l6 + 56, 304934);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF);
F93::run(($l6 + 128) & 0xFFFFFFFF, $l5);
__storeI64($l6 + 48, 0);
__storeI64($l6 + 40, 27);
__storeI32($l6 + 36, 0);
__storeI32($l6 + 32, 278319);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 152);
$l4 = $t3;
$t4 = __loadI64($l6 + 136);
$l7 = $t4;
$t5 = __loadI32($l6 + 128);
$l3 = $t5;
$t6 = __loadI64($l6 + 144);
__storeI64($l6 + 24, $t6);
__storeI32($l6 + 8, $l3);
__storeI64($l6 + 16, ($l3) ? ((__ltu64($l4, $l7)) ? $l4 : $l7) : $l7);
$t7 = F95::run($l0, ($l6 + 8) & 0xFFFFFFFF);
$l3 = $t7;
$__bloodpdfEngineG0 = ($l6 + 160) & 0xFFFFFFFF;
return $l3;
}
}
