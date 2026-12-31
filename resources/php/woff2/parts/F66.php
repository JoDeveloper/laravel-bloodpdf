<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F66 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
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
$t0 = __loadI32($l0 + 4);
$l2 = $t0;
$t1 = __loadI32($l0);
$l3 = $t1;
do {
do {
$t2 = __loadI32($l1 + 8);
$l4 = $t2;
$t3 = (($l4 & 402653184) === 0);
if ($t3) { break 1; }
do {
do {
$t4 = $l4 & 268435456;
if ($t4) { break 1; }
do {
$t5 = ($l2 < 16);
if ($t5) { break 1; }
$l5 = (($l3 + 3) & 0xFFFFFFFF) & 4294967292;
$l6 = ($l3 - $l5) & 0xFFFFFFFF;
$l7 = ($l2 + $l6) & 0xFFFFFFFF;
$l8 = $l7 & 3;
$l9 = 0;
$l10 = 0;
do {
$t6 = ($l3 === $l5);
if ($t6) { break 1; }
$l10 = 0;
$l0 = $l3;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t7 = __loadI328S($l0);
$l10 = ($l10 + ((int)((__s32($t7) > __s32(4294967231))))) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t8 = $l6;
if ($t8) { continue 1; }
break;
}
} while (false);
do {
$t9 = ($l8 === 0);
if ($t9) { break 1; }
$l0 = ($l5 + ($l7 & 2147483644)) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t10 = __loadI328S($l0);
$l9 = ($l9 + ((int)((__s32($t10) > __s32(4294967231))))) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t11 = $l8;
if ($t11) { continue 1; }
break;
}
} while (false);
$l6 = $l7 >> (2 & 31);
$l10 = ($l9 + $l10) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l7 = $l5;
$t12 = ($l6 === 0);
if ($t12) { break 4; }
$l11 = (($l6 < 192)) ? $l6 : 192;
$l12 = $l11 & 3;
do {
do {
$l13 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l0 = $l13 & 1008;
$t13 = $l0;
if ($t13) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l5 = ($l7 + $l0) & 0xFFFFFFFF;
$l9 = 0;
$l0 = $l7;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t14 = __loadI32((($l0 + 12) & 0xFFFFFFFF));
$l8 = $t14;
$t15 = __loadI32((($l0 + 8) & 0xFFFFFFFF));
$t16 = ((($l8 ^ 4294967295) >> (7 & 31)) | ($l8 >> (6 & 31))) & 16843009;
$l8 = $t15;
$t17 = __loadI32((($l0 + 4) & 0xFFFFFFFF));
$t18 = ((($l8 ^ 4294967295) >> (7 & 31)) | ($l8 >> (6 & 31))) & 16843009;
$l8 = $t17;
$t19 = __loadI32($l0);
$t20 = ((($l8 ^ 4294967295) >> (7 & 31)) | ($l8 >> (6 & 31))) & 16843009;
$l8 = $t19;
$l9 = ($t16 + (($t18 + (($t20 + (((((($l8 ^ 4294967295) >> (7 & 31)) | ($l8 >> (6 & 31))) & 16843009) + $l9) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$t21 = ($l0 !== $l5);
if ($t21) { continue 1; }
break;
}
} while (false);
$l6 = ($l6 - $l11) & 0xFFFFFFFF;
$l5 = ($l7 + $l13) & 0xFFFFFFFF;
$l10 = (((__mul32((((($l9 >> (8 & 31)) & 16711935) + ($l9 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l10) & 0xFFFFFFFF;
$t22 = ($l12 === 0);
if ($t22) { continue 1; }
break;
}
$l8 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l0 = ($l7 + ((($l11 & 252) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t23 = __loadI32($l0);
$l5 = $t23;
$l9 = ((((($l5 ^ 4294967295) >> (7 & 31)) | ($l5 >> (6 & 31))) & 16843009) + $l9) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$t24 = $l8;
if ($t24) { continue 1; }
break;
}
$l10 = (((__mul32((((($l9 >> (8 & 31)) & 16711935) + ($l9 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l10) & 0xFFFFFFFF;
break 3;
} while (false);
$l10 = 0;
$t25 = ($l2 === 0);
if ($t25) { break 2; }
$l0 = $l3;
$l9 = $l2;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t26 = __loadI328S($l0);
$l10 = ($l10 + ((int)((__s32($t26) > __s32(4294967231))))) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t27 = $l9;
if ($t27) { continue 1; }
break 3;
}
} while (false);
do {
do {
do {
$t28 = __loadI3216U($l1 + 14);
$l10 = $t28;
$t29 = $l10;
if ($t29) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l5 = ($l3 + $l2) & 0xFFFFFFFF;
$l2 = 0;
$l9 = $l3;
$l8 = $l10;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l0 = $l9;
$t30 = ($l0 === $l5);
if ($t30) { break 3; }
do {
do {
$t31 = __loadI328S($l0);
$l9 = $t31;
$t32 = (__s32($l9) <= __s32(4294967295));
if ($t32) { break 1; }
$l9 = ($l0 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t33 = ($l9 >= 4294967264);
if ($t33) { break 1; }
$l9 = ($l0 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l0 + ((($l9 > 4294967279)) ? 4 : 3)) & 0xFFFFFFFF;
} while (false);
$l2 = ((($l9 - $l0) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t34 = $l8;
if ($t34) { continue 1; }
break;
}
} while (false);
$l8 = 0;
} while (false);
$l10 = ($l10 - $l8) & 0xFFFFFFFF;
} while (false);
$t35 = __loadI3216U($l1 + 12);
$l0 = $t35;
$t36 = ($l10 < $l0);
if ($t36) { break 2; }
} while (false);
$t37 = __loadI32($l1);
$t38 = __loadI32($l1 + 4);
$t39 = __loadI32($t38 + 12);
global $__bloodpdfWoff2T;
$t40 = ($__bloodpdfWoff2T[$t39])($t37, $l3, $l2);
$s0 = $t40;
return $s0;
} while (false);
$l7 = ($l0 - $l10) & 0xFFFFFFFF;
$l0 = 0;
$l6 = 0;
do {
do {
do {
$t41 = ($l4 >> (29 & 31)) & 3;
if ($t41 === 0) { break 3; } elseif ($t41 === 1) { break 1; } elseif ($t41 === 2) { break 2; } elseif ($t41 === 3) { break 3; } else { break 3; }
} while (false);
$l6 = $l7;
break 2;
} while (false);
$l6 = ($l7 & 65534) >> (1 & 31);
} while (false);
$l10 = $l4 & 2097151;
$t42 = __loadI32($l1 + 4);
$l9 = $t42;
$t43 = __loadI32($l1);
$l8 = $t43;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t44 = (($l0 & 65535) >= ($l6 & 65535));
if ($t44) { break 2; }
$l5 = 1;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t45 = __loadI32($l9 + 16);
global $__bloodpdfWoff2T;
$t46 = ($__bloodpdfWoff2T[$t45])($l8, $l10);
$t47 = ($t46 === 0);
if ($t47) { continue 1; }
break 3;
}
} while (false);
$l5 = 1;
$t48 = __loadI32($l9 + 12);
global $__bloodpdfWoff2T;
$t49 = ($__bloodpdfWoff2T[$t48])($l8, $l3, $l2);
$t50 = $t49;
if ($t50) { break 1; }
$l6 = (($l7 - $l6) & 0xFFFFFFFF) & 65535;
$l0 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t51 = (($l0 & 65535) < $l6);
if ($t51) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l5 = 1;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t52 = __loadI32($l9 + 16);
global $__bloodpdfWoff2T;
$t53 = ($__bloodpdfWoff2T[$t52])($l8, $l10);
$t54 = ($t53 === 0);
if ($t54) { continue 1; }
break;
}
} while (false);
return $l5;
}
}
