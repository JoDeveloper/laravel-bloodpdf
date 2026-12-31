<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F722 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l1 + 64);
$t1 = __loadI64($l1 + 72);
$l4 = $t1;
$l5 = (($l4 === 0)) ? 437376 : $t0;
F728::run(($l3 + 12) & 0xFFFFFFFF, $l5, $l4, 1129270354);
$l6 = 0;
do {
$t2 = __loadI328U($l3 + 12);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI32($l3 + 28);
$l7 = $t4;
$t5 = __loadI6432U($l3 + 24);
$l8 = $t5;
F728::run(($l3 + 12) & 0xFFFFFFFF, $l5, $l4, 1129333068);
$t6 = __loadI328U($l3 + 12);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$l9 = __add64($l7, $l8);
$t8 = __loadI64($l1 + 48);
$l4 = $t8;
$t9 = __ltu64($l4, $l9);
if ($t9) { break 1; }
$t10 = __loadI32($l3 + 28);
$l5 = $t10;
$t11 = __loadI6432U($l3 + 24);
$l10 = $t11;
$l11 = __add64($l5, $l10);
$t12 = __ltu64($l4, $l11);
if ($t12) { break 1; }
$t13 = ($l7 < 14);
if ($t13) { break 1; }
$t14 = ($l5 < 14);
if ($t14) { break 1; }
$t15 = __loadI3216U($l1 + 692);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI32($l1 + 40);
$l1 = (($l4 === 0)) ? 437376 : $t17;
$t18 = F724::run($l1, $l4, $l8);
$t19 = $t18 & 65535;
if ($t19) { break 1; }
$t20 = F724::run($l1, $l4, $l10);
$t21 = (($t20 & 65535) > 1);
if ($t21) { break 1; }
$t22 = F724::run($l1, $l4, __add64($l10, 4));
$t23 = (($t22 & 65535) === 0);
if ($t23) { break 1; }
$t24 = F723::run($l1, $l4, __add64($l8, 4));
$l5 = $t24;
$t25 = F724::run($l1, $l4, __add64($l8, 2));
$l7 = $t25;
$t26 = F723::run($l1, $l4, __add64($l8, 8));
$l12 = $t26;
$t27 = F724::run($l1, $l4, __add64($l8, 12));
$l13 = $t27;
$t28 = F724::run($l1, $l4, __add64($l10, 12));
$l14 = $t28;
$t29 = F724::run($l1, $l4, __add64($l10, 2));
$l15 = $t29;
$t30 = F723::run($l1, $l4, __add64($l10, 8));
$l16 = $t30;
$l17 = $l7 & 65535;
$l18 = __add64($l5, $l8);
$t31 = __ltu64($l9, (__add64((__mul64($l17, 6)), $l18)));
if ($t31) { break 1; }
$l19 = $l13 & 65535;
$l8 = __add64($l12, $l8);
$t32 = __ltu64($l9, (__add64(($l19 << (2 & 63)), $l8)));
if ($t32) { break 1; }
$l9 = $l15 & 65535;
$l20 = $l14 & 65535;
$t33 = F724::run($l1, $l4, __add64($l10, 6));
$t34 = __ltu64(($t33 & 65535), (__add64($l9, $l20)));
if ($t34) { break 1; }
$l4 = __add64((__add64(($l20 << (2 & 63)), $l10)), $l16);
$t35 = __ltu64($l11, (__add64($l4, ($l9 << (2 & 63)))));
if ($t35) { break 1; }
__storeI64($l0 + 56, $l9);
__storeI64($l0 + 48, $l4);
__storeI64($l0 + 40, $l19);
__storeI64($l0 + 32, $l8);
__storeI64($l0 + 24, $l17);
__storeI64($l0 + 16, $l18);
__storeI64($l0 + 8, $l2);
$l6 = 1;
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
