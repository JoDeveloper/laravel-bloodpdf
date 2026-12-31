<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1197 {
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
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F568::run(($l2 + 96) & 0xFFFFFFFF, $l1);
$t0 = __loadI32($l2 + 240);
$l1 = ($t0 + 26) & 0xFFFFFFFF;
$l3 = 0;
$t1 = __loadI64($l2 + 248);
$l4 = $t1;
$l5 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === $l6);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI328U($l1);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
F189::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, $l5);
$t5 = __loadI64($l2 + 40);
$l7 = $t5;
__storeI64($l2 + 88, $l7);
$t6 = __loadI64($l2 + 32);
__storeI64($l2 + 80, $t6);
$t7 = __loadI64($l2 + 24);
__storeI64($l2 + 72, $t7);
F1006::run($l2, ($l2 + 72) & 0xFFFFFFFF);
__storeI32($l2 + 52, 0);
$t8 = __loadI64($l2 + 16);
$l8 = $t8;
__storeI64($l2 + 64, $l8);
$t9 = __loadI64($l2 + 8);
$l9 = $t9;
__storeI64($l2 + 56, $l9);
$t10 = __loadI32($l2);
$l10 = $t10;
__storeI32($l2 + 48, $l10);
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F61::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
do {
$l12 = (int)(($l8 < -6917529027641081856));
$t12 = ((($l12) ? ((__shru64($l8, 56)) & 31) : $l9) !== 3);
if ($t12) { break 1; }
$t13 = F20::run(($l12) ? (($l2 + 48) & 0xFFFFFFFF) : $l10, 269322, 3);
$l11 = (int)(($t13 === 0));
} while (false);
do {
$t14 = ($l8 < 1);
if ($t14) { break 1; }
F61::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$t15 = $l11;
if ($t15) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l3 = ($l6 << (32 & 63)) | 1;
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 96) & 0xFFFFFFFF, 272);
__storeI64($l0 + 272, $l3);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
}
}
