<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1090 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
do {
do {
do {
do {
$t0 = __ltu64($l3, 54);
if ($t0) { break 1; }
$t1 = __loadI328U($l2);
$t2 = ($t1 !== 66);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 === 77);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266660);
break 2;
} while (false);
$t5 = __loadI32((($l2 + 14) & 0xFFFFFFFF));
$l4 = $t5;
$t6 = __loadI32((($l2 + 22) & 0xFFFFFFFF));
$l5 = $t6;
$t7 = __loadI32((($l2 + 18) & 0xFFFFFFFF));
$l6 = $t7;
$t8 = __loadI6432U((($l2 + 10) & 0xFFFFFFFF));
$l7 = $t8;
$t9 = F1091::run($l2, $l3, 28);
$l8 = $t9;
do {
do {
$t10 = ($l4 < 40);
if ($t10) { break 1; }
$t11 = __loadI32((($l2 + 30) & 0xFFFFFFFF));
$l4 = $t11;
do {
$l9 = $l8 & 65535;
$t12 = ($l9 === 32);
if ($t12) { break 1; }
$t13 = ($l9 !== 24);
if ($t13) { break 2; }
} while (false);
$t14 = ($l4 === 0);
if ($t14) { break 2; }
$t15 = ((((int)(($l9 !== 32))) | ((int)(($l4 !== 3)))) === 0);
if ($t15) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265024);
break 2;
} while (false);
do {
do {
$l4 = (__s32($l5) >> (31 & 31)) & 0xFFFFFFFF;
$l10 = (($l5 ^ $l4) - $l4) & 0xFFFFFFFF;
$t16 = ((((16384 - $l10) & 0xFFFFFFFF) | ((16384 - $l6) & 0xFFFFFFFF)) > 16383);
if ($t16) { break 1; }
$l11 = $l10;
$l12 = $l6;
$l13 = __mul64($l11, $l12);
$t17 = __ltu64($l13, 67108865);
if ($t17) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265503);
break 2;
} while (false);
do {
$l14 = (($l8 & 65528) >> (3 & 31));
$l15 = (__add64((__mul64($l14, $l12)), 3)) & 35184372088828;
$t18 = !__ltu64($l3, (__add64((__mul64($l15, $l11)), $l7)));
if ($t18) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 24);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 272056);
break 2;
} while (false);
do {
do {
$t19 = ($l13 !== 0);
if ($t19) { break 1; }
$l16 = (int)((($l8 & 65535) === 32));
$l17 = 0;
$l13 = 0;
$l18 = 0;
$l19 = 0;
break 2;
} while (false);
$l19 = __mul64($l13, 3);
$t20 = F721::run($l19, 1, 4222018321);
$l18 = ($t20 & 0xFFFFFFFF);
$l17 = 0;
do {
$t21 = (($l8 & 65535) === 32);
if ($t21) { break 1; }
$l16 = 0;
$l13 = 0;
break 2;
} while (false);
$t22 = F720::run($l13, 1, 4222018321);
$l17 = ($t22 & 0xFFFFFFFF);
do {
$l4 = ($l13 & 0xFFFFFFFF);
$t23 = ($l4 === 0);
if ($t23) { break 1; }
__fill($__bloodpdfEngineM, $l17, 255, $l4);
} while (false);
$l16 = 1;
} while (false);
$l20 = ($l0 + 56) & 0xFFFFFFFF;
$l21 = __add64($l7, 2);
$l22 = ($l14 & 0xFFFFFFFF);
$l23 = 0;
$l24 = 4294967295;
$l25 = 0;
$l26 = -1;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t24 = ($l23 === $l11);
if ($t24) { break 1; }
$l28 = __mul64((((__s32($l5) < __s32(0))) ? $l23 : (__add64(($l23 ^ -1), $l11))), $l15);
$l29 = __add64($l21, $l28);
$l30 = __add64($l28, $l7);
$l23 = __add64($l23, 1);
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = __mul64($l14, (__add64($l28, -1)));
$l32 = __mul64($l14, $l28);
$l33 = __add64($l32, 2);
$l4 = ($l28 & 0xFFFFFFFF);
$l9 = ($l24 + $l4) & 0xFFFFFFFF;
$l34 = ($l2 + (((__add64($l29, $l32)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l35 = ($l2 + (((__add64($l30, $l32)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = ($l18 + (__mul32((($l25 + $l4) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
$l8 = 0;
$l32 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l12 === $l28);
if ($t25) { break 7; }
$t26 = !__ltu64((__add64($l33, $l32)), $l3);
if ($t26) { break 4; }
$t27 = __loadI328U((($l34 + $l8) & 0xFFFFFFFF));
__storeI328($l4, $t27);
$l36 = ($l35 + $l8) & 0xFFFFFFFF;
$t28 = __loadI328U($l36);
__storeI328((($l4 + 2) & 0xFFFFFFFF), $t28);
$t29 = __loadI328U((($l36 + 1) & 0xFFFFFFFF));
__storeI328((($l4 + 1) & 0xFFFFFFFF), $t29);
$l8 = ($l8 + $l22) & 0xFFFFFFFF;
$l4 = ($l4 + 3) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, $l14);
$l28 = __add64($l28, 1);
$t30 = ($l16 === 0);
if ($t30) { continue 1; }
break;
}
$l32 = __add64((__add64($l31, $l32)), 3);
$t31 = !__ltu64($l32, $l3);
if ($t31) { break 4; }
$t32 = !__ltu64((__add64($l26, $l28)), $l13);
if ($t32) { break 5; }
$t33 = __loadI328U((($l2 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t33;
__storeI328((($l17 + $l9) & 0xFFFFFFFF), $l4);
$l27 = ((int)(($l4 !== 255))) | $l27;
continue 1;
}
} while (false);
do {
$t34 = $l27 & 1;
if ($t34) { break 1; }
$l4 = (int)(($l13 === 0));
$l13 = 0;
do {
$t35 = $l4;
if ($t35) { break 1; }
F70::run($l17);
} while (false);
$l17 = 0;
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
__storeI32($l0 + 88, $l10);
__storeI32($l0 + 84, $l6);
__storeI32($l0 + 80, $l1);
__storeI64($l0 + 92, 8796093022465);
__storeI64($l0 + 48, $l13);
__storeI64($l0 + 40, $l13);
$l4 = 0;
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l17);
__storeI64($l0 + 24, $l19);
__storeI64($l0 + 16, $l19);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l18);
break 7;
} while (false);
F41::run(2111009160, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2111009160, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2111009160, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = ($l25 + $l6) & 0xFFFFFFFF;
$l24 = ($l24 + $l6) & 0xFFFFFFFF;
$l26 = __add64($l26, $l12);
continue 1;
}
} while (false);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
}
}
