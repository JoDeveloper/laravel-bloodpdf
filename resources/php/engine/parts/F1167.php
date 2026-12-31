<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1167 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadF64($l1 + 16);
$l5 = $t0;
$t1 = ($l5 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 24);
$l6 = $t2;
$t3 = ($l6 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l1 + 8);
$l7 = ($l3 - $t4) - $l6;
$t5 = __loadF64($l1);
$l8 = $t5;
F971::run(($l4 + 272) & 0xFFFFFFFF, $l2, $l5, $l6);
do {
do {
$t6 = F1042::run(($l4 + 272) & 0xFFFFFFFF);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
F94::run($l0, $l8);
F88::run($l0, 32);
F94::run($l0, $l7);
F88::run($l0, 32);
F94::run($l0, $l5);
F88::run($l0, 32);
F94::run($l0, $l6);
__storeI32($l4 + 248, 306917);
$l9 = 4;
$l1 = ($l4 + 248) & 0xFFFFFFFF;
break 2;
} while (false);
$t8 = __loadF64($l4 + 296);
$l3 = $t8;
$l10 = (($l3 > (0.0))) ? $l3 : (0.0);
$t9 = __loadF64($l4 + 288);
$l3 = $t9;
$l11 = (($l3 > (0.0))) ? $l3 : (0.0);
$t10 = __loadF32($l4 + 316);
$l12 = $t10;
$l12 = (($l12 > (0.0))) ? $l12 : (0.0);
$t11 = __loadF32($l4 + 312);
$l13 = $t11;
$l1 = (int)(($l13 > (0.0)));
$t12 = __loadF32($l4 + 308);
$l14 = $t12;
$l2 = (int)(($l14 > (0.0)));
$t13 = __loadF32($l4 + 304);
$l15 = $t13;
$l15 = (($l15 > (0.0))) ? $l15 : (0.0);
$l3 = 1.0;
do {
$t14 = __loadF64($l4 + 272);
$l16 = $t14;
$l17 = (($l16 > (0.0))) ? $l16 : (0.0);
$t15 = __loadF64($l4 + 280);
$l16 = $t15;
$l18 = (($l16 > (0.0))) ? $l16 : (0.0);
$l16 = $l17 + $l18;
$t16 = (((int)(($l16 > $l5))) === 0);
if ($t16) { break 1; }
$l3 = 1.0;
$l16 = __fdiv($l5, $l16);
$t17 = ($l16 > (1.0));
if ($t17) { break 1; }
$l9 = \unpack('q', \pack('e', $l16))[1];
$t18 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t18) { break 1; }
$l3 = (($l16 < (1.0))) ? $l16 : (\unpack('e', \pack('q', ($l9 | 4607182418800017408)))[1]);
} while (false);
$l13 = ($l1) ? $l13 : (0.0);
$l14 = ($l2) ? $l14 : (0.0);
$l19 = $l12;
$l20 = $l15;
do {
$l16 = $l11 + $l10;
$t19 = (((int)(($l16 > $l5))) === 0);
if ($t19) { break 1; }
$t20 = F54::run($l3, __fdiv($l5, $l16));
$l3 = $t20;
} while (false);
$l16 = $l13;
$l21 = $l14;
do {
$l22 = $l20 + $l19;
$t21 = (((int)(($l22 > $l6))) === 0);
if ($t21) { break 1; }
$t22 = F54::run($l3, __fdiv($l6, $l22));
$l3 = $t22;
} while (false);
do {
$l22 = $l21 + $l16;
$t23 = (((int)(($l22 > $l6))) === 0);
if ($t23) { break 1; }
$t24 = F54::run($l3, __fdiv($l6, $l22));
$l3 = $t24;
} while (false);
$l17 = $l17 * $l3;
$l22 = $l8 + $l17;
$l6 = $l6 + $l7;
F109::run($l0, $l22, $l6);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 232, 3);
__storeI32($l4 + 228, 0);
__storeI32($l4 + 224, 306805);
F89::run($l0, ($l4 + 224) & 0xFFFFFFFF);
$l5 = $l8 + $l5;
$l18 = $l18 * $l3;
$l23 = $l5 - $l18;
F109::run($l0, $l23, $l6);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, 3);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, 306809);
F89::run($l0, ($l4 + 200) & 0xFFFFFFFF);
$l16 = $l3 * $l16;
$l11 = $l11 * $l3;
do {
$t25 = (((int)(($l18 > (0.0)))) === 0);
if ($t25) { break 1; }
$l21 = $l3 * $l21;
$t26 = (((int)(($l21 > (0.0)))) === 0);
if ($t26) { break 1; }
F109::run($l0, $l23 + ($l18 * (0.5522847498)), $l6);
F88::run($l0, 32);
$l18 = $l6 - $l21;
F109::run($l0, $l5, $l18 + ($l21 * (0.5522847498)));
F88::run($l0, 32);
F109::run($l0, $l5, $l18);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 184, 3);
__storeI32($l4 + 180, 0);
__storeI32($l4 + 176, 307283);
F89::run($l0, ($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l10 = $l10 * $l3;
$l21 = $l7 + $l16;
F109::run($l0, $l5, $l21);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, 3);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, 306809);
F89::run($l0, ($l4 + 152) & 0xFFFFFFFF);
do {
$t27 = (((int)(($l11 > (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = (((int)(($l16 > (0.0)))) === 0);
if ($t28) { break 1; }
F109::run($l0, $l5, $l21 - ($l16 * (0.5522847498)));
F88::run($l0, 32);
$l5 = $l5 - $l11;
F109::run($l0, $l5 + ($l11 * (0.5522847498)), $l7);
F88::run($l0, 32);
F109::run($l0, $l5, $l7);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 3);
__storeI32($l4 + 132, 0);
__storeI32($l4 + 128, 307283);
F89::run($l0, ($l4 + 128) & 0xFFFFFFFF);
} while (false);
$l5 = $l3 * $l20;
$l16 = $l8 + $l10;
F109::run($l0, $l16, $l7);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 3);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, 306809);
F89::run($l0, ($l4 + 104) & 0xFFFFFFFF);
do {
$t29 = (((int)(($l10 > (0.0)))) === 0);
if ($t29) { break 1; }
$l3 = $l3 * $l19;
$t30 = (((int)(($l3 > (0.0)))) === 0);
if ($t30) { break 1; }
F109::run($l0, $l16 - ($l10 * (0.5522847498)), $l7);
F88::run($l0, 32);
$l7 = $l7 + $l3;
F109::run($l0, $l8, $l7 - ($l3 * (0.5522847498)));
F88::run($l0, 32);
F109::run($l0, $l8, $l7);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 88, 3);
__storeI32($l4 + 84, 0);
__storeI32($l4 + 80, 307283);
F89::run($l0, ($l4 + 80) & 0xFFFFFFFF);
} while (false);
$l3 = $l6 - $l5;
F109::run($l0, $l8, $l3);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 3);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 306809);
F89::run($l0, ($l4 + 56) & 0xFFFFFFFF);
do {
$t31 = (((int)(($l17 > (0.0)))) === 0);
if ($t31) { break 1; }
$t32 = (((int)(($l5 > (0.0)))) === 0);
if ($t32) { break 1; }
F109::run($l0, $l8, $l3 + ($l5 * (0.5522847498)));
F88::run($l0, 32);
F109::run($l0, $l22 - ($l17 * (0.5522847498)), $l6);
F88::run($l0, 32);
F109::run($l0, $l22, $l6);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 3);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 307283);
F89::run($l0, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 8, 306889);
$l9 = 2;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, $l9);
__storeI32($l1 + 4, 0);
F89::run($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
}
}
