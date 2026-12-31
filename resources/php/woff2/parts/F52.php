<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F52 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l5 = 0;
do {
do {
$t0 = ((($l3 + 4294967295) & 0xFFFFFFFF) > 718);
if ($t0) { break 1; }
$l6 = ((((($l3 << (1 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$l7 = 4294967295;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t1 = __loadI3216U($l6);
$t2 = ($t1 === 65535);
if ($t2) { break 1; }
$t3 = ($l7 <= 4294967279);
if ($t3) { break 3; }
$l8 = ($l7 + 16) & 0xFFFFFFFF;
$l9 = ((__s32($l8) < __s32(8))) ? ((1 << ($l8 & 31)) & 0xFFFFFFFF) : 256;
$l10 = ($l7 + 16) & 0xFFFFFFFF;
$l6 = ((__s32($l10) > __s32(1))) ? $l10 : 1;
$l11 = ((__s32($l6) < __s32(8))) ? $l6 : 8;
$l12 = 128;
$l13 = 0;
$l14 = 1;
$l15 = 2;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t4 = __loadI3216U((($l4 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t4;
$t5 = ($l16 === 0);
if ($t5) { break 1; }
$l17 = ($l15 << (2 & 31)) & 0xFFFFFFFF;
$l18 = ($l9 - $l15) & 0xFFFFFFFF;
$l19 = ($l14 + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l5 = 0;
$l7 = ($l19 + $l3) & 0xFFFFFFFF;
$t6 = ($l7 >= 720);
if ($t6) { break 6; }
$l6 = (($l13 & 240) >> (4 & 31)) | ((($l13 & 15) << (4 & 31)) & 0xFFFFFFFF);
$l6 = (($l6 >> (2 & 31)) & 51) | ((($l6 & 51) << (2 & 31)) & 0xFFFFFFFF);
$l6 = (($l6 >> (1 & 31)) & 85) | ((($l6 & 85) << (1 & 31)) & 0xFFFFFFFF);
$t7 = ($l1 < $l6);
if ($t7) { break 6; }
$t8 = ($l18 >= (($l1 - $l6) & 0xFFFFFFFF));
if ($t8) { break 6; }
$t9 = __loadI3216U((($l2 + (($l7 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t9;
$l5 = (($l19 << (16 & 31)) & 0xFFFFFFFF) | $l14;
$l6 = ($l0 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l6, $l5);
$l6 = ($l6 + $l17) & 0xFFFFFFFF;
$l7 = ($l7 + $l15) & 0xFFFFFFFF;
$t10 = ($l18 >= $l7);
if ($t10) { continue 1; }
break;
}
$l13 = ($l13 + $l12) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t11 = $l16;
if ($t11) { continue 1; }
break;
}
} while (false);
do {
$t12 = ($l14 !== $l11);
if ($t12) { break 1; }
$l5 = 256;
do {
$t13 = ($l9 === 256);
if ($t13) { break 1; }
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l6 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
$t14 = ($l6 > $l1);
if ($t14) { break 9; }
do {
$t15 = ($l1 < $l9);
if ($t15) { break 1; }
$l7 = ($l1 - $l9) & 0xFFFFFFFF;
$t16 = ($l9 > $l7);
if ($t16) { break 3; }
do {
$l7 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t17 = ($l7 === 0);
if ($t17) { break 1; }
__copy($__bloodpdfWoff2M, ($l0 + $l7) & 0xFFFFFFFF, $l0, $l7);
} while (false);
$l7 = (int)(($l9 === 128));
$l9 = $l6;
$t18 = ($l7 === 0);
if ($t18) { continue 2; }
break 4;
} while (false);
break;
}
F32::run(1050693, 19, 1052288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l9, $l7, 1052304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = (__s32($l8) < __s32(9));
if ($t19) { break 5; }
$l20 = ($l4 + 18) & 0xFFFFFFFF;
$l11 = 128;
$l6 = 8;
$l14 = 0;
$l19 = 256;
$l9 = 256;
$l21 = 256;
$l18 = 2;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t20 = ($l6 === 15);
if ($t20) { break 2; }
$l17 = ($l18 << (2 & 31)) & 0xFFFFFFFF;
$l12 = ($l6 + 4294967281) & 0xFFFFFFFF;
$l8 = ($l6 + 4294967289) & 0xFFFFFFFF;
$l22 = (1 << ($l8 & 31)) & 0xFFFFFFFF;
$l23 = ($l6 + 1) & 0xFFFFFFFF;
$l24 = ($l4 + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = __loadI3216U($l24);
$l16 = $t21;
$l25 = (int)(($l6 === 14));
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t22 = $l16 & 65535;
if ($t22) { break 1; }
$l20 = ($l20 + 2) & 0xFFFFFFFF;
$l11 = $l11 >> (1 & 31);
$l18 = ($l18 << (1 & 31)) & 0xFFFFFFFF;
$l6 = $l23;
$l5 = $l21;
$t23 = ($l23 !== $l10);
if ($t23) { continue 3; }
break 9;
} while (false);
do {
$t24 = ($l19 !== 256);
if ($t24) { break 1; }
$l15 = $l23;
do {
$t25 = $l25;
if ($t25) { break 1; }
$l7 = $l20;
$l6 = $l23;
$l5 = $l22;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t26 = ($l6 === 16);
if ($t26) { break 12; }
do {
$t27 = __loadI3216U($l7);
$l5 = ($l5 - $t27) & 0xFFFFFFFF;
$t28 = (__s32($l5) >= __s32(1));
if ($t28) { break 1; }
$l15 = $l6;
break 3;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l5 = ($l5 << (1 & 31)) & 0xFFFFFFFF;
$l15 = 15;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t29 = ($l6 !== 15);
if ($t29) { continue 1; }
break;
}
} while (false);
$l5 = 0;
$l14 = ($l14 + $l9) & 0xFFFFFFFF;
$l6 = (($l13 & 240) >> (4 & 31)) | ((($l13 & 15) << (4 & 31)) & 0xFFFFFFFF);
$l6 = (($l6 >> (2 & 31)) & 51) | ((($l6 & 51) << (2 & 31)) & 0xFFFFFFFF);
$l6 = (($l6 >> (1 & 31)) & 85) | ((($l6 & 85) << (1 & 31)) & 0xFFFFFFFF);
$t30 = ($l14 < $l6);
if ($t30) { break 9; }
$l7 = ($l14 - $l6) & 0xFFFFFFFF;
$t31 = ($l7 > 65535);
if ($t31) { break 9; }
$t32 = ($l1 <= $l6);
if ($t32) { break 9; }
$l6 = ($l0 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l6 + 2, $l7);
__storeI328($l6, $l15);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = (1 << ((($l15 + 24) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
$l21 = ($l9 + $l21) & 0xFFFFFFFF;
$l19 = 0;
} while (false);
$l5 = 0;
$l7 = ($l12 + $l3) & 0xFFFFFFFF;
$t33 = ($l7 > 719);
if ($t33) { break 8; }
$l6 = (($l19 & 240) >> (4 & 31)) | ((($l19 & 15) << (4 & 31)) & 0xFFFFFFFF);
$l6 = (($l6 >> (2 & 31)) & 51) | ((($l6 & 51) << (2 & 31)) & 0xFFFFFFFF);
$l6 = ($l14 + ((($l6 >> (1 & 31)) & 85) | ((($l6 & 85) << (1 & 31)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t34 = ($l1 < $l6);
if ($t34) { break 8; }
$l15 = ($l9 - $l18) & 0xFFFFFFFF;
$t35 = ($l15 >= (($l1 - $l6) & 0xFFFFFFFF));
if ($t35) { break 8; }
$t36 = __loadI3216U((($l2 + (($l7 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t36;
$l5 = (($l12 << (16 & 31)) & 0xFFFFFFFF) | $l8;
$l6 = ($l0 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l6, $l5);
$l6 = ($l6 + $l17) & 0xFFFFFFFF;
$l7 = ($l7 + $l18) & 0xFFFFFFFF;
$t37 = ($l15 >= $l7);
if ($t37) { continue 1; }
break;
}
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
__storeI3216($l24, $l16);
$l19 = ($l19 + $l11) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F37::run(16, 16, 1052272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 << (1 & 31)) & 0xFFFFFFFF;
$l12 = $l12 >> (1 & 31);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t38 = ((($l3 + $l7) & 0xFFFFFFFF) < 720);
if ($t38) { continue 1; }
break;
}
} while (false);
$s0 = $l5;
return $s0;
} while (false);
return 0;
}
}
