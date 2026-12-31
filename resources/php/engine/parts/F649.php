<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F649 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F138::run(($l5 + 40) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 3804511395);
$t1 = __loadI32($l5 + 40);
$l6 = $t1;
$t2 = __loadI64($l5 + 56);
$l8 = $t2;
} while (false);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l2 !== $l7);
if ($t3) { break 1; }
$l11 = (__ltu64(1, $l9)) ? $l9 : 1;
$l1 = $l6;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = ($l7 === $l11);
if ($t4) { break 1; }
$l2 = __add64($l7, 1);
$l10 = ($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = __loadI3216U($l10 + 6);
$l12 = $t5;
$t6 = __loadI32($l10);
$l13 = $t6;
$t7 = __loadI3216U($l10 + 4);
$l14 = $t7;
$l15 = $l14 & 65535;
$l10 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l7 === 0))) === 0);
if ($t8) { break 1; }
$l7 = 0;
break 4;
} while (false);
$t9 = __loadI3216U((($l10 + 4) & 0xFFFFFFFF));
$t10 = ($t9 <= $l15);
if ($t10) { break 3; }
$t11 = __loadI64($l10);
__storeI64((($l10 + 8) & 0xFFFFFFFF), $t11);
$l7 = __add64($l7, -1);
$l10 = ($l10 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F520::run(($l5 + 224) & 0xFFFFFFFF, __add64((__mul64($l9, 20)), 512));
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, 244);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, 306922);
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t12 = !__ltu64($l11, $l9);
if ($t12) { break 1; }
$l7 = __add64($l11, 100);
$l16 = (__ltu64($l7, $l9)) ? $l7 : $l9;
$l7 = __sub64($l16, $l11);
$t13 = !__ltu64($l16, $l7);
if ($t13) { break 2; }
F38::run(1902255697, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = ($l8 === 0);
if ($t14) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l5 + 80, 0);
__storeI64($l5 + 72, 62);
__storeI32($l5 + 68, 0);
__storeI32($l5 + 64, 307167);
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
F567::run($l5, ($l5 + 224) & 0xFFFFFFFF);
$t15 = __loadI32($l5 + 4);
$l10 = $t15;
$t16 = __loadI64($l5 + 8);
$l7 = $t16;
$t17 = __loadI64($l5 + 16);
$l2 = $t17;
$t18 = __loadI32($l5);
__storeI32($l0, $t18);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l10);
$__bloodpdfEngineG0 = ($l5 + 256) & 0xFFFFFFFF;
return;
} while (false);
F93::run(($l5 + 224) & 0xFFFFFFFF, $l7);
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, 13);
__storeI32($l5 + 164, 0);
__storeI32($l5 + 160, 306706);
$l17 = (__ltu64($l16, $l11)) ? $l11 : $l16;
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === $l17);
if ($t19) { break 2; }
$l15 = ($l6 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = __loadI32($l15);
$l10 = $t20;
$t21 = __loadI3216U($l15 + 4);
$l15 = $t21;
F88::run(($l5 + 224) & 0xFFFFFFFF, 60);
F823::run(($l5 + 224) & 0xFFFFFFFF, $l15);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 3);
__storeI32($l5 + 140, 0);
__storeI32($l5 + 136, 278857);
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
do {
do {
do {
do {
$t22 = (($l10 & 3221225472) === 1073741824);
if ($t22) { break 1; }
$l15 = ($l10 + 4294903040) & 0xFFFFFFFF;
$t23 = ($l15 >= 3);
if ($t23) { break 2; }
$l1 = 102;
$l15 = ((__mul32($l15, 3)) + 102) & 0xFFFFFFFF;
break 3;
} while (false);
$l10 = $l10 & 1073741823;
$t24 = !__ltu64($l10, $l4);
if ($t24) { break 3; }
$l15 = ($l3 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t25 = __loadI64($l15 + 16);
$l7 = $t25;
$t26 = __loadI64($l15 + 8);
$l2 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t26;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = !__ltu64($l7, $l2);
if ($t27) { break 4; }
F238::run(($l5 + 208) & 0xFFFFFFFF, $l15, $l7);
$t28 = __loadI64($l5 + 216);
$l7 = $t28;
do {
$t29 = __loadI32($l5 + 208);
$l10 = $t29;
$t30 = ($l10 < 65536);
if ($t30) { break 1; }
F823::run(($l5 + 224) & 0xFFFFFFFF, (((($l10 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l10 = ($l10 & 1023) | 4294958080;
} while (false);
F823::run(($l5 + 224) & 0xFFFFFFFF, $l10);
continue 1;
}
} while (false);
do {
do {
$t31 = ((($l10 + 4294902027) & 0xFFFFFFFF) < 8);
if ($t31) { break 1; }
$t32 = (__s32($l10) >= __s32(0));
if ($t32) { break 2; }
$l15 = $l10 & 32767;
$l1 = ($l10 >> (15 & 31)) & 32767;
break 3;
} while (false);
$l1 = 1604;
do {
$t33 = ($l10 >= 65271);
if ($t33) { break 1; }
$l15 = 1570;
break 3;
} while (false);
$l15 = (($l10 < 65273)) ? 1571 : ((($l10 < 65275)) ? 1573 : 1575);
break 2;
} while (false);
do {
$t34 = ($l10 !== 58744);
if ($t34) { break 1; }
$l15 = 1410;
$l1 = 1400;
break 2;
} while (false);
do {
$t35 = ($l10 < 65536);
if ($t35) { break 1; }
$l15 = ($l10 & 1023) | 4294958080;
$l1 = (($l10 >> (10 & 31)) + 4294956992) & 0xFFFFFFFF;
break 2;
} while (false);
$l15 = 0;
$l1 = $l10;
} while (false);
F823::run(($l5 + 224) & 0xFFFFFFFF, $l1);
$t36 = (($l15 & 65535) === 0);
if ($t36) { break 1; }
F823::run(($l5 + 224) & 0xFFFFFFFF, $l15);
} while (false);
$l11 = __add64($l11, 1);
__storeI64($l5 + 128, 0);
__storeI64($l5 + 120, 2);
__storeI32($l5 + 116, 0);
__storeI32($l5 + 112, 309475);
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l5 + 104, 0);
__storeI64($l5 + 96, 10);
__storeI32($l5 + 92, 0);
__storeI32($l5 + 88, 306720);
F89::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF);
$l11 = $l16;
continue 1;
}
} while (false);
$l10 = ($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l10 + 6, $l12);
__storeI3216($l10 + 4, $l14);
__storeI32($l10, $l13);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l7 = $l2;
continue 1;
}
} while (false);
do {
do {
$t37 = __loadI32($l10);
$l15 = $t37;
$t38 = ((($l15 + 1) & 0xFFFFFFFF) < 2);
if ($t38) { break 1; }
$t39 = ((($l15 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t39) { break 1; }
$t40 = ($l15 !== 65279);
if ($t40) { break 2; }
} while (false);
$l7 = __add64($l7, 1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t41 = __loadI64($l10);
$l11 = $t41;
do {
do {
$t42 = __ltu64($l9, $l8);
if ($t42) { break 1; }
$t43 = ($l9 === -1);
if ($t43) { break 2; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l6, $l9, $l8, 8, 3804511395);
$t44 = __loadI32($l5 + 24);
$l6 = $t44;
$t45 = __loadI64($l5 + 32);
$l8 = $t45;
} while (false);
$l7 = __add64($l7, 1);
__storeI64((($l6 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
F44::run(1902255697, 37);
throw new \RuntimeException('wasm trap: unreachable');
}
}
