<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F126 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
$t0 = __loadI32($l0 + 948);
$l3 = $t0;
$t1 = __loadI32($l0 + 2828);
$l4 = $t1;
$t2 = __loadI32($l0 + 940);
$l5 = $t2;
$t3 = __loadI32($l0 + 936);
$l6 = $t3;
$t4 = __loadI328U($l0 + 3204);
$l7 = $t4;
$t5 = __loadI32($l0 + 2760);
$l8 = $t5;
$t6 = __loadI328U($l0 + 3197);
$l9 = $t6;
$t7 = __loadI32($l0 + 944);
$l10 = $t7;
$l11 = $l10;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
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
do {
$t8 = $l9 & 255;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 10; } elseif ($t8 === 5) { break 5; } elseif ($t8 === 6) { break 6; } elseif ($t8 === 7) { break 7; } else { break 1; }
} while (false);
do {
$t9 = $l5;
if ($t9) { break 1; }
$l9 = 2;
$t10 = ($l3 === 0);
if ($t10) { break 16; }
$t11 = ($l11 >= $l2);
if ($t11) { break 16; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$t12 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l6 = $l6 | $t12;
$l5 = 8;
$l11 = $l10;
} while (false);
$l4 = 0;
__storeI3216($l0 + 3202, 0);
__storeI32($l0 + 2828, 0);
$l9 = $l6 & 1;
__storeI328($l0 + 3201, $l9);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l6 >> (1 & 31);
__storeI32($l0 + 936, $l6);
$l9 = (2 - $l9) & 0xFFFFFFFF;
break 11;
} while (false);
do {
do {
$t13 = ($l5 === 0);
if ($t13) { break 1; }
$l9 = $l6;
break 2;
} while (false);
$l9 = 2;
$t14 = ($l3 === 0);
if ($t14) { break 15; }
$t15 = ($l11 >= $l2);
if ($t15) { break 15; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$t16 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l9 = $l6 | $t16;
$l5 = 8;
$l11 = $l10;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l9 >> (1 & 31);
__storeI32($l0 + 936, $l6);
$t17 = $l9 & 1;
if ($t17) { break 15; }
$l9 = 2;
break 10;
} while (false);
do {
do {
$t18 = ($l5 <= 1);
if ($t18) { break 1; }
$l12 = $l6;
$l9 = $l5;
break 2;
} while (false);
$l9 = 2;
$t19 = ($l3 === 0);
if ($t19) { break 14; }
$t20 = ($l11 >= $l2);
if ($t20) { break 14; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$l9 = $l5 | 8;
$t21 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l12 = (($t21 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l11 = $l10;
} while (false);
$l8 = 0;
__storeI32($l0 + 2760, 0);
$l5 = ($l9 + 4294967294) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l12 >> (2 & 31);
__storeI32($l0 + 936, $l6);
$l9 = 3;
$l12 = $l12 & 3;
$l7 = $l12 | 4;
__storeI328($l0 + 3204, $l7);
$t22 = ($l12 !== 3);
if ($t22) { break 9; }
__storeI328($l0 + 3203, 1);
$l9 = 5;
break 9;
} while (false);
$l13 = $l7 & 255;
$t23 = (__s32($l8) < __s32($l13));
if ($t23) { break 7; }
$l9 = 4;
break 8;
} while (false);
do {
do {
$t24 = ($l5 === 0);
if ($t24) { break 1; }
$l9 = $l6;
break 2;
} while (false);
$l9 = 2;
$t25 = ($l3 === 0);
if ($t25) { break 12; }
$t26 = ($l11 >= $l2);
if ($t26) { break 12; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$t27 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l9 = $l6 | $t27;
$l5 = 8;
$l11 = $l10;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l9 >> (1 & 31);
__storeI32($l0 + 936, $l6);
$t28 = (($l9 & 1) === 0);
if ($t28) { break 4; }
$s0 = 4294967294;
return $s0;
} while (false);
do {
do {
$t29 = ($l5 <= 1);
if ($t29) { break 1; }
$l9 = $l6;
$l12 = $l5;
break 2;
} while (false);
$l9 = 2;
$t30 = ($l3 === 0);
if ($t30) { break 11; }
$t31 = ($l11 >= $l2);
if ($t31) { break 11; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$l12 = $l5 | 8;
$t32 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l9 = (($t32 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l11 = $l10;
} while (false);
$l5 = ($l12 + 4294967294) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l9 >> (2 & 31);
__storeI32($l0 + 936, $l6);
$l7 = $l9 & 3;
$t33 = $l7;
if ($t33) { break 2; }
__storeI328($l0 + 3197, 0);
$s0 = 1;
return $s0;
} while (false);
$l9 = 4;
$l14 = $l7 & 255;
$t34 = (__s32($l8) >= __s32($l14));
if ($t34) { break 5; }
$l15 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l8 << (3 & 31)) & 0xFFFFFFFF;
$l13 = $l8;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t35 = ($l5 <= 7);
if ($t35) { break 1; }
$l12 = $l6;
$l17 = $l5;
break 2;
} while (false);
$t36 = ($l3 === 0);
if ($t36) { break 2; }
$t37 = ($l11 >= $l2);
if ($t37) { break 2; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$l17 = $l5 | 8;
$t38 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l12 = (($t38 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l11 = $l10;
} while (false);
$l5 = ($l17 + 4294967288) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l12 >> (8 & 31);
__storeI32($l0 + 936, $l6);
$l12 = $l12 & 255;
$t39 = ($l14 < 2);
if ($t39) { break 2; }
$t40 = $l12;
if ($t40) { break 2; }
$t41 = ($l15 !== $l13);
if ($t41) { break 2; }
$s0 = 4294967293;
return $s0;
} while (false);
__storeI32($l0 + 2760, $l13);
break 10;
} while (false);
$l4 = $l4 | (($l12 << (($l16 & 24) & 31)) & 0xFFFFFFFF);
__storeI32($l0 + 2828, $l4);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t42 = ($l14 !== $l13);
if ($t42) { continue 1; }
break 6;
}
} while (false);
__storeI328($l0 + 3204, $l7);
$l9 = 7;
break 4;
} while (false);
$l9 = 6;
break 3;
} while (false);
do {
$t43 = __loadI328U($l0 + 3201);
$t44 = __loadI328U($l0 + 3203);
$t45 = $t43 | $t44;
if ($t45) { break 1; }
do {
$t46 = $l5;
if ($t46) { break 1; }
$l9 = 2;
$t47 = ($l3 === 0);
if ($t47) { break 8; }
$t48 = ($l10 >= $l2);
if ($t48) { break 8; }
__storeI32($l0 + 948, ($l3 + 4294967295) & 0xFFFFFFFF);
__storeI32($l0 + 944, ($l10 + 1) & 0xFFFFFFFF);
$t49 = __loadI328U((($l1 + $l10) & 0xFFFFFFFF));
$l6 = $l6 | $t49;
$l5 = 8;
} while (false);
__storeI328($l0 + 3202, $l6 & 1);
__storeI32($l0 + 940, ($l5 + 4294967295) & 0xFFFFFFFF);
__storeI32($l0 + 936, $l6 >> (1 & 31));
} while (false);
__storeI328($l0 + 3197, 0);
__storeI32($l0 + 2828, ($l4 + 1) & 0xFFFFFFFF);
$s0 = 1;
return $s0;
} while (false);
$l17 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$l16 = $l8;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t50 = ($l5 <= 3);
if ($t50) { break 1; }
$l9 = $l6;
$l14 = $l5;
break 2;
} while (false);
$t51 = ($l3 === 0);
if ($t51) { break 5; }
$t52 = ($l11 >= $l2);
if ($t52) { break 5; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 948, $l3);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 944, $l10);
$l14 = $l5 | 8;
$t53 = __loadI328U((($l1 + $l11) & 0xFFFFFFFF));
$l9 = (($t53 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l11 = $l10;
} while (false);
$l5 = ($l14 + 4294967292) & 0xFFFFFFFF;
__storeI32($l0 + 940, $l5);
$l6 = $l9 >> (4 & 31);
__storeI32($l0 + 936, $l6);
$l9 = $l9 & 15;
do {
$t54 = ($l13 < 5);
if ($t54) { break 1; }
$t55 = $l9;
if ($t55) { break 1; }
$t56 = ($l17 !== $l16);
if ($t56) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
$l4 = $l4 | (($l9 << (($l12 & 28) & 31)) & 0xFFFFFFFF);
__storeI32($l0 + 2828, $l4);
$l9 = 4;
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t57 = ($l13 !== $l16);
if ($t57) { continue 1; }
break;
}
} while (false);
__storeI328($l0 + 3197, $l9);
continue 1;
}
} while (false);
__storeI32($l0 + 2760, $l16);
} while (false);
$l9 = 2;
} while (false);
$s0 = $l9;
return $s0;
} while (false);
__storeI328($l0 + 3197, 0);
return 1;
}
}
