<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F479 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 === $l1);
if ($t0) { break 2; }
$l5 = __add64($l4, 1);
$l6 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t1 = __loadI64($l6 + 2048);
$l7 = $t1;
$l8 = 56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = (((int)(($l7 === 0))) === 0);
if ($t2) { break 1; }
$l4 = $l5;
continue 3;
} while (false);
do {
do {
$t3 = __loadI32($l6 + 2040);
$l9 = ($t3 + $l8) & 0xFFFFFFFF;
$t4 = __loadI328U((($l9 + 4294967240) & 0xFFFFFFFF));
$t5 = (($t4 & 14) !== 12);
if ($t5) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 271241);
$t6 = F674::run($l9, ($l2 + 8) & 0xFFFFFFFF);
$t7 = $t6 & 1;
if ($t7) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$l3 = (int)(__ltu64($l4, $l1));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
