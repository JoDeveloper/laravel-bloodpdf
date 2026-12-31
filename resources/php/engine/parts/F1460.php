<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1460 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadF64($l1 + 16);
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 24);
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadI328U($l2 + 3);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
F1022::run($l0, $l3);
do {
$t6 = __loadI328U($l0 + 148);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$l5 = ($l0 + 392) & 0xFFFFFFFF;
F99::run(($l0 + 264) & 0xFFFFFFFF, $l5);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, 14);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, 307378);
F89::run($l5, ($l4 + 88) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 64, -4647714812233515008);
__storeI64($l4 + 56, -4647714812233515008);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 80, 0);
$l5 = ($l0 + 392) & 0xFFFFFFFF;
F1166::run(($l0 + 152) & 0xFFFFFFFF, $l0, $l5, ($l0 + 264) & 0xFFFFFFFF, $l1, ($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
$t8 = __loadI328U($l0 + 148);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 4);
__storeI32($l4 + 4, 0);
__storeI32($l4, 307373);
F89::run($l5, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
