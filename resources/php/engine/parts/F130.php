<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F130 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
do {
do {
do {
do {
do {
$t1 = __loadI328U($l1);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
$t3 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t4 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F109::run($l0, $t3, $l3 - $t4);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 3);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 306805);
$l5 = ($l4 + 72) & 0xFFFFFFFF;
break 4;
} while (false);
$t5 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t6 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F109::run($l0, $t5, $l3 - $t6);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 3);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, 306809);
$l5 = ($l4 + 48) & 0xFFFFFFFF;
break 3;
} while (false);
$t7 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l6 = $t7;
$t8 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l7 = $t8;
$t9 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l9 = $t10;
$t11 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t12 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F109::run($l0, $t11, $l3 - $t12);
F88::run($l0, 32);
F109::run($l0, $l8, $l3 - $l9);
F88::run($l0, 32);
F109::run($l0, $l6, $l3 - $l7);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 3);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, 307283);
$l5 = ($l4 + 24) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 2);
__storeI32($l4 + 4, 0);
__storeI32($l4, 306889);
$l5 = $l4;
} while (false);
F89::run($l0, $l5);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
