<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F134 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadF64($l1 + 528);
F94::run($l0, $t0);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 208, 3);
__storeI32($l2 + 204, 0);
__storeI32($l2 + 200, 306691);
F89::run($l0, ($l2 + 200) & 0xFFFFFFFF);
do {
do {
do {
do {
$t1 = __loadI328U($l1 + 571);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
__storeI32($l2 + 176, 307355);
$l3 = ($l2 + 176) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI32($l2 + 152, 307350);
$l3 = ($l2 + 152) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l2 + 128, 307345);
$l3 = ($l2 + 128) & 0xFFFFFFFF;
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 4);
__storeI32($l3 + 4, 0);
F89::run($l0, $l3);
do {
do {
do {
do {
$t3 = __loadI328U($l1 + 572);
$t4 = $t3;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 1; }
} while (false);
__storeI32($l2 + 104, 306878);
$l4 = ($l2 + 104) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI32($l2 + 80, 306873);
$l4 = ($l2 + 80) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l2 + 56, 306868);
$l4 = ($l2 + 56) & 0xFFFFFFFF;
} while (false);
$l5 = 0;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 4);
$l3 = 0;
__storeI32($l4 + 4, 0);
F89::run($l0, $l4);
do {
$t5 = __loadI64((($l1 + 512) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
F88::run($l0, 91);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === $l5);
if ($t7) { break 2; }
do {
$t8 = ($l5 === 0);
if ($t8) { break 1; }
F88::run($l0, 32);
} while (false);
$t9 = __loadI32($l1 + 504);
$t10 = __loadF64((($t9 + $l3) & 0xFFFFFFFF));
F94::run($l0, $t10);
$l5 = __add64($l5, 1);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 2);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 305848);
F89::run($l0, ($l2 + 32) & 0xFFFFFFFF);
$t11 = __loadF64($l1 + 536);
F94::run($l0, $t11);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 3);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 307273);
F89::run($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
