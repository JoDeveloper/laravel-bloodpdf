<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F238 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = !__ltu64($l2, $l3);
if ($t2) { break 1; }
$t3 = __loadI32($l1);
$l4 = ($l4) ? $l1 : $t3;
$l5 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328S($l5);
$l1 = $t4;
$t5 = (__s32($l1) > __s32(4294967295));
if ($t5) { break 4; }
$t6 = (($l1 & 4294967264) !== 4294967232);
if ($t6) { break 2; }
$l6 = __add64($l2, 1);
$t7 = !__ltu64($l6, $l3);
if ($t7) { break 2; }
$t8 = __loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t8;
$t9 = (__s32($l4) > __s32(4294967231));
if ($t9) { break 3; }
$l1 = $l1 & 31;
$t10 = ($l1 < 2);
if ($t10) { break 3; }
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l4 & 63);
$l3 = 2;
break 5;
} while (false);
F41::run(571580737, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = (($l1 & 4294967280) !== 4294967264);
if ($t11) { break 1; }
$l6 = __add64($l2, 2);
$t12 = !__ltu64($l6, $l3);
if ($t12) { break 1; }
$t13 = __loadI328S((($l5 + 1) & 0xFFFFFFFF));
$l5 = $t13;
$t14 = (__s32($l5) > __s32(4294967231));
if ($t14) { break 2; }
$t15 = __loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t15;
$t16 = (__s32($l4) > __s32(4294967231));
if ($t16) { break 2; }
$l7 = $l1 & 15;
$l5 = ((($l5 & 63) << (6 & 31)) & 0xFFFFFFFF) | (($l7 << (12 & 31)) & 0xFFFFFFFF);
$t17 = ($l5 < 2048);
if ($t17) { break 2; }
$l1 = $l5 | ($l4 & 63);
$l3 = 3;
$t18 = ($l5 < 55296);
if ($t18) { break 4; }
$t19 = ($l7 > 13);
if ($t19) { break 4; }
break 2;
} while (false);
$t20 = (($l1 & 4294967288) !== 4294967280);
if ($t20) { break 1; }
$l6 = __add64($l2, 3);
$t21 = !__ltu64($l6, $l3);
if ($t21) { break 1; }
$t22 = __loadI328S((($l5 + 1) & 0xFFFFFFFF));
$l7 = $t22;
$t23 = (__s32($l7) > __s32(4294967231));
if ($t23) { break 1; }
$t24 = __loadI328S((($l5 + 2) & 0xFFFFFFFF));
$l5 = $t24;
$t25 = (__s32($l5) > __s32(4294967231));
if ($t25) { break 1; }
$t26 = __loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t26;
$t27 = (__s32($l4) > __s32(4294967231));
if ($t27) { break 1; }
$l1 = ((($l7 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF);
$t28 = ((($l1 + 4294901760) & 0xFFFFFFFF) > 1048575);
if ($t28) { break 1; }
$l1 = (((($l5 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l4 & 63)) | $l1;
$l3 = 4;
break 3;
} while (false);
$l1 = 65533;
} while (false);
$l3 = 1;
} while (false);
__storeI32($l0, $l1);
__storeI64($l0 + 8, __add64($l2, $l3));
}
}
