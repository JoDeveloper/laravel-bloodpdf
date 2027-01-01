<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1765 {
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
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
$t0 = ($l4 > 15);
if ($t0) { break 1; }
do {
do {
$t1 = __loadI3216U($l1 + 100);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l1 + 96);
F1087::run(($l5 + 16) & 0xFFFFFFFF, $l2, $t3);
$t4 = __loadI64($l5 + 16);
$l7 = $t4;
break 2;
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$t5 = __loadI64($l1 + 40);
$l7 = $t5;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l7 === 0);
if ($t6) { break 3; }
do {
do {
do {
$t7 = __loadI64($l3 + 264);
$t8 = __loadI32($l1 + 32);
$l9 = ($t8 + $l4) & 0xFFFFFFFF;
$t9 = __loadI32((($l9 + 84) & 0xFFFFFFFF));
$l10 = $t9;
$t10 = !__ltu64($l10, $t7);
if ($t10) { break 1; }
$t11 = __loadI32($l3 + 256);
$l10 = ($t11 + (__mul32($l10, 3128))) & 0xFFFFFFFF;
$t12 = __loadI328U($l10 + 3036);
$t13 = (($t12 & 6) === 2);
if ($t13) { break 2; }
$t14 = F868::run($l10);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
$t16 = __loadF64($l9 + 8);
$t17 = __loadF64($l9 + 24);
$l7 = \unpack('q', \pack('e', ($t16 + $t17)))[1];
break 5;
} while (false);
F1765::run($l5, $l9, $l2, $l3, $l8);
$t18 = __loadI64($l5);
$t19 = ($t18 === 1);
if ($t19) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t20 = __loadI64($l5 + 8);
$l7 = $t20;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
