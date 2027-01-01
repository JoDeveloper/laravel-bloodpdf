<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F658 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = 1114112;
do {
$t0 = __loadI64($l0 + 8);
$l2 = $t0;
$t1 = __loadI64($l0 + 16);
$l3 = $t1;
$t2 = !__ltu64($l3, $l2);
if ($t2) { break 1; }
do {
do {
$t3 = __loadI32($l0);
$l4 = ($t3 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328S($l4);
$l5 = $t4;
$t5 = (__s32($l5) <= __s32(4294967295));
if ($t5) { break 1; }
$l1 = $l5 & 255;
$l2 = __add64($l3, 1);
break 2;
} while (false);
$l1 = 65533;
do {
do {
$t6 = ($l5 >= 4294967232);
if ($t6) { break 1; }
$l6 = 1;
break 2;
} while (false);
$l2 = __sub64($l2, $l3);
do {
do {
do {
$t7 = ($l5 > 4294967263);
if ($t7) { break 1; }
$t8 = ($l5 < 4294967234);
if ($t8) { break 2; }
$t9 = !__ltu64(1, $l2);
if ($t9) { break 2; }
$t10 = __loadI328S((($l4 + 1) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = (__s32($l7) > __s32(4294967231));
if ($t11) { break 2; }
$l1 = ((($l5 & 31) << (6 & 31)) & 0xFFFFFFFF) | ($l7 & 63);
$l6 = 2;
break 4;
} while (false);
do {
do {
do {
$t12 = ($l5 < 4294967280);
if ($t12) { break 1; }
$t13 = ($l5 > 4294967284);
if ($t13) { break 4; }
$t14 = !__ltu64(3, $l2);
if ($t14) { break 4; }
$t15 = __loadI328U((($l4 + 1) & 0xFFFFFFFF));
$l7 = $t15;
$t16 = ($l7 < ((($l5 === 4294967280)) ? 144 : 128));
if ($t16) { break 4; }
$t17 = ($l7 > (((($l5 === 4294967284)) ? 4294967183 : 4294967231) & 255));
if ($t17) { break 4; }
$t18 = __loadI328S((($l4 + 2) & 0xFFFFFFFF));
$l8 = $t18;
$t19 = (__s32($l8) > __s32(4294967231));
if ($t19) { break 4; }
$t20 = __loadI328S((($l4 + 3) & 0xFFFFFFFF));
$l9 = $t20;
$t21 = (__s32($l9) > __s32(4294967231));
if ($t21) { break 4; }
$l5 = ((($l7 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l5 & 7) << (18 & 31)) & 0xFFFFFFFF);
$t22 = ($l5 > 1114111);
if ($t22) { break 2; }
$l1 = (((($l8 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l9 & 63)) | $l5;
$t23 = ((($l1 + 4294909952) & 0xFFFFFFFF) >= 4294965248);
if ($t23) { break 2; }
$l6 = 4;
break 6;
} while (false);
$t24 = __ltu64(2, $l2);
if ($t24) { break 2; }
break 3;
} while (false);
F51::run(130680193, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI328U((($l4 + 1) & 0xFFFFFFFF));
$l7 = $t25;
$t26 = ($l7 < ((($l5 === 4294967264)) ? 160 : 128));
if ($t26) { break 1; }
$t27 = ($l7 > (((($l5 === 4294967277)) ? 4294967199 : 4294967231) & 255));
if ($t27) { break 1; }
$t28 = __loadI328S((($l4 + 2) & 0xFFFFFFFF));
$l8 = $t28;
$t29 = (__s32($l8) > __s32(4294967231));
if ($t29) { break 1; }
$l5 = ((($l7 & 63) << (6 & 31)) & 0xFFFFFFFF) | ((($l5 & 15) << (12 & 31)) & 0xFFFFFFFF);
$t30 = ((($l5 + 4294909952) & 0xFFFFFFFF) >= 4294965248);
if ($t30) { break 2; }
$l1 = $l5 | ($l8 & 63);
$l6 = 3;
break 3;
} while (false);
$l6 = (($l5 < 4294967264)) ? 2 : ((($l5 < 4294967280)) ? 3 : 4);
$l2 = (__ltu64($l6, $l2)) ? $l6 : $l2;
$l6 = (__ltu64(1, $l2)) ? $l2 : 1;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l6 === $l2);
if ($t31) { break 3; }
do {
$t32 = __loadI328S($l5);
$t33 = (__s32($t32) <= __s32(4294967231));
if ($t33) { break 1; }
$l6 = $l2;
break 4;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
F51::run(130680193, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __add64($l3, $l6);
$t34 = !__ltu64($l2, $l3);
if ($t34) { break 1; }
F45::run(1939374321, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l2);
} while (false);
return $l1;
}
}
