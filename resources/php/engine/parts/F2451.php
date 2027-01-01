<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2451 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
$l3 = __add64($l1, $l3);
$t0 = __ltu64($l3, $l1);
if ($t0) { break 1; }
do {
$l4 = __add64($l2, $l4);
$t1 = !__ltu64($l4, $l2);
if ($t1) { break 1; }
F45::run(516638092, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI64($l0 + 48);
$l9 = $t2;
$l10 = (__ltu64($l3, $l9)) ? $l3 : $l9;
$t3 = !__ltu64($l1, $l10);
if ($t3) { break 3; }
$t4 = __loadI64($l0 + 56);
$l11 = $t4;
$l9 = (__ltu64($l4, $l11)) ? $l4 : $l11;
$t5 = !__ltu64($l2, $l9);
if ($t5) { break 3; }
$l12 = __add64($l11, 1);
$t6 = (((int)(($l12 === 0))) === 0);
if ($t6) { break 2; }
F45::run(516638092, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l8 + 48) & 0xFFFFFFFF, $l1, 0, $l11, 0);
F20::run(($l8 + 64) & 0xFFFFFFFF, $l10, 0, $l11, 0);
$t7 = __loadI328U($l0 + 64);
$l13 = $t7;
$l14 = ($l5 + (($l13) ? 2744 : 2712)) & 0xFFFFFFFF;
$l15 = ($l5 + (($l13) ? 2712 : 2744)) & 0xFFFFFFFF;
$l16 = ($l5 + 2728) & 0xFFFFFFFF;
$l17 = ($l5 + 2696) & 0xFFFFFFFF;
$t8 = __loadI64($l8 + 72);
$l18 = (int)(($t8 !== 0));
$t9 = __loadI64($l8 + 56);
$l13 = (int)(($t9 !== 0));
$t10 = __loadI32($l0);
$l5 = $t10;
$t11 = __loadI64($l0 + 8);
$l19 = $t11;
$t12 = __loadI64($l8 + 64);
$l20 = $t12;
$t13 = __loadI64($l8 + 48);
$l21 = $t13;
$l3 = $l2;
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
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l9 !== $l3);
if ($t14) { break 1; }
$l4 = __mul64($l1, $l12);
$t15 = __loadI32($l0 + 24);
$l13 = $t15;
$t16 = __loadI64($l0 + 32);
$l20 = $t16;
$l3 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l10 === $l3);
if ($t17) { break 4; }
F20::run(($l8 + 32) & 0xFFFFFFFF, $l3, 0, $l12, 0);
$t18 = __loadI64($l8 + 40);
$t19 = (((int)(($t18 === 0))) === 0);
if ($t19) { break 11; }
$t20 = __loadI64($l8 + 32);
$l22 = $t20;
$l21 = __add64($l22, $l2);
$t21 = __ltu64($l21, $l22);
if ($t21) { break 12; }
$t22 = !__ltu64($l21, $l20);
if ($t22) { break 13; }
F1085::run(($l13 + (__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l15, $l6);
$l21 = __add64($l4, $l9);
$t23 = __ltu64($l21, $l4);
if ($t23) { break 14; }
$t24 = !__ltu64($l21, $l20);
if ($t24) { break 15; }
F1085::run(($l13 + (__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l14, $l6);
$l3 = __add64($l3, 1);
$l4 = __add64($l4, $l12);
continue 1;
}
} while (false);
$t25 = $l13;
if ($t25) { break 3; }
$l4 = __add64($l21, $l3);
$t26 = __ltu64($l4, $l21);
if ($t26) { break 4; }
$t27 = !__ltu64($l4, $l19);
if ($t27) { break 5; }
F1085::run(($l5 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l17, $l6);
$t28 = $l18;
if ($t28) { break 6; }
$l4 = __add64($l20, $l3);
$t29 = __ltu64($l4, $l20);
if ($t29) { break 7; }
$t30 = !__ltu64($l4, $l19);
if ($t30) { break 8; }
F1085::run(($l5 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l16, $l6);
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$t31 = (($l7 & 1) === 0);
if ($t31) { break 18; }
do {
$l22 = __add64($l1, 1);
$t32 = !__ltu64($l22, $l10);
if ($t32) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l22 === $l10);
if ($t33) { break 2; }
F20::run(($l8 + 16) & 0xFFFFFFFF, $l22, 0, $l11, 0);
$l22 = __add64($l22, 1);
$t34 = __loadI64($l8 + 24);
$l6 = (int)(($t34 !== 0));
$t35 = __loadI64($l8 + 16);
$l21 = $t35;
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l9 === $l3);
if ($t36) { continue 2; }
$t37 = $l6;
if ($t37) { break 15; }
$l4 = __add64($l21, $l3);
$t38 = __ltu64($l4, $l21);
if ($t38) { break 16; }
$t39 = !__ltu64($l4, $l19);
if ($t39) { break 17; }
__storeI328((((($l5 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF), 1);
$l3 = __add64($l3, 1);
continue 1;
}
break;
}
} while (false);
$l19 = __add64($l2, 1);
$t40 = !__ltu64($l19, $l9);
if ($t40) { break 18; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l1 === $l10);
if ($t41) { break 19; }
F20::run($l8, $l1, 0, $l12, 0);
$l1 = __add64($l1, 1);
$t42 = __loadI64($l8 + 8);
$l5 = (int)(($t42 !== 0));
$t43 = __loadI64($l8);
$l21 = $t43;
$l3 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = !__ltu64($l3, $l9);
if ($t44) { continue 2; }
$t45 = $l5;
if ($t45) { break 17; }
$l4 = __add64($l21, $l3);
$t46 = __ltu64($l4, $l21);
if ($t46) { break 18; }
$t47 = !__ltu64($l4, $l20);
if ($t47) { break 19; }
__storeI328((((($l13 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF), 1);
$l3 = __add64($l3, 1);
continue 1;
}
break;
}
} while (false);
F45::run(516638092, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(516638092, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(516638092, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
}
}
