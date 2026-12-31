<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1915 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
F520::run(($l2 + 32) & 0xFFFFFFFF, $l3);
$t2 = __loadI32($l1);
$l1 = ($l4) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$t4 = __loadI328U($l1);
$l4 = $t4;
F88::run(($l2 + 32) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F567::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t5 = __loadI32($l2 + 12);
$l1 = $t5;
$t6 = __loadI64($l2 + 16);
$l3 = $t6;
$t7 = __loadI64($l2 + 24);
$l5 = $t7;
$t8 = __loadI32($l2 + 8);
__storeI32($l0, $t8);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
