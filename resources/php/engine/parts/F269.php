<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F269 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 0);
do {
do {
$l8 = __add64($l3, 2);
$t0 = __ltu64($l8, $l3);
if ($t0) { break 1; }
do {
$t1 = !__ltu64($l4, $l8);
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
do {
$t2 = F259::run($l1, $l2, $l3);
$l9 = $t2 & 65535;
$l10 = __add64($l8, (__mul64($l9, 6)));
$t3 = __ltu64($l10, $l8);
if ($t3) { break 1; }
do {
$t4 = __ltu64($l4, $l10);
if ($t4) { break 1; }
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l11 === $l9);
if ($t5) { break 1; }
$l12 = __add64($l11, 1);
$l10 = 0;
$l13 = 0;
$l14 = __add64((__mul64($l11, 6)), $l8);
$t6 = F258::run($l1, $l2, $l14);
$l15 = $t6;
$l16 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === $l10);
if ($t7) { break 3; }
do {
$t8 = __loadI32($l16);
$t9 = ($t8 === $l15);
if ($t9) { break 1; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 2;
} while (false);
break;
}
$l11 = $l12;
$t10 = (__s32($l13) < __s32(0));
if ($t10) { continue 3; }
do {
$l11 = __add64($l14, 4);
$t11 = __ltu64($l11, $l14);
if ($t11) { break 1; }
do {
$t12 = F259::run($l1, $l2, $l11);
$l14 = __add64($l3, ($t12 & 65535));
$t13 = __ltu64($l14, $l3);
if ($t13) { break 1; }
do {
$l17 = __add64($l14, 4);
$t14 = __ltu64($l17, $l14);
if ($t14) { break 1; }
$l11 = $l12;
$t15 = __ltu64($l4, $l17);
if ($t15) { continue 6; }
do {
$t16 = F259::run($l1, $l2, __add64($l14, 2));
$l18 = $t16 & 65535;
$l14 = __add64($l17, ($l18 << (1 & 63)));
$t17 = __ltu64($l14, $l17);
if ($t17) { break 1; }
$l11 = $l12;
$t18 = __ltu64($l4, $l14);
if ($t18) { continue 7; }
$l11 = 0;
$l19 = ($l10 & 0xFFFFFFFF);
$l15 = $l19 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === $l18);
if ($t19) { break 7; }
$l14 = __add64($l11, 1);
$t20 = F259::run($l1, $l2, __add64(($l11 << (1 & 63)), $l17));
$l20 = $t20;
$t21 = __loadI32($l7 + 56);
$l16 = $t21;
$t22 = __loadI64($l7 + 64);
$l10 = $t22;
$l13 = $l20 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l10 === 0);
if ($t23) { break 2; }
do {
$t24 = __loadI3216U($l16);
$t25 = ($t24 !== $l13);
if ($t25) { break 1; }
$t26 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t27 = ($t26 === $l15);
if ($t27) { break 4; }
} while (false);
$l10 = __add64($l10, -1);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = F74::run(($l7 + 56) & 0xFFFFFFFF, 4, 1337846489);
$l16 = $t28;
__storeI328($l16 + 2, $l19);
__storeI3216($l16, $l20);
} while (false);
$l11 = $l14;
continue 1;
}
} while (false);
F45::run(668923244, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t29 = __loadI64($l7 + 64);
$l6 = $t29;
$t30 = __ltu64($l6, 2);
if ($t30) { break 1; }
$l10 = 0;
F78::run(($l7 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l6, 0, 1337846489);
__storeI64($l7 + 40, 0);
__storeI32($l7 + 36, 0);
$t31 = __loadI64($l7 + 24);
__storeI64($l7 + 48, $t31);
$t32 = __loadI64($l7 + 8);
__storeI6432($l7 + 32, $t32);
$l2 = $l6 << (8 & 63);
$t33 = __loadI32($l7 + 56);
$l13 = $t33;
$l16 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l2 === $l10);
if ($t34) { break 2; }
$t35 = __loadI6416U($l16);
$l11 = $t35;
$t36 = __loadI648U((($l16 + 2) & 0xFFFFFFFF));
$l14 = $t36;
$t37 = F74::run(($l7 + 32) & 0xFFFFFFFF, 8, 1337846489);
__storeI64($t37, $l14 | (($l11 << (32 & 63)) | $l10));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l10 = __add64($l10, 256);
continue 1;
}
} while (false);
$t38 = __loadI32($l7 + 32);
$l15 = $t38;
$t39 = __loadI64($l7 + 40);
$l10 = $t39;
F276::run($l15, $l10);
$l16 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
$t41 = (((int)(($l6 === 0))) === 0);
if ($t41) { break 2; }
F48::run(668923244, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = __loadI64($l7 + 48);
$t43 = ($t42 === 0);
if ($t43) { break 3; }
F85::run($l15);
break 3;
} while (false);
$t44 = __loadI64($l16);
$l11 = $t44;
__storeI648((($l13 + 2) & 0xFFFFFFFF), $l11);
__storeI6416($l13, __shru64($l11, 32));
$l10 = __add64($l10, -1);
$l6 = __add64($l6, -1);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t45 = __loadI64($l7 + 72);
__storeI64($l0 + 16, $t45);
$t46 = __loadI64($l7 + 64);
__storeI64($l0 + 8, $t46);
$t47 = __loadI64($l7 + 56);
__storeI64($l0, $t47);
break 6;
} while (false);
$l11 = $l12;
continue 1;
}
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
F45::run(668923244, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
