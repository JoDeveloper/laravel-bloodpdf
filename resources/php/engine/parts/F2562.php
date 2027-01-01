<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2562 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ((int)(($l1 === 0))) | ((int)(($l3 < 1)));
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __ltu64($l3, $l2);
if ($t0) { break 1; }
$t1 = $l8;
if ($t1) { break 1; }
$t2 = __ltu64(281474976710655, $l2);
if ($t2) { break 2; }
$t3 = !__ltu64($l5, (__sub64(281474976710656, $l2)));
if ($t3) { break 2; }
$l9 = __add64($l5, $l2);
$t4 = !__ltu64($l3, $l9);
if ($t4) { break 1; }
$l10 = 0;
$l11 = 0;
do {
$t5 = __ltu64($l4, $l1);
if ($t5) { break 1; }
$l12 = __sub64($l4, $l1);
$t6 = !__ltu64($l12, (__add64($l3, 8)));
if ($t6) { break 1; }
$t7 = __ltu64($l2, $l12);
if ($t7) { break 2; }
$t8 = __ltu64((__sub64($l2, $l12)), $l5);
if ($t8) { break 2; }
$l11 = 1;
$l10 = $l12;
} while (false);
F2563::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, $l6);
$t9 = __loadI64($l7 + 56);
$l12 = $t9;
$t10 = __loadI64($l7 + 48);
$l1 = $t10;
do {
$t11 = ($l11 === 0);
if ($t11) { break 1; }
$l4 = __add64($l1, $l10);
$t12 = __ltu64($l4, $l1);
if ($t12) { break 4; }
} while (false);
$l2 = __add64($l1, $l2);
$t13 = __ltu64($l2, $l1);
if ($t13) { break 4; }
F2564::run($l2, $l4, $l5);
$l8 = ((int)(($l1 === 0))) & ((int)(($l12 > -6917529027641081857)));
$l6 = ($l8) ? 0 : $l12;
$l3 = ($l8) ? 0 : $l9;
do {
$t14 = ($l12 < -6917529027641081856);
if ($t14) { break 1; }
$t15 = ((int)(__ltu64(2147483647, $l3))) | ((int)(($l6 > 2147483647)));
if ($t15) { break 8; }
} while (false);
$l11 = ($l8) ? 1097335 : (($l1 & 0xFFFFFFFF));
$l13 = ($l8) ? 0 : (((__shru64($l1, 32)) & 0xFFFFFFFF));
break 8;
} while (false);
do {
do {
$t16 = ($l2 !== 0);
if ($t16) { break 1; }
F1277::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
$t17 = __loadI64($l7 + 24);
$l6 = $t17;
$t18 = __loadI64($l7 + 16);
$l3 = $t18;
$t19 = __loadI32($l7 + 12);
$l13 = $t19;
$t20 = __loadI32($l7 + 8);
$l11 = $t20;
break 2;
} while (false);
$t21 = __ltu64(281474976710655, $l2);
if ($t21) { break 5; }
$t22 = !__ltu64($l5, (__sub64(281474976710656, $l2)));
if ($t22) { break 5; }
do {
$l3 = __add64($l5, $l2);
$t23 = __ltu64(23, $l3);
if ($t23) { break 1; }
$t24 = F2565::run($l1, $l2, $l4, 0, (__ltu64($l3, 8)) ? $l3 : 8);
$l5 = $t24;
$l6 = 0;
$l12 = 0;
do {
$t25 = __ltu64($l3, 9);
if ($t25) { break 1; }
$t26 = F2565::run($l1, $l2, $l4, 8, __add64(((__ltu64($l3, 16)) ? $l3 : 16), -8));
$l6 = $t26;
do {
$t27 = !__ltu64($l3, 17);
if ($t27) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t28 = F2565::run($l1, $l2, $l4, 16, __add64($l3, -16));
$l12 = $t28;
} while (false);
$l2 = (($l3 << (56 & 63)) | $l12) | (PHP_INT_MIN);
$l13 = ((int)(($l5 === 0))) & ((int)(__ltu64(-6917529027641081857, $l2)));
$l3 = ($l13) ? 0 : $l6;
do {
$t29 = __ltu64($l2, -6917529027641081856);
if ($t29) { break 1; }
$t30 = !__ltu64($l3, 2147483648);
if ($t30) { break 9; }
} while (false);
$l6 = ($l13) ? 0 : $l2;
$l11 = ($l13) ? 1097335 : (($l5 & 0xFFFFFFFF));
$l13 = ($l13) ? 0 : (((__shru64($l5, 32)) & 0xFFFFFFFF));
break 2;
} while (false);
F2566::run(($l7 + 32) & 0xFFFFFFFF, $l3, $l6);
$t31 = __loadI64($l7 + 40);
$l6 = $t31;
$t32 = __loadI64($l7 + 32);
$l12 = $t32;
F2564::run($l12, $l1, $l2);
F2564::run(__add64($l12, $l2), $l4, $l5);
do {
$t33 = ($l6 < -6917529027641081856);
if ($t33) { break 1; }
$t34 = ((int)(__ltu64(2147483647, $l3))) | ((int)(($l6 > 2147483647)));
if ($t34) { break 8; }
} while (false);
$l11 = ($l12 & 0xFFFFFFFF);
$l13 = 0;
} while (false);
$t35 = $l8;
if ($t35) { break 7; }
$t36 = (((int)((($l1 & 7) === 0))) === 0);
if ($t36) { break 5; }
F16::run(($l1 & 0xFFFFFFFF));
break 7;
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(476116580, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(476116580, 105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(19, 0);
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l13);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
