<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1746 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($l3 & 0xFFFFFFFF);
$l8 = ((((($l7 << (3 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l9 = $l3;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = __ltu64($l4, $l9);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = __loadI64($l8);
$l10 = $t1;
$t2 = !__ltu64($l10, $l1);
if ($t2) { break 2; }
$l9 = __add64($l9, -1);
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
$l11 = ($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF;
$t3 = __loadI328U($l11 + 72);
$l12 = $t3;
$t4 = (($l12 & 14) === 6);
if ($t4) { continue 1; }
break;
}
$t5 = !__ltu64($l9, $l3);
if ($t5) { break 2; }
do {
do {
$t6 = ($l12 > 8);
if ($t6) { break 1; }
do {
$t7 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 54) === 0);
if ($t7) { break 1; }
$l8 = 1;
break 3;
} while (false);
do {
$t8 = ($l12 === 0);
if ($t8) { break 1; }
$t9 = ($l12 !== 8);
if ($t9) { break 2; }
$l8 = 1;
$t10 = __loadI328U($l5 + 72);
$t11 = $t10;
if ($t11) { break 3; }
$t12 = __loadI64((($l5 + 96) & 0xFFFFFFFF));
$l9 = $t12;
$t13 = __loadI64((($l5 + 88) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t14 = ((($l12) ? ((__shru64($l9, 56)) & 31) : $t13) === 0);
if ($t14) { break 3; }
$t15 = __loadI32($l5 + 80);
$t16 = __loadI328U((($l12) ? (($l5 + 80) & 0xFFFFFFFF) : $t15));
$l8 = $t16;
$l8 = (((int)((((((int)(($l8 === 33))) | ((((int)(($l8 === 63))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === 93))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === 41))) << (2 & 31)) & 0xFFFFFFFF))) === 0))) & ((int)((($l8 & 253) !== 44)))) & ((int)((((($l8 + 4294967236) & 0xFFFFFFFF) & 255) < 254)));
break 3;
} while (false);
do {
$t17 = __loadI328U($l5 + 72);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI64($l5 + 96);
$l9 = $t19;
$t20 = __loadI64($l5 + 88);
$l8 = (int)(($l9 < -6917529027641081856));
$t21 = __ltu64((($l8) ? ((__shru64($l9, 56)) & 31) : $t20), 3);
if ($t21) { break 1; }
$t22 = __loadI32($l5 + 80);
$l8 = ($l8) ? (($l5 + 80) & 0xFFFFFFFF) : $t22;
$t23 = __loadI328U($l8);
$t24 = ($t23 !== 226);
if ($t24) { break 1; }
$t25 = __loadI328U((($l8 + 1) & 0xFFFFFFFF));
$t26 = ($t25 !== 129);
if ($t26) { break 1; }
$t27 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$t28 = ($t27 === 160);
if ($t28) { break 2; }
} while (false);
$t29 = __loadI64((($l11 + 96) & 0xFFFFFFFF));
$l9 = $t29;
$t30 = __loadI64((($l11 + 88) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l9, 56)) & 31) : $t30;
$t31 = ($l9 === 0);
if ($t31) { break 1; }
$l12 = ($l11 + 80) & 0xFFFFFFFF;
$t32 = __loadI32($l12);
$t33 = __loadI328U((((((($l8) ? $l12 : $t32) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l8 = (int)(($t33 === 45));
break 2;
} while (false);
$l8 = 0;
} while (false);
$t34 = __loadI64((((($l2 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l9 = $t34;
$t35 = !__ltu64($l9, $l1);
if ($t35) { break 3; }
$t36 = __loadI328U((($l0 + (__mul32((($l9 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 72);
$t37 = __loadI328U($l11 + 58);
$t38 = __loadI328U($l5 + 72);
$s0 = ((int)(($t36 !== 6))) & ((((int)((((($t37 + 4294967293) & 0xFFFFFFFF) & 255) < 254))) & $l8) | ($l6 & ((int)(($t38 === 1)))));
return $s0;
} while (false);
F41::run(1900488187, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1900488187, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1900488187, 184);
throw new \RuntimeException('wasm trap: unreachable');
}
}
