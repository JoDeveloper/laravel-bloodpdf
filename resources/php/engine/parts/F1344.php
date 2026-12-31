<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1344 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === 160);
if ($t0) { break 2; }
__storeI32((((($l4 + 352) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF), 0);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 864) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 160);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 352);
if ($t1) { break 2; }
__storeI328((($l4 + $l5) & 0xFFFFFFFF), 48);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 512) & 0xFFFFFFFF, $l4, 352);
do {
do {
do {
do {
do {
do {
$t2 = ($l3 > -1);
if ($t2) { break 1; }
do {
do {
$t3 = (((int)(($l2 === 0))) === 0);
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
__storeI6432($l4 + 864, $l2);
do {
do {
$l2 = __shru64($l2, 32);
$t4 = (((int)(($l2 === 0))) === 0);
if ($t4) { break 1; }
$l6 = 1;
break 2;
} while (false);
__storeI6432($l4 + 868, $l2);
$l6 = 2;
} while (false);
$l2 = 0;
$t5 = F2105::run(($l4 + 864) & 0xFFFFFFFF, $l6, 625, 0);
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
do {
do {
$t7 = !__ltu64($l6, 41);
if ($t7) { break 1; }
do {
do {
$l7 = ($l6 & 0xFFFFFFFF);
$l5 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l8 = ((($l4 + 864) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF;
$t8 = __loadI32((($l8 + 4294967292) & 0xFFFFFFFF));
$l9 = $t8 >> (28 & 31);
$t9 = ($l9 === 0);
if ($t9) { break 1; }
$t10 = ($l6 === 40);
if ($t10) { break 2; }
__storeI32($l8, $l9);
} while (false);
$l5 = ((($l5 + (($l4 + 864) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t11 = __ltu64(1, $l2);
if ($t11) { break 1; }
$l8 = 0;
$t12 = ($l2 & 0xFFFFFFFF);
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 2; } else { break 4; }
} while (false);
$t13 = __loadI32($l5);
$l8 = $t13 >> (28 & 31);
} while (false);
$l10 = ($l5 + 4) & 0xFFFFFFFF;
$t14 = __loadI32($l10);
__storeI32($l10, (($t14 << (4 & 31)) & 0xFFFFFFFF) | $l8);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l2 = __add64($l2, -1);
continue 1;
}
} while (false);
$l11 = 0;
do {
do {
$l2 = $l3 ^ -1;
$l12 = __shru64($l2, 5);
$l13 = __add64($l6, (((int)(($l9 !== 0)))));
$t15 = !__ltu64($l12, $l13);
if ($t15) { break 1; }
$t16 = !__ltu64(-1281, $l3);
if ($t16) { break 2; }
$t17 = __loadI32((((($l4 + 864) & 0xFFFFFFFF) + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = ($t17 >> ((($l2 & 0xFFFFFFFF)) & 31)) & 1;
} while (false);
$l2 = 0;
$l6 = __sub64(0, $l3);
$l14 = __shru64($l6, 5);
$t18 = !__ltu64($l14, $l13);
if ($t18) { break 4; }
$l2 = __sub64(40, $l14);
$l12 = (__ltu64(40, $l2)) ? 0 : $l2;
$l3 = __sub64($l14, $l13);
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l15 << (2 & 31)) & 0xFFFFFFFF;
$l10 = (($l6 & 0xFFFFFFFF)) & 31;
$l17 = (32 - $l10) & 0xFFFFFFFF;
$l5 = ($l4 + 864) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = ((__add64($l3, $l2)) !== 0);
if ($t19) { break 1; }
$l5 = (((((((((((int)(($l9 !== 0))) + $l7) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) - (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (($l4 + 864) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l2 = __add64((__sub64($l13, $l14)), 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t20 = ($l2 !== 1);
if ($t20) { break 1; }
$l2 = 0;
break 9;
} while (false);
do {
$t21 = !__ltu64(-41, $l3);
if ($t21) { break 1; }
$l2 = __add64($l2, -1);
$t22 = __loadI32($l5);
$l8 = $t22;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t23 = ($l8 === 0);
if ($t23) { continue 2; }
break 9;
} while (false);
break;
}
F41::run(1925663791, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
do {
do {
$t24 = ($l10 === 0);
if ($t24) { break 1; }
$l6 = __add64($l14, $l2);
$t25 = !__ltu64((__add64($l6, 1)), $l13);
if ($t25) { break 1; }
$t26 = !__ltu64($l6, 39);
if ($t26) { break 2; }
$t27 = __loadI32((((($l5 + $l16) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = ($t27 << ($l17 & 31)) & 0xFFFFFFFF;
} while (false);
$t28 = ($l12 === $l2);
if ($t28) { break 3; }
$t29 = __loadI32((($l5 + $l16) & 0xFFFFFFFF));
__storeI32($l5, ($t29 >> ($l10 & 31)) | $l8);
$l2 = __add64($l2, 1);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1925663791, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1925663791, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199341197, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1255856699, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1255856699, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = ($l11 === 0);
if ($t30) { break 1; }
$t31 = F2105::run(($l4 + 864) & 0xFFFFFFFF, $l2, 1, 1);
$l2 = $t31;
} while (false);
$t32 = F2130::run(($l4 + 864) & 0xFFFFFFFF, $l2, ($l4 + 512) & 0xFFFFFFFF);
$l2 = $t32;
$l6 = (__ltu64($l2, 315)) ? $l2 : 315;
$l2 = __add64($l6, -316);
$l5 = ((((($l6 & 0xFFFFFFFF)) + (($l4 + 512) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l3 = $l6;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l2 === 0);
if ($t33) { break 2; }
$t34 = !__ltu64((__add64($l3, -1)), 352);
if ($t34) { break 3; }
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$t35 = __loadI328U($l8);
__storeI328($l5, $t35);
$l2 = __add64($l2, 1);
$l3 = __add64($l3, 1);
$l5 = $l8;
continue 1;
}
} while (false);
__storeI328($l4 + 827, 46);
$l3 = __add64($l6, -1);
$l5 = ($l4 + 831) & 0xFFFFFFFF;
$l2 = 321;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = __add64($l2, -1);
$t36 = !__ltu64($l2, 317);
if ($t36) { break 1; }
$l2 = 315;
break 3;
} while (false);
$t37 = __loadI328U($l5);
$l8 = $t37;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t38 = ($l8 === 48);
if ($t38) { continue 1; }
break;
}
} while (false);
do {
$t39 = (($l1 & 1) === 0);
if ($t39) { break 1; }
$l3 = __add64($l6, -2);
$t40 = !__ltu64($l3, 352);
if ($t40) { break 3; }
__storeI328((((($l4 + 512) & 0xFFFFFFFF) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
F2135::run($l0, ($l4 + 512) & 0xFFFFFFFF, $l3, $l2);
break 4;
} while (false);
F41::run(1931710791, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931710791, 336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = !__ltu64($l3, 1280);
if ($t41) { break 2; }
$l6 = __shru64($l3, 5);
$l5 = ((($l4 + 864) & 0xFFFFFFFF) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = $l3 & 31;
$l13 = ($l2 & 4294967295) << ($l12 & 63);
__storeI6432($l5, $l13);
$t42 = !__ltu64($l3, 1248);
if ($t42) { break 3; }
$l14 = __add64($l6, 1);
$l2 = __add64((__shru64($l13, 32)), ((__shru64($l2, 32)) << ($l12 & 63)));
$l8 = ($l2 & 0xFFFFFFFF);
__storeI32((((($l4 + 864) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
do {
do {
$l2 = __shru64($l2, 32);
$t43 = ($l2 === 0);
if ($t43) { break 1; }
$t44 = !__ltu64($l3, 1216);
if ($t44) { break 6; }
__storeI32((($l5 + 8) & 0xFFFFFFFF), ($l2 & 0xFFFFFFFF));
$l2 = __add64($l6, 3);
break 2;
} while (false);
$l2 = ($l8) ? (__add64($l6, 2)) : $l14;
} while (false);
$t45 = F2130::run(($l4 + 864) & 0xFFFFFFFF, $l2, ($l4 + 512) & 0xFFFFFFFF);
$l2 = $t45;
do {
$t46 = (($l1 & 1) === 0);
if ($t46) { break 1; }
$l2 = __add64($l2, -1);
$t47 = !__ltu64($l2, 352);
if ($t47) { break 6; }
__storeI328((((($l4 + 512) & 0xFFFFFFFF) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
F2135::run($l0, ($l4 + 512) & 0xFFFFFFFF, $l2, 320);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1024) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1931710791, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931710791, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931710791, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931710791, 104);
throw new \RuntimeException('wasm trap: unreachable');
}
}
