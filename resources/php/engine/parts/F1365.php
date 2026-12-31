<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1365 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F88::run($l0, 40);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l1 = ($l4) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
$t4 = __loadI328U($l1);
$l4 = $t4;
$t5 = ($l4 + 4294967287) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 5; } elseif ($t5 === 3) { break 5; } elseif ($t5 === 4) { break 3; } else { break 1; }
} while (false);
do {
$t6 = ((($l4 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
$t7 = ($l4 !== 92);
if ($t7) { break 5; }
} while (false);
F88::run($l0, 92);
break 6;
} while (false);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 2);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 267679);
F89::run($l0, ($l2 + 56) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 2);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 266780);
F89::run($l0, ($l2 + 32) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 2);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 265129);
F89::run($l0, ($l2 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t8 = (((($l4 + 4294967264) & 0xFFFFFFFF) & 255) < 95);
if ($t8) { break 2; }
F88::run($l0, 63);
break 3;
} while (false);
F88::run($l0, 41);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F88::run($l0, $l4);
} while (false);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
