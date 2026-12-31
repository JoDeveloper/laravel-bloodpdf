<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1937 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l6 = ($__bloodpdfEngineG0 - 3168) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadF64($l2 + 120);
$l7 = $t0;
$t1 = F1224::run($l0, $l1, $l7);
$l8 = $t1;
do {
$t2 = __loadI64($l0 + 264);
$t3 = !__ltu64($l8, $t2);
if ($t3) { break 1; }
$t4 = __loadF64($l2 + 56);
$l9 = $t4;
$t5 = __loadF64($l2 + 48);
$l10 = $t5;
$t6 = __loadF64($l2 + 40);
$l11 = $t6;
$t7 = __loadF64($l2 + 32);
$l12 = $t7;
$t8 = __loadI32($l0 + 256);
$l13 = ($t8 + (__mul32($l8, 2936))) & 0xFFFFFFFF;
F197::run(($l6 + 16) & 0xFFFFFFFF, ($l13 + 1344) & 0xFFFFFFFF, $l3);
$l3 = 0.0;
do {
$t9 = __loadI64($l6 + 16);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l13 + 2853) & 0xFFFFFFFF));
$t12 = __loadI64($l6 + 24);
$t13 = __loadF64($l2);
$t14 = __loadF64($l2 + 16);
$t15 = F1056::run($t11, \unpack('e', \pack('q', $t12))[1], $t13, $t14, $l12, $l10);
$l3 = $t15;
} while (false);
$l14 = ($l2 + 64) & 0xFFFFFFFF;
do {
$t16 = ($l12 != (0.0));
if ($t16) { break 1; }
$t17 = ($l10 != (0.0));
if ($t17) { break 1; }
$t18 = __loadI328U((($l13 + 2843) & 0xFFFFFFFF));
$t19 = $t18;
if ($t19) { break 1; }
F365::run(($l6 + 232) & 0xFFFFFFFF, $l0, $l8);
__storeI328($l6 + 2766, 0);
__storeI3216($l6 + 2764, 2);
__storeI32($l6 + 2760, 4292990411);
__storeI64($l6 + 2752, 4604930618986332160);
$l12 = 0.75;
$t20 = F168::run($l0, ($l6 + 232) & 0xFFFFFFFF);
$l8 = $t20;
} while (false);
__storeF64($l6 + 224, $l9);
__storeF64($l6 + 208, $l11);
$t21 = __loadI64($l2);
__storeI64($l6 + 168, $t21);
$t22 = __loadI64($l2 + 8);
__storeI64($l6 + 176, $t22);
$t23 = __loadI64($l2 + 16);
__storeI64($l6 + 184, $t23);
$t24 = __loadI64($l2 + 24);
__storeI64($l6 + 192, $t24);
$t25 = __loadI64($l14);
__storeI64($l6 + 136, $t25);
$t26 = __loadI64($l14 + 8);
__storeI64($l6 + 144, $t26);
$t27 = __loadI64($l14 + 16);
__storeI64($l6 + 152, $t27);
$t28 = __loadI64($l14 + 24);
__storeI64($l6 + 160, $t28);
__storeF64($l6 + 216, $l10);
__storeF64($l6 + 200, $l12);
$t29 = __loadF64($l2 + 16);
$l9 = $t29;
$t30 = __loadF64($l2);
$l11 = $t30;
$t31 = F252::run(($l0 + 1880) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF);
$l2 = $t31;
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 72, 0);
__storeI64($l6 + 80, 0);
__storeI32($l6 + 120, $l2);
__storeI32($l6 + 116, $l8);
__storeI32($l6 + 112, 0);
__storeI64($l6 + 88, -4167731427214848790);
__storeI32($l6 + 132, 0);
__storeI64($l6 + 124, 4294967295);
__storeF64($l6 + 48, $l7);
__storeI64($l6 + 104, -4167731427214848790);
__storeI64($l6 + 96, 0);
__storeF64($l6 + 56, (($l9 + ($l3 + $l11)) + $l12) + $l10);
F959::run($l0, ($l6 + 32) & 0xFFFFFFFF, $l1, $l4);
$t32 = __loadI32($l5);
$l2 = $t32;
do {
$t33 = __loadI64($l5 + 8);
$l15 = $t33;
$t34 = __loadI64($l5 + 16);
$l16 = $t34;
$t35 = __ltu64($l15, $l16);
if ($t35) { break 1; }
F68::run($l6, $l2, $l15, $l16, 104, 3197424817);
$t36 = __loadI32($l6);
$l2 = $t36;
$t37 = __loadI64($l6 + 8);
$l16 = $t37;
__storeI64($l5, 0);
__storeI64($l5 + 16, $l16);
__storeI32($l5, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, 104);
__storeI64($l5 + 8, __add64($l15, 1));
$__bloodpdfEngineG0 = ($l6 + 3168) & 0xFFFFFFFF;
return;
} while (false);
F41::run(157412587, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
