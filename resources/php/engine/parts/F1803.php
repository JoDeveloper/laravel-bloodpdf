<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1803 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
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
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t4 = __loadI328U($l1);
$l4 = $t4;
$t5 = ($l4 + 4294967262) & 0xFFFFFFFF;
if ($t5 === 0) { break 5; } elseif ($t5 === 1) { break 7; } elseif ($t5 === 2) { break 7; } elseif ($t5 === 3) { break 7; } elseif ($t5 === 4) { break 2; } elseif ($t5 === 5) { break 6; } else { break 1; }
} while (false);
$t6 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 6; } elseif ($t6 === 2) { break 3; } else { break 6; }
} while (false);
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 5);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 285975);
F89::run($l0, ($l2 + 104) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 4);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 282168);
F89::run($l0, ($l2 + 80) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 4);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 282407);
F89::run($l0, ($l2 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 282109);
F89::run($l0, ($l2 + 32) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 6);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 282824);
F89::run($l0, ($l2 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t7 = ($l4 > 31);
if ($t7) { break 1; }
$t8 = ($l4 > 13);
if ($t8) { break 3; }
$t9 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t9) { break 3; }
} while (false);
F88::run($l0, $l4);
break 2;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
