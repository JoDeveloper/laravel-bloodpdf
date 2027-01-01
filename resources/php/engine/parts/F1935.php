<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1935 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l8 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F497::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
if (($addr = $l8 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
__storeI32($l8 + 3032, $l4);
} while (false);
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 != (0.0));
if ($t7) { break 1; }
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 != (0.0));
if ($t9) { break 1; }
__storeI64($l3 + 24, 4604930618986332160);
__storeI64($l3 + 16, 4604930618986332160);
__storeI64($l3 + 8, 4604930618986332160);
__storeI64($l3, 4604930618986332160);
__storeI328($l8 + 2766, 0);
__storeI3216($l8 + 2764, 2);
__storeI32($l8 + 2760, $l5);
__storeI64($l8 + 2752, 4604930618986332160);
__storeI328($l8 + 2750, 0);
__storeI3216($l8 + 2748, 2);
__storeI32($l8 + 2744, $l5);
__storeI64($l8 + 2736, 4604930618986332160);
__storeI328($l8 + 2734, 0);
__storeI3216($l8 + 2732, 2);
__storeI32($l8 + 2728, $l5);
__storeI64($l8 + 2720, 4604930618986332160);
__storeI328($l8 + 2718, 0);
__storeI3216($l8 + 2716, 2);
__storeI32($l8 + 2712, $l5);
__storeI64($l8 + 2704, 4604930618986332160);
} while (false);
do {
$t10 = F1419::run(($l8 + 768) & 0xFFFFFFFF);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
__storeI64($l8 + 824, 0);
__storeI64($l8 + 816, 0);
__storeI64($l8 + 808, -4647714812233515008);
__storeI64($l8 + 800, -4647714812233515008);
__storeF64($l8 + 792, $l6);
__storeF64($l8 + 784, $l6);
__storeF64($l8 + 776, $l6);
__storeF64($l8 + 768, $l6);
} while (false);
do {
$t12 = (($l7 & 1) === 0);
if ($t12) { break 1; }
__storeI328($l8 + 3046, 1);
} while (false);
if (($addr = $l8 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
$t14 = F139::run($l1, ($l8 + 8) & 0xFFFFFFFF);
$l3 = $t14;
__storeF64($l0 + 8, $l6);
__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l8 + 3136) & 0xFFFFFFFF;
}
}
