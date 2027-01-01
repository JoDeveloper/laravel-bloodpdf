<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F890 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$t0 = __loadI64($l0 + 2704);
__storeI64($l1 + 8, $t0);
$t1 = __loadI64($l0 + 2696);
__storeI64($l1, $t1);
$t2 = __loadI64($l0 + 2712);
__storeI64($l1 + 16, $t2);
$t3 = __loadI64($l0 + 2720);
__storeI64($l1 + 24, $t3);
$t4 = __loadI64($l0 + 2728);
__storeI64($l1 + 32, $t4);
$t5 = __loadI64($l0 + 2736);
__storeI64($l1 + 40, $t5);
$t6 = __loadI64($l0 + 2744);
__storeI64($l1 + 48, $t6);
$t7 = __loadI64($l0 + 2752);
__storeI64($l1 + 56, $t7);
$l2 = 0;
$l0 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t8 = ($l2 !== 4);
if ($t8) { break 1; }
$l2 = 4;
break 2;
} while (false);
do {
$t9 = __loadI328U((($l0 + 12) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 2; } else { break 1; }
} while (false);
$t11 = __loadF64($l0);
$t12 = (((int)(($t11 > (0.0)))) === 0);
if ($t12) { break 2; }
} while (false);
$s0 = (int)(__ltu64($l2, 4));
return $s0;
} while (false);
$l2 = __add64($l2, 1);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
return $s0;
}
}
