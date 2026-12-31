<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1933 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 16);
$l8 = $t1;
$t2 = ($l8 <= (0.0));
if ($t2) { break 1; }
$t3 = __loadF64($l1 + 24);
$l9 = $t3;
$t4 = ($l9 <= (0.0));
if ($t4) { break 1; }
$t5 = __loadF64($l1 + 8);
$l10 = $t5;
$l11 = $l3 * (0.5);
$l12 = ($l6 - ($l10 - $l11)) + (2.0);
$t6 = __loadF64($l1);
$l13 = $t6;
$l8 = ($l11 + ($l8 + $l13)) + (2.0);
$l13 = ($l13 - $l11) + (-2.0);
$l11 = ($l6 - ($l11 + ($l9 + $l10))) + (-2.0);
$t7 = F54::run($l8 - $l13, $l12 - $l11);
$l14 = $t7 * (0.5);
$l9 = $l12 - $l14;
$l10 = $l8 - $l14;
$l15 = $l14 + $l11;
$l14 = $l13 + $l14;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l16 === 2);
if ($t8) { break 2; }
__storeI64($l7 + 344, 0);
__storeI64($l7 + 336, 2);
__storeI32($l7 + 332, 0);
__storeI32($l7 + 328, 306764);
F89::run($l0, ($l7 + 328) & 0xFFFFFFFF);
F109::run($l0, $l13, $l11);
do {
do {
$t9 = ($l16 === 0);
if ($t9) { break 1; }
__storeI64($l7 + 200, 0);
__storeI64($l7 + 192, 3);
__storeI32($l7 + 188, 0);
__storeI32($l7 + 184, 304987);
F89::run($l0, ($l7 + 184) & 0xFFFFFFFF);
F109::run($l0, $l14, $l15);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 168, 3);
__storeI32($l7 + 164, 0);
__storeI32($l7 + 160, 305007);
F89::run($l0, ($l7 + 160) & 0xFFFFFFFF);
F109::run($l0, $l10, $l9);
__storeI64($l7 + 152, 0);
__storeI64($l7 + 144, 3);
__storeI32($l7 + 140, 0);
__storeI32($l7 + 136, 305007);
F89::run($l0, ($l7 + 136) & 0xFFFFFFFF);
F109::run($l0, $l8, $l12);
__storeI64($l7 + 128, 0);
__storeI64($l7 + 120, 3);
__storeI32($l7 + 116, 0);
__storeI32($l7 + 112, 305007);
F89::run($l0, ($l7 + 112) & 0xFFFFFFFF);
F109::run($l0, $l8, $l11);
__storeI64($l7 + 104, 0);
__storeI64($l7 + 96, 9);
__storeI32($l7 + 92, 0);
__storeI32($l7 + 88, 306767);
$l17 = ($l7 + 88) & 0xFFFFFFFF;
$l18 = $l5;
break 2;
} while (false);
__storeI64($l7 + 320, 0);
__storeI64($l7 + 312, 3);
__storeI32($l7 + 308, 0);
__storeI32($l7 + 304, 304987);
F89::run($l0, ($l7 + 304) & 0xFFFFFFFF);
F109::run($l0, $l13, $l12);
__storeI64($l7 + 296, 0);
__storeI64($l7 + 288, 3);
__storeI32($l7 + 284, 0);
__storeI32($l7 + 280, 305007);
F89::run($l0, ($l7 + 280) & 0xFFFFFFFF);
F109::run($l0, $l8, $l12);
__storeI64($l7 + 272, 0);
__storeI64($l7 + 264, 3);
__storeI32($l7 + 260, 0);
__storeI32($l7 + 256, 305007);
F89::run($l0, ($l7 + 256) & 0xFFFFFFFF);
F109::run($l0, $l10, $l9);
__storeI64($l7 + 248, 0);
__storeI64($l7 + 240, 3);
__storeI32($l7 + 236, 0);
__storeI32($l7 + 232, 305007);
F89::run($l0, ($l7 + 232) & 0xFFFFFFFF);
F109::run($l0, $l14, $l15);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 9);
__storeI32($l7 + 212, 0);
__storeI32($l7 + 208, 306767);
$l17 = ($l7 + 208) & 0xFFFFFFFF;
$l18 = $l4;
} while (false);
F89::run($l0, $l17);
$t10 = __loadI32($l18);
__storeI32($l7 + 84, $t10);
F103::run($l0, ($l7 + 84) & 0xFFFFFFFF);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 4);
__storeI32($l7 + 60, 0);
__storeI32($l7 + 56, 307360);
F89::run($l0, ($l7 + 56) & 0xFFFFFFFF);
F94::run($l0, $l3);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 40, 10);
__storeI32($l7 + 36, 0);
__storeI32($l7 + 32, 307266);
F89::run($l0, ($l7 + 32) & 0xFFFFFFFF);
F1167::run($l0, $l1, $l2, $l6);
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, 4);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, 307320);
F89::run($l0, ($l7 + 8) & 0xFFFFFFFF);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
}
}
