<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1442 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = $l3 & 255;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t0 = ($l2 === $l15);
if ($t0) { break 1; }
$t1 = __loadI328U((($l14 + 55) & 0xFFFFFFFF));
$l16 = $t1;
$t2 = __loadI328U((($l14 + 51) & 0xFFFFFFFF));
$l17 = $t2;
$t3 = __loadI328U((($l14 + 50) & 0xFFFFFFFF));
$l18 = $t3;
$t4 = __loadF64((($l14 + 40) & 0xFFFFFFFF));
$l19 = $t4;
$t5 = __loadF64($l14);
$l20 = $t5;
$l21 = 0.0;
do {
do {
do {
do {
do {
do {
$t6 = __loadI328U((($l14 + 48) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 3; } elseif ($t7 === 3) { break 10; } elseif ($t7 === 4) { break 4; } elseif ($t7 === 5) { break 10; } elseif ($t7 === 6) { break 10; } elseif ($t7 === 7) { break 5; } else { break 10; }
} while (false);
$t8 = F621::run($l20);
$l21 = $t8;
break 9;
} while (false);
$t9 = ($l8 === 0);
if ($t9) { break 8; }
$l21 = (__fdiv($l20, (100.0))) * $l4;
break 8;
} while (false);
$t10 = ($l8 === 0);
if ($t10) { break 5; }
$t11 = F152::run(0.0, $l20 + ((__fdiv($l19, (100.0))) * $l4));
$l21 = $t11;
break 7;
} while (false);
$t12 = __loadI328U((($l14 + 54) & 0xFFFFFFFF));
$l22 = $t12;
$t13 = __loadF64((($l14 + 24) & 0xFFFFFFFF));
$l21 = $t13;
$t14 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l20 = $t14;
$t15 = __loadF64((($l14 + 16) & 0xFFFFFFFF));
$t16 = __loadF64((($l14 + 32) & 0xFFFFFFFF));
F1468::run(($l6 + 16) & 0xFFFFFFFF, $l16, $t15, $t16, $l3, $l4);
$t17 = __loadI64($l6 + 16);
$t18 = ($t17 !== 1);
if ($t18) { break 2; }
$t19 = __loadI64($l6 + 24);
$l21 = \unpack('e', \pack('q', $t19))[1];
break 6;
} while (false);
$t20 = (($l16 & 255) !== 3);
if ($t20) { break 4; }
$t21 = ($l8 === 0);
if ($t21) { break 3; }
$t22 = F152::run(0.0, $l20 + ((__fdiv($l19, (100.0))) * $l4));
$l21 = $t22;
break 5;
} while (false);
F1468::run($l6, $l22, $l20, $l21, $l3, $l4);
$t23 = __loadF64($l6 + 8);
$t24 = __loadI64($l6);
$l21 = (($t24 === 1)) ? $t23 : (0.0);
break 4;
} while (false);
$l23 = 1;
do {
$t25 = ($l9 === 0);
if ($t25) { break 1; }
$l23 = 1;
$t26 = (($l3 & 255) === 0);
if ($t26) { break 1; }
$t27 = F152::run(0.0, $l5 + (($l4 - $l12) - ($l5 * (__u64tof((__sub64((__add64($l2, $l11)), $l7)))))));
$t28 = F152::run(1.0, $l10 + ($l5 * (__u64tof($l9))));
$l15 = __sat_u64((__fdiv(($t27 + (0.001)), $t28)));
$l15 = (__ltu64(1, $l15)) ? $l15 : 1;
$l23 = (__ltu64($l15, 64)) ? $l15 : 64;
} while (false);
$l9 = 0;
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 104, 0);
__storeI64($l6 + 112, 0);
$l8 = ($l1 + 51) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (__ltu64($l2, $l9)) ? $l9 : $l2;
$l18 = ((($l9 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l14 = ($l8 + $l18) & 0xFFFFFFFF;
$l17 = ($l1 + $l18) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t29 = ($l15 === $l9);
if ($t29) { break 1; }
$t30 = __loadI328U((($l17 + 51) & 0xFFFFFFFF));
$l18 = $t30;
do {
do {
$t31 = __loadI328U((($l17 + 50) & 0xFFFFFFFF));
$t32 = $t31 & 1;
if ($t32) { break 1; }
$t33 = (($l18 & 1) === 0);
if ($t33) { break 2; }
} while (false);
$l16 = $l18 | $l16;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t34 = ($l2 !== $l7);
if ($t34) { break 1; }
$l7 = $l2;
break 7;
} while (false);
do {
$t35 = __loadI328U((($l14 + 4294967295) & 0xFFFFFFFF));
$t36 = $t35;
if ($t36) { break 1; }
$t37 = __loadI328U($l14);
$t38 = ($t37 !== 1);
if ($t38) { break 7; }
} while (false);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t39 = __loadI64($l6 + 128);
$t40 = !__ltu64(255, $t39);
if ($t40) { break 2; }
} while (false);
$t41 = __loadI64($l6 + 136);
__storeI64($l0 + 16, $t41);
$t42 = __loadI64($l6 + 128);
__storeI64($l0 + 8, $t42);
$t43 = __loadI64($l6 + 120);
__storeI64($l0, $t43);
$t44 = __loadI64($l6 + 96);
__storeI64($l0 + 24, $t44);
$t45 = __loadI64($l6 + 104);
__storeI64($l0 + 32, $t45);
$t46 = __loadI64($l6 + 112);
__storeI64($l0 + 40, $t46);
__storeI328($l0 + 48, $l16 & 1);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
return;
} while (false);
F1833::run(($l6 + 120) & 0xFFFFFFFF, $l17);
F908::run(($l6 + 96) & 0xFFFFFFFF, 0);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$l17 = ($l17 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l11 === $l23);
if ($t47) { break 2; }
$l11 = __add64($l11, 1);
$t48 = __loadI64($l6 + 128);
$l13 = $t48;
$t49 = __ltu64(255, $l13);
if ($t49) { break 2; }
$l14 = $l17;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = !__ltu64($l15, $l7);
if ($t50) { continue 2; }
$t51 = __ltu64(255, $l13);
if ($t51) { continue 2; }
__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
__storeI3216($l6 + 82, 0);
F1833::run(($l6 + 120) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
F908::run(($l6 + 96) & 0xFFFFFFFF, $l18);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$t52 = __loadI64($l6 + 128);
$l13 = $t52;
continue 1;
}
break;
}
} while (false);
$l9 = $l7;
continue 1;
}
} while (false);
$t53 = F152::run(0.0, $l20);
$l21 = $t53;
break 2;
} while (false);
$t54 = __loadI328U((($l14 + 56) & 0xFFFFFFFF));
$l16 = $t54 & 1;
$l21 = ($l16) ? (0.0) : $l20;
$t55 = ($l16 === 0);
if ($t55) { break 1; }
$t56 = ($l8 === 0);
if ($t56) { break 1; }
$l21 = (__fdiv($l20, (100.0))) * $l4;
} while (false);
do {
do {
$t57 = $l18 & 1;
if ($t57) { break 1; }
$t58 = (($l17 & 1) === 0);
if ($t58) { break 2; }
} while (false);
$l7 = __add64($l15, 1);
$l9 = __add64($l9, 1);
$l10 = $l10 + $l21;
$l11 = $l13;
continue 3;
} while (false);
$l15 = __add64($l15, 1);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l12 = $l12 + $l21;
continue 1;
}
break;
}
}
}
