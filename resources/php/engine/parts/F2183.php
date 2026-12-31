<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2183 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l16 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = !__ltu64($l3, $l2);
if ($t0) { break 1; }
do {
$l5 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1 = __loadI328U($l5);
$l6 = $t1;
$t2 = ($l6 === 46);
if ($t2) { break 1; }
$t3 = (((($l6 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t3) { break 7; }
} while (false);
$l7 = $l3;
$l6 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l7);
if ($t4) { break 2; }
do {
do {
do {
$t5 = __loadI328U($l5);
$l13 = $t5;
$l14 = ($l13 + 4294967248) & 0xFFFFFFFF;
$l15 = $l14 & 255;
$t6 = ($l15 > 9);
if ($t6) { break 1; }
$l9 = __add64($l9, 1);
$t7 = !__ltu64($l11, 19);
if ($t7) { break 2; }
$l13 = ((int)(($l12 !== 0))) | ((int)(($l15 !== 0)));
$l12 = ($l13) ? (__add64((__mul64($l12, 10)), ($l14 & 255))) : $l12;
$l11 = __add64($l11, $l13);
$l10 = __sub64($l10, ($l6 & 1));
break 3;
} while (false);
$l14 = ((int)(($l13 !== 46))) | $l6;
$l6 = 1;
$t8 = (($l14 & 1) === 0);
if ($t8) { break 2; }
$t9 = (((int)(($l9 === 0))) === 0);
if ($t9) { break 5; }
$l3 = $l7;
break 12;
} while (false);
$l10 = __add64($l10, ((($l6 ^ 4294967295)) & 1));
$l8 = 1;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l11 = 0;
$l7 = $l2;
$t10 = ($l9 !== 0);
if ($t10) { break 6; }
$l3 = $l2;
break 8;
} while (false);
do {
$t11 = (($l13 | 32) === 101);
if ($t11) { break 1; }
$l11 = 0;
$l9 = $l7;
break 4;
} while (false);
$l13 = 0;
do {
$l9 = __add64($l7, 1);
$t12 = !__ltu64($l9, $l2);
if ($t12) { break 1; }
do {
$t13 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t13;
$t14 = ($l5 !== 45);
if ($t14) { break 1; }
$l9 = __add64($l7, 2);
$l13 = 1;
break 2;
} while (false);
$l9 = ((($l5 & 255) === 43)) ? (__add64($l7, 2)) : $l9;
} while (false);
$t15 = !__ltu64($l9, $l2);
if ($t15) { break 4; }
$l5 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = __loadI328U($l5);
$t17 = (((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t17) { break 4; }
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t18 = ($l2 !== $l9);
if ($t18) { break 1; }
$l9 = $l2;
break 4;
} while (false);
$t19 = __loadI328U($l5);
$l6 = ($t19 + 4294967248) & 0xFFFFFFFF;
$t20 = (($l6 & 255) > 9);
if ($t20) { break 3; }
$l11 = (($l11 < 1000000000000)) ? (__add64((__mul64($l11, 10)), ($l6 & 255))) : $l11;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F41::run(713143897, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = (($l11 < 1000000000000)) ? $l11 : 1000000000000;
$l11 = ($l13) ? (__sub64(0, $l11)) : $l11;
} while (false);
$t21 = !__ltu64($l9, $l2);
if ($t21) { break 2; }
} while (false);
$l7 = 1;
$l3 = $l9;
break 4;
} while (false);
do {
do {
$t22 = (((int)(($l12 === 0))) === 0);
if ($t22) { break 1; }
$l16 = 0.0;
break 2;
} while (false);
$l9 = __add64($l11, $l10);
do {
$t23 = $l8 & 1;
if ($t23) { break 1; }
do {
$l5 = (int)(__ltu64(9007199254740992, $l12));
$t24 = $l5;
if ($t24) { break 1; }
$t25 = __ltu64(44, (__add64($l9, 22)));
if ($t25) { break 1; }
$l5 = ($l9 & 0xFFFFFFFF);
$l16 = __u64tof($l12);
do {
$t26 = ($l9 < 0);
if ($t26) { break 1; }
$t27 = __loadF64((((($l5 << (3 & 31)) & 0xFFFFFFFF) + 428272) & 0xFFFFFFFF));
$l16 = $t27 * $l16;
break 4;
} while (false);
$t28 = __loadF64(((428272 - (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = __fdiv($l16, $t28);
break 3;
} while (false);
$t29 = $l5;
if ($t29) { break 1; }
$t30 = __ltu64(14, (__add64($l9, -23)));
if ($t30) { break 1; }
do {
$t31 = __loadF64((((((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 428096) & 0xFFFFFFFF));
$l10 = __sat_u64($t31);
$t32 = ($l10 === 0);
if ($t32) { break 1; }
$t33 = __ltu64((__divu64(9007199254740992, $l10)), $l12);
if ($t33) { break 2; }
$t34 = F2184::run($l12, $l9);
$l16 = $t34;
break 3;
} while (false);
F39::run(713143897, 434);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = F2184::run($l12, $l9);
$t36 = F2178::run($l1, $l2, $l3, $l7, $l11, $t35);
$l16 = $t36;
} while (false);
$l3 = \unpack('q', \pack('e', ($l4 * $l16)))[1];
$l7 = 0;
break 3;
} while (false);
do {
$l7 = __sub64($l2, $l3);
$t37 = ($l7 === 8);
if ($t37) { break 1; }
$t38 = ((($l7 & 0xFFFFFFFF)) !== 3);
if ($t38) { break 2; }
$t39 = __loadI328U((($l5 + 2) & 0xFFFFFFFF));
$l13 = $t39 | 32;
$t40 = __loadI328U((($l5 + 1) & 0xFFFFFFFF));
$l5 = $t40 | 32;
do {
$l6 = $l6 | 32;
$t41 = ($l6 !== 105);
if ($t41) { break 1; }
$t42 = (($l5 & 255) !== 110);
if ($t42) { break 1; }
$t43 = (($l13 & 255) !== 102);
if ($t43) { break 1; }
$l3 = \unpack('q', \pack('e', (__fdiv($l4, (0.0)))))[1];
$l7 = 0;
break 4;
} while (false);
$t44 = ($l6 !== 110);
if ($t44) { break 2; }
$t45 = (($l5 & 255) !== 97);
if ($t45) { break 2; }
$t46 = (($l13 & 255) !== 110);
if ($t46) { break 2; }
$l3 = 9221120237041090560;
$l7 = 0;
break 3;
} while (false);
$t47 = __loadI64($l5);
$t48 = (($t47 & -2314885530818453537) !== 6436850368004902473);
if ($t48) { break 1; }
$l3 = \unpack('q', \pack('e', (__fdiv($l4, (0.0)))))[1];
$l7 = 0;
break 2;
} while (false);
$l7 = 1;
} while (false);
__storeI64($l0, $l7);
__storeI64($l0 + 8, $l3);
}
}
