<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1371 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l3 = 0;
do {
$t0 = __loadI3216U($l1 + 772);
$t1 = (($l2 & 65535) >= $t0);
if ($t1) { break 1; }
$t2 = __loadI3216U($l1 + 768);
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$l5 = $l2 & 65535;
$t4 = __loadI6432U($l1 + 712);
$l6 = $t4;
$t5 = __loadI32($l1 + 40);
$l2 = $t5;
$t6 = __loadI64($l1 + 48);
$l7 = $t6;
do {
do {
$t7 = __loadI3216U($l1 + 770);
$t8 = $t7;
if ($t8) { break 1; }
$l6 = __add64(($l5 << (1 & 63)), $l6);
$t9 = __ltu64($l7, (__add64($l6, 4)));
if ($t9) { break 3; }
$t10 = F259::run($l2, $l7, $l6);
$l5 = ($t10 & 65535) << (1 & 63);
$t11 = F259::run($l2, $l7, __add64($l6, 2));
$l6 = ($t11 & 65535) << (1 & 63);
break 2;
} while (false);
$l6 = __add64(($l5 << (2 & 63)), $l6);
$t12 = __ltu64($l7, (__add64($l6, 8)));
if ($t12) { break 2; }
$t13 = F258::run($l2, $l7, $l6);
$l5 = $t13;
$t14 = F258::run($l2, $l7, __add64($l6, 4));
$l6 = $t14;
} while (false);
$t15 = !__ltu64($l5, $l6);
if ($t15) { break 1; }
$t16 = __ltu64((__sub64($l6, $l5)), 10);
if ($t16) { break 1; }
$t17 = __loadI6432U($l1 + 720);
$l5 = __add64($l5, $t17);
$t18 = __ltu64($l7, (__add64($l5, 10)));
if ($t18) { break 1; }
$t19 = F264::run($l2, $l7, __add64($l5, 2));
$l1 = $t19;
$t20 = F264::run($l2, $l7, __add64($l5, 4));
$l3 = $t20;
$t21 = F264::run($l2, $l7, __add64($l5, 6));
$l8 = $t21;
$t22 = F264::run($l2, $l7, __add64($l5, 8));
$l2 = $t22;
$l9 = __fdiv((1000.0), ((float)$l4));
__storeF64($l0 + 8, $l9 * ((float)__s32((__s16_32($l1 & 65535)))));
__storeF64($l0 + 16, $l9 * ((float)__s32((__s16_32($l3 & 65535)))));
__storeF64($l0 + 24, $l9 * ((float)__s32((__s16_32($l8 & 65535)))));
__storeF64($l0 + 32, $l9 * ((float)__s32((__s16_32($l2 & 65535)))));
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
}
}
