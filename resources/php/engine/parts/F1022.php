<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1022 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F970::run(($l5 + 56) & 0xFFFFFFFF, $l1, 44);
$t0 = __loadI32($l5 + 56);
$l6 = $t0;
do {
do {
$t1 = __loadI64($l5 + 64);
$l7 = $t1;
$t2 = (((int)(($l7 === 0))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l5 + 72);
F347::run($l6, 0, $t3);
$l1 = 0;
break 2;
} while (false);
$l8 = 0;
$t4 = __loadI64($l5 + 72);
$l9 = $t4;
$l10 = $l3 & 1;
$l11 = $l7;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t5 = ($l11 === 0);
if ($t5) { break 1; }
F65::run(($l5 + 8) & 0xFFFFFFFF, $l1);
$t6 = __loadI64($l5 + 24);
$l12 = $t6;
__storeI64($l5 + 48, $l12);
$t7 = __loadI64($l5 + 16);
__storeI64($l5 + 40, $t7);
$t8 = __loadI64($l5 + 8);
__storeI64($l5 + 32, $t8);
$t9 = ($l10 === 0);
if ($t9) { break 2; }
$t10 = F1866::run(($l5 + 32) & 0xFFFFFFFF);
$l13 = $t10 & 255;
do {
$t11 = ($l12 < 1);
if ($t11) { break 1; }
F64::run(($l5 + 32) & 0xFFFFFFFF);
} while (false);
$l13 = (int)(($l13 !== 4));
break 3;
} while (false);
F347::run($l6, $l7, $l9);
$l1 = 0;
$t12 = $l8 & 1;
if ($t12) { break 4; }
break 5;
} while (false);
$t13 = F1011::run(($l5 + 32) & 0xFFFFFFFF);
$l13 = $t13 & 255;
do {
$t14 = ($l12 < 1);
if ($t14) { break 1; }
F64::run(($l5 + 32) & 0xFFFFFFFF);
} while (false);
$l13 = (int)(($l13 !== 3));
} while (false);
$l11 = __add64($l11, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l8 = $l13 | $l8;
continue 1;
}
} while (false);
F1056::run($l0, ($l3 & 1) ? 4294967294 : 158, $l2, $l4);
$l1 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return $l1;
}
}
