<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1336 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
do {
$t0 = ($l6 > 15);
if ($t0) { break 1; }
do {
do {
do {
$t1 = __loadI328U($l1 + 102);
$t2 = ($t1 !== 3);
if ($t2) { break 1; }
do {
$t3 = __loadF64($l1 + 56);
$l9 = $t3;
$t4 = (((int)(($l9 > (-1.0E+30)))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l1 + 8);
$l10 = \unpack('q', \pack('e', ($l9 + $t5)))[1];
break 4;
} while (false);
$t6 = __loadI3216U($l1 + 100);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
$t8 = __loadI6432U($l1 + 96);
$t9 = F89::run($l2, $t8);
$l10 = \unpack('q', \pack('e', $t9))[1];
break 3;
} while (false);
$t10 = __loadI3216U($l1 + 100);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI6432U($l1 + 96);
$t13 = F89::run($l2, $t12);
$l10 = \unpack('q', \pack('e', $t13))[1];
break 2;
} while (false);
$l11 = ($l6 + 1) & 0xFFFFFFFF;
$t14 = __loadI64($l1 + 40);
$l10 = $t14;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l10 === 0);
if ($t15) { break 3; }
do {
do {
do {
$t16 = __loadI32($l1 + 32);
$l12 = ($t16 + $l6) & 0xFFFFFFFF;
$t17 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l13 = $t17;
$t18 = !__ltu64($l13, $l5);
if ($t18) { break 1; }
$t19 = __loadI328U((((($l4 + (__mul32($l13, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t20 = (($t19 & 6) === 2);
if ($t20) { break 2; }
} while (false);
F1336::run($l7, $l12, $l2, $l3, $l4, $l5, $l11);
$t21 = __loadI64($l7);
$t22 = ($t21 === 1);
if ($t22) { break 2; }
} while (false);
$l10 = __add64($l10, -1);
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t23 = __loadI64($l7 + 8);
$l10 = $t23;
} while (false);
$l8 = 1;
break 2;
} while (false);
$l10 = 0;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
