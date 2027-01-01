<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1454 {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$l3 = (__ltu64(1, $l1)) ? $l1 : 1;
$l4 = -1;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t0 = ($l5 === $l3);
if ($t0) { break 1; }
$l5 = __add64($l5, 1);
$l1 = $l4;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 3; }
$t2 = __loadI32((($l6 + 8) & 0xFFFFFFFF));
$t3 = __loadI32((($l6 + 24) & 0xFFFFFFFF));
$t4 = (__s32($t2) <= __s32($t3));
if ($t4) { break 3; }
$t5 = __loadI64($l6);
$l7 = $t5;
$l8 = ($l6 + 16) & 0xFFFFFFFF;
$t6 = __loadI64($l8);
$l9 = $t6;
__storeI64($l6, $l9);
$t7 = __loadI64($l6 + 8);
$l10 = $t7;
$t8 = __loadI64($l8 + 8);
$l11 = $t8;
__storeI64($l6 + 8, $l11);
__storeI64($l8, $l7);
__storeI64($l8 + 8, $l10);
__storeI64($l2 + 8, $l11);
__storeI64($l2, $l9);
$l1 = __add64($l1, 1);
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
$l4 = __add64($l4, -1);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
}
}
