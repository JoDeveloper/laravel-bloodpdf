<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F970 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = ($l2 <= (0.0));
if ($t0) { break 1; }
$t1 = (((int)(($l3 <= (0.0)))) === 0);
if ($t1) { break 2; }
} while (false);
__storeI64($l0 + 40, -4647714812233515008);
__storeI64($l0 + 32, -4647714812233515008);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F971::run($l4, $l1, $l2, $l3);
$t2 = __loadF32($l4 + 44);
$l5 = $t2;
$l1 = (int)(($l5 < (0.0)));
$l6 = $l5;
$t3 = __loadF64($l4 + 24);
$l7 = $t3;
$t4 = __loadF32($l4 + 40);
$l5 = $t4;
$t5 = __loadF64($l4 + 16);
$l8 = $t5;
$t6 = __loadF32($l4 + 36);
$l9 = $t6;
$t7 = __loadF32($l4 + 32);
$l10 = $t7;
$l11 = (int)(($l10 < (0.0)));
$l12 = $l10;
$l13 = 1.0;
do {
$t8 = __loadF64($l4);
$l14 = $t8;
$t9 = __loadF64($l4 + 8);
$l15 = $t9;
$l16 = $l14 + $l15;
$t10 = (((int)(($l16 > (0.0)))) === 0);
if ($t10) { break 1; }
$l13 = 1.0;
$l16 = __fdiv($l2, $l16);
$t11 = ($l16 > (1.0));
if ($t11) { break 1; }
$l17 = \unpack('q', \pack('e', $l16))[1];
$t12 = __ltu64(9218868437227405312, ($l17 & 9223372036854775807));
if ($t12) { break 1; }
$l13 = (($l16 < (1.0))) ? $l16 : (\unpack('e', \pack('q', ($l17 | 4607182418800017408)))[1]);
} while (false);
$l18 = (int)(($l5 < (0.0)));
$l16 = $l5;
$l19 = (int)(($l9 < (0.0)));
$l20 = $l9;
$l6 = ($l1) ? $l7 : $l6;
$l12 = ($l11) ? $l14 : $l12;
do {
$l21 = $l7 + $l8;
$t13 = (((int)(($l21 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = F54::run($l13, __fdiv($l2, $l21));
$l13 = $t14;
} while (false);
$l2 = ($l18) ? $l8 : $l16;
$l16 = ($l19) ? $l15 : $l20;
do {
$l20 = $l12 + $l6;
$t15 = (((int)(($l20 > (0.0)))) === 0);
if ($t15) { break 1; }
$t16 = F54::run($l13, __fdiv($l3, $l20));
$l13 = $t16;
} while (false);
do {
$l20 = $l16 + $l2;
$t17 = (((int)(($l20 > (0.0)))) === 0);
if ($t17) { break 1; }
$t18 = F54::run($l13, __fdiv($l3, $l20));
$l13 = $t18;
} while (false);
__storeF64($l0 + 24, $l13 * $l7);
__storeF64($l0 + 16, $l13 * $l8);
__storeF64($l0 + 8, $l13 * $l15);
__storeF64($l0, $l13 * $l14);
__storeF32($l0 + 44, __f32(($l6 * $l13)));
__storeF32($l0 + 40, __f32(($l2 * $l13)));
__storeF32($l0 + 36, __f32(($l16 * $l13)));
__storeF32($l0 + 32, __f32(($l12 * $l13)));
} while (false);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 0);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
