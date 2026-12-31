<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F77 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l17 = 0.0;
$l18 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 32);
$l3 = $t0;
__storeI64($l2 + 56, $l3);
$t1 = __loadI64($l2 + 24);
$l4 = $t1;
__storeI64($l2 + 48, $l4);
$t2 = __loadI32($l2 + 20);
__storeI32($l2 + 44, $t2);
$t3 = __loadI32($l2 + 16);
$l1 = $t3;
__storeI32($l2 + 40, $l1);
$l5 = (int)(($l3 < -6917529027641081856));
$l6 = ($l5) ? (($l2 + 40) & 0xFFFFFFFF) : $l1;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l11 = ($l5) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = ($l11 === 0);
if ($t4) { break 1; }
do {
$t5 = __loadI328U($l6);
$l1 = $t5;
$t6 = ($l1 !== 45);
if ($t6) { break 1; }
$l10 = 1;
$l9 = 1;
break 2;
} while (false);
$l10 = ((int)((($l1 & 255) === 43)));
$l9 = 0;
} while (false);
$l12 = (__ltu64($l10, $l11)) ? $l11 : $l10;
$l1 = ($l6 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l4 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l12 === $l10);
if ($t7) { break 2; }
do {
do {
$t8 = __loadI328U($l1);
$l5 = $t8;
$l14 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t9 = (($l14 & 255) < 10);
if ($t9) { break 1; }
$l14 = $l8 | ((int)(($l5 !== 46)));
$l8 = 1;
$t10 = (($l14 & 1) === 0);
if ($t10) { break 2; }
$t11 = (($l13 & 1) === 0);
if ($t11) { break 5; }
$t12 = (($l5 | 32) === 101);
if ($t12) { break 7; }
$t13 = ($l3 < 1);
if ($t13) { break 15; }
F61::run(($l2 + 40) & 0xFFFFFFFF);
break 15;
} while (false);
do {
$t14 = __ltu64(99999999999999999, $l4);
if ($t14) { break 1; }
$l4 = __add64((__mul64($l4, 10)), ($l14 & 255));
$l13 = 1;
$l5 = $l8 & 1;
$l8 = 0;
$t15 = ($l5 === 0);
if ($t15) { break 2; }
$l15 = __add64($l7, -1);
$t16 = ($l15 >= $l7);
if ($t16) { break 8; }
$l8 = 1;
$l13 = 1;
$l7 = $l15;
break 2;
} while (false);
$l13 = 1;
do {
$t17 = (($l8 & 1) === 0);
if ($t17) { break 1; }
$l8 = 1;
break 2;
} while (false);
$l15 = __add64($l7, 1);
$t18 = ($l15 < $l7);
if ($t18) { break 8; }
$l8 = 0;
$l7 = $l15;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$t19 = $l13 & 1;
if ($t19) { break 2; }
} while (false);
do {
$t20 = ($l3 >= 1);
if ($t20) { break 1; }
$l12 = 0;
$l3 = 0;
break 15;
} while (false);
F61::run(($l2 + 40) & 0xFFFFFFFF);
$l3 = 0;
$l12 = 0;
break 14;
} while (false);
$t21 = ($l3 < 1);
if ($t21) { break 10; }
F61::run(($l2 + 40) & 0xFFFFFFFF);
break 10;
} while (false);
$l5 = 0;
do {
$l16 = __add64($l10, 1);
$t22 = !__ltu64($l16, $l11);
if ($t22) { break 1; }
$l5 = 1;
do {
$t23 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$l1 = $t23;
$t24 = ($l1 !== 45);
if ($t24) { break 1; }
$l16 = __add64($l10, 2);
break 2;
} while (false);
$l16 = ((($l1 & 255) === 43)) ? (__add64($l10, 2)) : $l16;
$l5 = 0;
} while (false);
$l10 = (__ltu64($l16, $l11)) ? $l11 : $l16;
$l1 = ($l6 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = 0;
$l12 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l10 === $l12);
if ($t25) { break 2; }
$t26 = __loadI328U($l1);
$l8 = $t26;
$t27 = ($l8 <= 47);
if ($t27) { break 5; }
$t28 = ($l8 >= 58);
if ($t28) { break 6; }
do {
$t29 = ($l15 >= 10000);
if ($t29) { break 1; }
F19::run($l2, $l15, $l15 >> (63 & 63), 10, 0);
$t30 = __loadI64($l2 + 8);
$t31 = __loadI64($l2);
$l15 = $t31;
$t32 = ($t30 !== ($l15 >> (63 & 63)));
if ($t32) { break 8; }
$l15 = __add64($l15, (((($l8 + 4294967248) & 0xFFFFFFFF)) & 255));
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t33 = ($l3 < 1);
if ($t33) { break 7; }
break 6;
} while (false);
F38::run(518866817, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(518866817, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l12;
$t34 = ($l3 >= 1);
if ($t34) { break 3; }
break 4;
} while (false);
$l10 = $l12;
$t35 = ($l3 >= 1);
if ($t35) { break 2; }
break 3;
} while (false);
F38::run(518866817, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$l3 = 0;
$t36 = ($l10 === $l16);
if ($t36) { break 5; }
$l12 = ($l5) ? (__sub64(0, $l15)) : $l15;
$t37 = (int)(($l12 < 0));
$l12 = __add64($l7, $l12);
$t38 = ($t37 !== ((int)(($l12 < $l7))));
if ($t38) { break 3; }
$l7 = $l12;
} while (false);
$l12 = 0;
$l3 = 0;
$t39 = __ltu64($l10, $l11);
if ($t39) { break 4; }
} while (false);
$l17 = __u64tof($l4);
do {
$t40 = ($l4 === 0);
if ($t40) { break 1; }
$t41 = ($l7 === 0);
if ($t41) { break 1; }
$l10 = $l7;
do {
$t42 = ($l7 > -1);
if ($t42) { break 1; }
$t43 = ($l7 === (PHP_INT_MIN));
if ($t43) { break 4; }
$l10 = __sub64(0, $l7);
} while (false);
$l10 = (__ltu64($l10, 400)) ? $l10 : 400;
$l18 = 1.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l10 === 0);
if ($t44) { break 2; }
$l10 = __add64($l10, -1);
$l18 = $l18 * (10.0);
continue 1;
}
} while (false);
do {
do {
$t45 = ($l7 > -1);
if ($t45) { break 1; }
$l17 = __fdiv($l17, $l18);
break 2;
} while (false);
$l17 = $l18 * $l17;
} while (false);
$l12 = 0;
$l3 = 0;
$t46 = ((\abs($l17)) == (INF));
if ($t46) { break 4; }
} while (false);
$l3 = \unpack('q', \pack('e', (($l9) ? (-$l17) : $l17)))[1];
$l12 = 1;
break 3;
} while (false);
F38::run(518866817, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(518866817, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0, $l12);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
