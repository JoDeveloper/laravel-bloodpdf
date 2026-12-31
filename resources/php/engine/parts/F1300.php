<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1300 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 128);
$l5 = $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 136);
$l8 = $t2;
$l9 = (__ltu64($l3, 65535)) ? $l3 : 65535;
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l0 + 120);
$l10 = $t4;
$t5 = __loadF32($l2);
$l11 = $t5;
do {
$t6 = __ltu64($l5, $l8);
if ($t6) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l10, $l5, $l8, 4, 3047990947);
$t7 = __loadI32($l4 + 16);
$l10 = $t7;
$t8 = __loadI64($l4 + 24);
$l8 = $t8;
__storeI64($l0 + 120, 0);
__storeI64($l0 + 136, $l8);
__storeI32($l0 + 120, $l10);
} while (false);
$l5 = __add64($l5, 1);
__storeI64($l0 + 128, $l5);
__storeF32((($l10 + $l7) & 0xFFFFFFFF), $l11);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t9 = __loadI32($l0 + 144);
$l2 = $t9;
$l7 = ($l9 & 0xFFFFFFFF);
do {
$t10 = __loadI64($l0 + 152);
$l3 = $t10;
$t11 = __loadI64($l0 + 160);
$l5 = $t11;
$t12 = __ltu64($l3, $l5);
if ($t12) { break 1; }
F68::run($l4, $l2, $l3, $l5, 12, 3047990947);
$t13 = __loadI32($l4);
$l2 = $t13;
$t14 = __loadI64($l4 + 8);
$l5 = $t14;
__storeI64($l0 + 144, 0);
__storeI64($l0 + 160, $l5);
__storeI32($l0 + 144, $l2);
} while (false);
__storeI64($l0 + 152, __add64($l3, 1));
$l2 = ($l2 + (__mul32((($l3 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
__storeI3216($l2 + 8, $l7);
__storeI32($l2 + 4, $l6);
__storeI32($l2, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
