<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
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
$t2 = F724::run($l1, $l2, $l3);
$l9 = $t2 & 65535;
$l10 = __add64($l8, (__mul64($l9, 6)));
$t3 = __ltu64($l10, $l8);
if ($t3) { break 1; }
do {
$t4 = __ltu64($l4, $l10);
if ($t4) { break 1; }
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l11 === $l9);
if ($t5) { break 1; }
$l15 = __add64($l11, 1);
$l10 = 0;
$l16 = 0;
$l17 = __add64((__mul64($l11, 6)), $l8);
$t6 = F723::run($l1, $l2, $l17);
$l18 = $t6;
$l19 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === $l10);
if ($t7) { break 3; }
do {
$t8 = __loadI32($l19);
$t9 = ($t8 === $l18);
if ($t9) { break 1; }
$l19 = ($l19 + 4) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 2;
} while (false);
break;
}
$l11 = $l15;
$t10 = (__s32($l16) < __s32(0));
if ($t10) { continue 3; }
do {
$l11 = __add64($l17, 4);
$t11 = __ltu64($l11, $l17);
if ($t11) { break 1; }
do {
$t12 = F724::run($l1, $l2, $l11);
$l17 = __add64($l3, ($t12 & 65535));
$t13 = __ltu64($l17, $l3);
if ($t13) { break 1; }
do {
$l20 = __add64($l17, 4);
$t14 = __ltu64($l20, $l17);
if ($t14) { break 1; }
$l11 = $l15;
$t15 = __ltu64($l4, $l20);
if ($t15) { continue 6; }
do {
$t16 = F724::run($l1, $l2, __add64($l17, 2));
$l17 = $t16 & 65535;
$l21 = __add64($l20, ($l17 << (1 & 63)));
$t17 = __ltu64($l21, $l20);
if ($t17) { break 1; }
$l11 = $l15;
$t18 = __ltu64($l4, $l21);
if ($t18) { continue 7; }
$l11 = 0;
$l22 = ($l10 & 0xFFFFFFFF);
$l18 = $l22 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === $l17);
if ($t19) { break 7; }
$l21 = __add64($l11, 1);
$t20 = F724::run($l1, $l2, __add64(($l11 << (1 & 63)), $l20));
$l23 = $t20;
$l16 = $l23 & 65535;
$l10 = $l12;
$l19 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l10 === 0);
if ($t21) { break 2; }
do {
$t22 = __loadI3216U($l19);
$t23 = ($t22 !== $l16);
if ($t23) { break 1; }
$t24 = __loadI328U((($l19 + 2) & 0xFFFFFFFF));
$t25 = ($t24 === $l18);
if ($t25) { break 4; }
} while (false);
$l10 = __add64($l10, -1);
$l19 = ($l19 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t26 = __ltu64($l12, $l13);
if ($t26) { break 1; }
$t27 = ($l12 === -1);
if ($t27) { break 2; }
F68::run(($l7 + 48) & 0xFFFFFFFF, $l14, $l12, $l13, 4, 1337846489);
$t28 = __loadI32($l7 + 48);
$l14 = $t28;
$t29 = __loadI64($l7 + 56);
$l13 = $t29;
} while (false);
$l19 = ($l14 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l19 + 2, $l22);
__storeI3216($l19, $l23);
$l12 = __add64($l12, 1);
break 2;
} while (false);
F44::run(668923244, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l21;
continue 1;
}
} while (false);
F38::run(668923244, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(668923244, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(668923244, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(668923244, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = __ltu64($l12, 2);
if ($t30) { break 1; }
$l16 = 0;
$l6 = 0;
F138::run(($l7 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l12, 0, 1337846489);
$t31 = __loadI32($l7 + 24);
$l18 = $t31;
$t32 = __loadI64($l7 + 40);
$l15 = $t32;
$l19 = $l14;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l12 === $l10);
if ($t33) { break 2; }
$t34 = __loadI6416U($l19);
$t35 = __loadI648U((($l19 + 2) & 0xFFFFFFFF));
$l11 = (($t34 << (32 & 63)) | $l6) | $t35;
do {
$t36 = __ltu64($l10, $l15);
if ($t36) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l18, $l10, $l15, 8, 1337846489);
$t37 = __loadI32($l7 + 8);
$l18 = $t37;
$t38 = __loadI64($l7 + 16);
$l15 = $t38;
} while (false);
__storeI64((($l18 + $l16) & 0xFFFFFFFF), $l11);
$l10 = __add64($l10, 1);
$l19 = ($l19 + 4) & 0xFFFFFFFF;
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l6 = __add64($l6, 256);
continue 1;
}
} while (false);
F735::run($l18, $l12);
$l10 = $l12;
$l16 = $l18;
$l19 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t39 = ($l10 !== 0);
if ($t39) { break 1; }
$t40 = ($l15 === 0);
if ($t40) { break 3; }
F70::run($l18);
break 3;
} while (false);
$t41 = __loadI64($l16);
$l6 = $t41;
__storeI648((($l19 + 2) & 0xFFFFFFFF), $l6);
__storeI6416($l19, __shru64($l6, 32));
$l10 = __add64($l10, -1);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l19 = ($l19 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l14);
break 6;
} while (false);
$l11 = $l15;
continue 1;
}
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
F38::run(668923244, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(668923244, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
