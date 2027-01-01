<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1267 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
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
$l11 = ($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t3 = __loadI328U($l11);
$l12 = $t3;
$t4 = (($l12 & 14) === 6);
if ($t4) { continue 1; }
break;
}
$t5 = !__ltu64($l9, $l3);
if ($t5) { break 2; }
$t6 = __loadI328U((($l11 + 131) & 0xFFFFFFFF));
$l13 = $t6;
do {
do {
do {
do {
$t7 = ($l12 > 8);
if ($t7) { break 1; }
do {
$t8 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 54) === 0);
if ($t8) { break 1; }
$l8 = 1;
break 3;
} while (false);
do {
do {
$t9 = ($l12 === 0);
if ($t9) { break 1; }
$t10 = ($l12 !== 8);
if ($t10) { break 3; }
$l8 = 1;
$t11 = __loadI328U($l5);
$l12 = $t11;
$t12 = $l12;
if ($t12) { break 5; }
$t13 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t13;
$t14 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
$t15 = (((int)(((($l8) ? ((__shru64($l9, 56)) & 31) : $t14) === 0))) === 0);
if ($t15) { break 2; }
$l12 = 0;
$l8 = 1;
break 6;
} while (false);
do {
$t16 = __loadI328U($l5);
$t17 = $t16;
if ($t17) { break 1; }
$t18 = __loadI64($l5 + 24);
$l9 = $t18;
$t19 = __loadI64($l5 + 16);
$l8 = (int)(($l9 < -6917529027641081856));
$t20 = __ltu64((($l8) ? ((__shru64($l9, 56)) & 31) : $t19), 3);
if ($t20) { break 1; }
$t21 = __loadI32($l5 + 8);
$l8 = ($l8) ? (($l5 + 8) & 0xFFFFFFFF) : $t21;
$t22 = __loadI328U($l8);
$t23 = ($t22 !== 226);
if ($t23) { break 1; }
$t24 = __loadI328U((($l8 + 1) & 0xFFFFFFFF));
$t25 = ($t24 !== 129);
if ($t25) { break 1; }
$t26 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$t27 = ($t26 === 160);
if ($t27) { break 3; }
} while (false);
$t28 = __loadI64((($l11 + 24) & 0xFFFFFFFF));
$l9 = $t28;
$t29 = __loadI64((($l11 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l9, 56)) & 31) : $t29;
$t30 = ($l9 === 0);
if ($t30) { break 2; }
$l12 = ($l11 + 8) & 0xFFFFFFFF;
$t31 = __loadI32($l12);
$t32 = __loadI328U((((((($l8) ? $l12 : $t31) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l8 = (int)(($t32 === 45));
break 3;
} while (false);
$t33 = __loadI32($l5 + 8);
$t34 = __loadI328U((($l8) ? (($l5 + 8) & 0xFFFFFFFF) : $t33));
$l8 = $t34;
$l8 = ((int)(($l8 !== 93))) & (((int)(($l8 !== 41))) & (((int)(($l8 !== 63))) & ((((int)((($l8 & 253) !== 44))) & ((int)(($l8 !== 33)))) & ((int)((((($l8 + 4294967236) & 0xFFFFFFFF) & 255) < 254))))));
break 2;
} while (false);
$l8 = 0;
} while (false);
$t35 = __loadI328U($l5);
$l12 = $t35;
} while (false);
do {
$t36 = (($l12 & 255) === 1);
if ($t36) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t37 = __loadI328U($l5 + 131);
$l12 = $l6 & ((int)(($t37 !== 5)));
} while (false);
$t38 = __loadI64((((($l2 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l9 = $t38;
$t39 = !__ltu64($l9, $l1);
if ($t39) { break 3; }
$t40 = __loadI328U((($l0 + (__mul32((($l9 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF));
$s0 = ((((int)((((($l13 + 4294967293) & 0xFFFFFFFF) & 255) < 254))) & $l8) | $l12) & ((int)(($t40 !== 6)));
return $s0;
} while (false);
F48::run(1900488187, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1900488187, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1900488187, 190);
throw new \RuntimeException('wasm trap: unreachable');
}
}
