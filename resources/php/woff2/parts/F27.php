<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F27 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l4 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t0 = __loadI32($l4);
$l5 = $t0;
$l6 = $l5 & 4294967288;
$l7 = $l5 & 3;
$t1 = ($l6 < (((($l7) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l8 = ($l1 + 39) & 0xFFFFFFFF;
do {
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = ($l6 > $l8);
if ($t3) { break 3; }
} while (false);
do {
$t4 = ($l2 < 9);
if ($t4) { break 1; }
$l9 = 0;
$t5 = __loadI32(0 + 1197376);
$l7 = ((((4294967248 - $t5) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$l2 = (($l2 > 16)) ? $l2 : 16;
$t6 = ($l3 >= ((((($l7 < 4294967232)) ? $l7 : 4294967232) - $l2) & 0xFFFFFFFF));
if ($t6) { break 10; }
$l6 = (($l3 < 11)) ? 16 : ((($l3 + 11) & 0xFFFFFFFF) & 4294967288);
$t7 = F1::run(((($l2 + $l6) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
$l7 = $t7;
$t8 = ($l7 === 0);
if ($t8) { break 10; }
$l5 = ($l7 + 4294967288) & 0xFFFFFFFF;
do {
$l10 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t9 = $l10 & $l7;
if ($t9) { break 1; }
$l2 = $l5;
break 9;
} while (false);
$l11 = ($l7 + 4294967292) & 0xFFFFFFFF;
$t10 = __loadI32($l11);
$l12 = $t10;
$l7 = (((($l10 + $l7) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l2 = ($l7 + ((((($l7 - $l5) & 0xFFFFFFFF) > 16)) ? 0 : $l2)) & 0xFFFFFFFF;
$l7 = ($l2 - $l5) & 0xFFFFFFFF;
$l10 = (($l12 & 4294967288) - $l7) & 0xFFFFFFFF;
do {
$t11 = (($l12 & 3) === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l2 + 4);
__storeI32($l2 + 4, ($l10 | ($t12 & 1)) | 2);
$l10 = ($l2 + $l10) & 0xFFFFFFFF;
$t13 = __loadI32($l10 + 4);
__storeI32($l10 + 4, $t13 | 1);
$t14 = __loadI32($l11);
__storeI32($l11, ($l7 | ($t14 & 1)) | 2);
$l10 = ($l5 + $l7) & 0xFFFFFFFF;
$t15 = __loadI32($l10 + 4);
__storeI32($l10 + 4, $t15 | 1);
F28::run($l5, $l7);
break 9;
} while (false);
$t16 = __loadI32($l5);
$l5 = $t16;
__storeI32($l2 + 4, $l10);
__storeI32($l2, ($l5 + $l7) & 0xFFFFFFFF);
break 8;
} while (false);
$l9 = 0;
$t17 = __loadI32(0 + 1197376);
$l8 = $t17;
$l1 = ((((4294967248 - $l8) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$t18 = ($l3 >= ((($l1 < 4294967232)) ? $l1 : 4294967232));
if ($t18) { break 9; }
$l1 = (($l3 < 11)) ? 16 : ((($l3 + 11) & 0xFFFFFFFF) & 4294967288);
$l2 = ($l0 + 4294967288) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t19 = ($l7 === 0);
if ($t19) { break 1; }
$l7 = ($l2 + $l6) & 0xFFFFFFFF;
$t20 = ($l6 >= $l1);
if ($t20) { break 4; }
$t21 = __loadI32(0 + 1197352);
$t22 = ($l7 === $t21);
if ($t22) { break 5; }
$t23 = __loadI32(0 + 1197348);
$t24 = ($l7 === $t23);
if ($t24) { break 3; }
$t25 = __loadI32($l7 + 4);
$l5 = $t25;
$t26 = $l5 & 2;
if ($t26) { break 11; }
$l8 = $l5 & 4294967288;
$l5 = ($l8 + $l6) & 0xFFFFFFFF;
$t27 = ($l5 < $l1);
if ($t27) { break 11; }
F29::run($l7, $l8);
$l7 = ($l5 - $l1) & 0xFFFFFFFF;
$t28 = ($l7 < 16);
if ($t28) { break 2; }
$t29 = __loadI32($l4);
__storeI32($l4, ($l1 | ($t29 & 1)) | 2);
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l7 | 3);
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t30 = __loadI32($l5 + 4);
__storeI32($l5 + 4, $t30 | 1);
F28::run($l1, $l7);
break 9;
} while (false);
$t31 = ($l1 < 256);
if ($t31) { break 10; }
$t32 = ($l6 <= $l1);
if ($t32) { break 10; }
$t33 = ($l2 === 0);
if ($t33) { break 10; }
$t34 = ((($l6 - $l1) & 0xFFFFFFFF) <= (($l8 << (1 & 31)) & 0xFFFFFFFF));
if ($t34) { break 9; }
break 10;
} while (false);
$t35 = __loadI32($l4);
__storeI32($l4, ($l5 | ($t35 & 1)) | 2);
$l1 = ($l2 + $l5) & 0xFFFFFFFF;
$t36 = __loadI32($l1 + 4);
__storeI32($l1 + 4, $t36 | 1);
break 7;
} while (false);
$t37 = __loadI32(0 + 1197340);
$l7 = ($t37 + $l6) & 0xFFFFFFFF;
$t38 = ($l7 < $l1);
if ($t38) { break 8; }
do {
do {
$l6 = ($l7 - $l1) & 0xFFFFFFFF;
$t39 = ($l6 > 15);
if ($t39) { break 1; }
__storeI32($l4, (($l5 & 1) | $l7) | 2);
$l1 = ($l2 + $l7) & 0xFFFFFFFF;
$t40 = __loadI32($l1 + 4);
__storeI32($l1 + 4, $t40 | 1);
$l6 = 0;
$l1 = 0;
break 2;
} while (false);
__storeI32($l4, ($l1 | ($l5 & 1)) | 2);
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l6 | 1);
$l7 = ($l2 + $l7) & 0xFFFFFFFF;
__storeI32($l7, $l6);
$t41 = __loadI32($l7 + 4);
__storeI32($l7 + 4, $t41 & 4294967294);
} while (false);
__storeI32(0 + 1197348, $l1);
__storeI32(0 + 1197340, $l6);
break 6;
} while (false);
$l6 = ($l6 - $l1) & 0xFFFFFFFF;
$t42 = ($l6 <= 15);
if ($t42) { break 5; }
__storeI32($l4, ($l1 | ($l5 & 1)) | 2);
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l6 | 3);
$t43 = __loadI32($l7 + 4);
__storeI32($l7 + 4, $t43 | 1);
F28::run($l1, $l6);
break 5;
} while (false);
$t44 = __loadI32(0 + 1197344);
$l7 = ($t44 + $l6) & 0xFFFFFFFF;
$t45 = ($l7 > $l1);
if ($t45) { break 3; }
break 6;
} while (false);
F26::run(1053684, 46, 1053732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1053748, 46, 1053796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4, ($l1 | ($l5 & 1)) | 2);
$l5 = ($l2 + $l1) & 0xFFFFFFFF;
$l1 = ($l7 - $l1) & 0xFFFFFFFF;
__storeI32($l5 + 4, $l1 | 1);
__storeI32(0 + 1197344, $l1);
__storeI32(0 + 1197352, $l5);
} while (false);
$t46 = ($l2 === 0);
if ($t46) { break 2; }
} while (false);
$s0 = $l0;
return $s0;
} while (false);
$t47 = F1::run($l3);
$l1 = $t47;
$t48 = ($l1 === 0);
if ($t48) { break 3; }
do {
$t49 = __loadI32($l4);
$l2 = $t49;
$l2 = ((($l2 & 3) ? 4294967292 : 4294967288) + ($l2 & 4294967288)) & 0xFFFFFFFF;
$l3 = (($l2 < $l3)) ? $l2 : $l3;
$t50 = ($l3 === 0);
if ($t50) { break 1; }
__copy($__bloodpdfWoff2M, $l1, $l0, $l3);
} while (false);
$l9 = $l1;
break 2;
} while (false);
do {
$t51 = __loadI32($l2 + 4);
$l7 = $t51;
$t52 = (($l7 & 3) === 0);
if ($t52) { break 1; }
$l5 = $l7 & 4294967288;
$t53 = ($l5 <= (($l6 + 16) & 0xFFFFFFFF));
if ($t53) { break 1; }
__storeI32($l2 + 4, ($l6 | ($l7 & 1)) | 2);
$l7 = ($l2 + $l6) & 0xFFFFFFFF;
$l6 = ($l5 - $l6) & 0xFFFFFFFF;
__storeI32($l7 + 4, $l6 | 3);
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t54 = __loadI32($l5 + 4);
__storeI32($l5 + 4, $t54 | 1);
F28::run($l7, $l6);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t55 = ($l2 === 0);
if ($t55) { break 2; }
do {
$l3 = (($l1 < $l3)) ? $l1 : $l3;
$t56 = ($l3 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfWoff2M, $l2, $l0, $l3);
} while (false);
$t57 = __loadI32($l4);
$l3 = $t57;
$l7 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t58 = ($l7 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t58) { break 3; }
do {
$t59 = $l3;
if ($t59) { break 1; }
$l9 = $l2;
break 2;
} while (false);
$l9 = $l2;
$t60 = ($l7 > $l8);
if ($t60) { break 4; }
} while (false);
F25::run($l0);
} while (false);
$s0 = $l9;
return $s0;
} while (false);
F26::run(1053684, 46, 1053732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1053748, 46, 1053796);
throw new \RuntimeException('wasm trap: unreachable');
}
}
