<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F964 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l12 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadI32($l10);
$l13 = $t0;
$l14 = ($l13 + 8) & 0xFFFFFFFF;
$t1 = __loadF64($l2 + 16);
$l15 = $t1;
$t2 = __loadF64($l2);
$l16 = $t2;
$t3 = __loadF64($l1 + 24);
$l17 = $t3;
$t4 = __loadF64($l2 + 8);
$l18 = $t4;
$t5 = __loadF64($l2 + 24);
$l19 = $t5;
$t6 = __loadF64($l1 + 16);
$l20 = $t6;
$t7 = __loadI64($l10 + 8);
$l21 = $t7;
$l22 = $l21;
$l23 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l22 === 0);
if ($t8) { break 2; }
$l22 = __add64($l22, -1);
$t9 = __loadF64($l14);
$t10 = F55::run($l23, $t9);
$l23 = $t10;
$l14 = ($l14 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l24 = ($l17 + $l16) + $l15;
$l22 = \unpack('q', \pack('e', $l24))[1];
$l25 = (($l24 < (1.0))) ? (1.0) : ((__ltu64(9218868437227405312, ($l22 & 9223372036854775807))) ? (1.0) : ((($l24 > (1.0))) ? $l24 : (\unpack('e', \pack('q', ($l22 & 4607182418800017408)))[1])));
$l26 = ($l13 + 24) & 0xFFFFFFFF;
$l27 = $l5 + $l6;
$l28 = ($l20 + $l19) + $l18;
$l29 = 0;
$l30 = (($l21 === 0)) ? 437376 : $l13;
$t11 = F965::run($l30, $l21, $l4, $l9);
$t12 = F55::run($t11, $l23);
$l17 = $t12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l17;
$t13 = ($l29 === 32);
if ($t13) { break 2; }
F966::run(($l12 + 32) & 0xFFFFFFFF, $l30, $l21, $l5, $l6, $l15, $l15 + $l25);
do {
do {
$t14 = __loadF64($l12 + 40);
$l9 = $t14;
$t15 = __loadF64($l12 + 32);
$l23 = $t15;
$t16 = ((($l9 - $l23) + (0.5)) >= $l28);
if ($t16) { break 1; }
$t17 = ($l23 != $l5);
if ($t17) { break 2; }
$t18 = ($l9 != $l27);
if ($t18) { break 2; }
} while (false);
do {
$t19 = (($l3 & 255) !== 1);
if ($t19) { break 1; }
$l5 = $l19 + $l23;
break 4;
} while (false);
$l5 = ($l9 - $l18) - $l20;
break 3;
} while (false);
$l9 = $l15 + (0.1);
$l17 = $l15 + (1000000000.0);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l26 + (__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l21 === $l22);
if ($t20) { break 2; }
$l22 = __add64($l22, 1);
$l2 = ($l14 + 4294967280) & 0xFFFFFFFF;
$t21 = __loadF64($l14);
$l23 = $t21;
$l14 = ($l14 + 40) & 0xFFFFFFFF;
$t22 = __loadF64($l2);
$l23 = $l23 + $t22;
$t23 = (((int)(($l23 > $l9))) === 0);
if ($t23) { continue 1; }
break;
}
$t24 = F54::run($l17, $l23);
$l17 = $t24;
continue 2;
} while (false);
break;
}
$l29 = ($l29 + 1) & 0xFFFFFFFF;
$t25 = (((int)(($l17 > ($l15 + (100000000.0))))) === 0);
if ($t25) { continue 1; }
break;
}
do {
$t26 = (($l3 & 255) !== 1);
if ($t26) { break 1; }
$l5 = $l5 + $l19;
break 2;
} while (false);
$l5 = ($l27 - $l18) - $l20;
} while (false);
$t27 = __loadF64($l1);
$t28 = __loadF64($l1 + 8);
F171::run($l0, $l1, $l5 - $t27, ($l16 + $l15) - $t28);
$t29 = __loadF64($l1 + 8);
$l23 = $t29 - $l16;
$t30 = __loadF64($l1);
$l9 = $t30 - $l19;
do {
$t31 = __loadI64($l10 + 16);
$l22 = $t31;
$t32 = __ltu64($l21, $l22);
if ($t32) { break 1; }
F68::run(($l12 + 16) & 0xFFFFFFFF, $l13, $l21, $l22, 40, 3452821261);
$t33 = __loadI32($l12 + 16);
$l13 = $t33;
$t34 = __loadI64($l12 + 24);
$l22 = $t34;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l22);
__storeI32($l10, $l13);
} while (false);
__storeI64($l10 + 8, __add64($l21, 1));
$l14 = ($l13 + (__mul32((($l21 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328($l14 + 32, $l3);
__storeF64($l14 + 24, $l24);
__storeF64($l14 + 16, $l28);
__storeF64($l14 + 8, $l23);
__storeF64($l14, $l9);
F932::run($l0, $l1, $l6, $l7, $l8);
$t35 = __loadI32($l11);
$l14 = $t35;
do {
$t36 = __loadI64($l11 + 8);
$l22 = $t36;
$t37 = __loadI64($l11 + 16);
$l21 = $t37;
$t38 = __ltu64($l22, $l21);
if ($t38) { break 1; }
F68::run($l12, $l14, $l22, $l21, 104, 3452821261);
$t39 = __loadI32($l12);
$l14 = $t39;
$t40 = __loadI64($l12 + 8);
$l21 = $t40;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l21);
__storeI32($l11, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + (__mul32((($l22 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l1, 104);
__storeI64($l11 + 8, __add64($l22, 1));
$__bloodpdfEngineG0 = ($l12 + 48) & 0xFFFFFFFF;
}
}
