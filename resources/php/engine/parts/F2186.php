<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2186 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = __add64($l2, -8);
$l8 = __add64($l4, -8);
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __ltu64($l8, $l3);
if ($t0) { break 2; }
$t1 = __ltu64(99999999999, $l5);
if ($t1) { break 2; }
$t2 = __ltu64($l2, 8);
if ($t2) { break 4; }
$t3 = __ltu64($l7, $l3);
if ($t3) { break 4; }
do {
$t4 = __loadI64($l9);
$l10 = $t4;
$l11 = $l10 ^ 3472328296227680304;
$l12 = ((__add64($l11, 434041037028460038)) | $l11) & -1085102592571150096;
$t5 = ($l12 !== 0);
if ($t5) { break 1; }
$l12 = 0;
do {
do {
$t6 = ($l5 !== 0);
if ($t6) { break 1; }
$t7 = ($l10 === 3472328296227680304);
if ($t7) { break 2; }
} while (false);
$t8 = F2096::run($l11);
$l12 = __add64($t8, (__mul64($l5, 100000000)));
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);
$l5 = $l12;
continue 2;
} while (false);
break;
}
do {
do {
$l10 = __ctz64($l12);
$l12 = __shru64($l10, 3);
$t9 = (((int)(($l12 === 0))) === 0);
if ($t9) { break 1; }
$l10 = 0;
break 2;
} while (false);
$t10 = __loadI64((((((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 428056) & 0xFFFFFFFF));
$l10 = $l10 & 56;
$t11 = F2096::run($l11 << ((__sub64(64, $l10)) & 63));
$l5 = __add64((__mul64($t10, $l5)), $t11);
$l3 = __add64($l12, $l3);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
__storeI328($l0 + 24, (int)((((__shru64($l11, $l10)) & 255) === 30)));
break 2;
} while (false);
do {
$t12 = !__ltu64($l3, $l4);
if ($t12) { break 1; }
do {
$l11 = __sub64($l4, $l3);
$t13 = !__ltu64($l11, 8);
if ($t13) { break 1; }
$t14 = __loadI64((((((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 417032) & 0xFFFFFFFF));
$t15 = !__ltu64($l5, $t14);
if ($t15) { break 1; }
F2187::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$t16 = __loadI64($l6 + 8);
$l3 = $t16;
$t17 = __loadI64($l6 + 16);
$l5 = $t17;
$t18 = __loadI328U($l6 + 24);
__storeI328($l0 + 24, $t18);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l3);
__storeI328($l0, 0);
break 3;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = __ltu64($l3, $l4);
if ($t19) { break 1; }
$l3 = $l4;
$l9 = 0;
break 4;
} while (false);
$t20 = !__ltu64($l3, $l2);
if ($t20) { break 7; }
$t21 = __loadI328U($l9);
$l13 = $t21;
$l1 = ($l13 + 4294967248) & 0xFFFFFFFF;
$t22 = (($l1 & 255) > 9);
if ($t22) { break 2; }
do {
$t23 = !__ltu64($l5, 1000000000000000000);
if ($t23) { break 1; }
$l5 = __add64((__mul64($l5, 10)), ($l1 & 255));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 1);
break 4;
} while (false);
$l9 = (int)((($l13 & 255) === 46));
} while (false);
__storeI328($l0 + 24, $l9);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(265761589, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265761589, 156);
throw new \RuntimeException('wasm trap: unreachable');
}
}
