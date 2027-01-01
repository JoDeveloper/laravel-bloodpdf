<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2006 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097374;
do {
do {
$t0 = __loadI64($l1 + 176);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
do {
$t2 = __loadI32($l1 + 168);
$l7 = ($t2 + (__mul32((($l2 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t3 = __loadI32($l7 + 8);
$l8 = $t3;
$t4 = $l8;
if ($t4) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$l9 = $l8;
$t5 = __loadI32($l7 + 4);
$l5 = $t5;
$l4 = __add64($l9, $l5);
$t6 = __loadI64($l1 + 208);
$l2 = $t6;
$t7 = __loadI64($l1 + 200);
$l6 = (int)(($l2 < -6917529027641081856));
$l2 = ($l6) ? ((__shru64($l2, 56)) & 31) : $t7;
$t8 = !__ltu64($l2, $l4);
if ($t8) { break 1; }
$l4 = 0;
$l5 = 0;
$l6 = 1097374;
break 2;
} while (false);
do {
do {
$t9 = __loadI32($l1 + 192);
$l6 = ($l6) ? (($l1 + 192) & 0xFFFFFFFF) : $t9;
$l1 = ($l6 + $l5) & 0xFFFFFFFF;
$t10 = __loadI328S($l1);
$t11 = (__s32($t10) <= __s32(4294967231));
if ($t11) { break 1; }
do {
$t12 = ($l4 === $l2);
if ($t12) { break 1; }
$t13 = __loadI328S((($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t14 = (__s32($t13) <= __s32(4294967231));
if ($t14) { break 3; }
} while (false);
F644::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 2393856555);
$t15 = __loadI64($l3 + 24);
$l2 = $t15;
$t16 = __loadI64($l3 + 16);
$l4 = $t16;
$t17 = __loadI32($l3 + 12);
$l5 = $t17;
$t18 = __loadI32($l3 + 8);
$l6 = $t18;
break 4;
} while (false);
F52::run(1196928277, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1196928277, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
