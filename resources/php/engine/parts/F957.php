<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F957 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l2 + 40);
$l7 = $t0;
$l8 = 0;
$l9 = 0.0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l8 & 0xFFFFFFFF);
$l11 = __mul32($l10, 104);
$l12 = ($l3 + (((((__add64($l5, $l8)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === $l8);
if ($t1) { break 2; }
$t2 = __loadI64($l2 + 40);
$l13 = $t2;
$t3 = !__ltu64($l8, $l13);
if ($t3) { break 4; }
$t4 = __loadI32($l2 + 32);
$l14 = $t4;
$t5 = __loadF64((((($l14 + $l11) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l15 = $t5;
do {
$t6 = (((int)(($l9 > (0.0)))) === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI64($l2 + 48);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l6 + 104, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l13);
__storeI32($l6 + 104, $l14);
F353::run(($l6 + 104) & 0xFFFFFFFF, $l13, $l13, 2000757319);
$t9 = __loadI32($l6 + 104);
$l14 = $t9;
__storeI32($l2 + 32, $l14);
$t10 = __loadI64($l6 + 112);
__storeI64($l2 + 40, $t10);
$t11 = __loadI64($l6 + 120);
__storeI64($l2 + 48, $t11);
} while (false);
F171::run($l0, ($l14 + $l11) & 0xFFFFFFFF, 0.0, $l9);
} while (false);
$l13 = __add64($l5, $l8);
$t12 = __ltu64($l13, $l5);
if ($t12) { break 5; }
do {
do {
$t13 = !__ltu64($l13, $l4);
if ($t13) { break 1; }
$t14 = __loadF64($l12);
$l16 = $t14;
$t15 = (((int)(($l16 <= (0.0001)))) === 0);
if ($t15) { break 2; }
} while (false);
$l8 = __add64($l8, 1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = __loadI64($l2 + 40);
$l13 = $t16;
$t17 = !__ltu64($l8, $l13);
if ($t17) { break 5; }
$t18 = __loadI32($l2 + 32);
$l11 = $t18;
$l12 = __mul32($l10, 104);
$t19 = __loadF64((($l11 + $l12) & 0xFFFFFFFF) + 24);
$l17 = $l16 + $t19;
do {
$t20 = __loadI64($l2 + 48);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 88, $l13);
__storeI32($l6 + 80, $l11);
F353::run(($l6 + 80) & 0xFFFFFFFF, $l13, $l13, 2000757319);
$t22 = __loadI32($l6 + 80);
$l11 = $t22;
__storeI32($l2 + 32, $l11);
$t23 = __loadI64($l6 + 88);
__storeI64($l2 + 40, $t23);
$t24 = __loadI64($l6 + 96);
__storeI64($l2 + 48, $t24);
} while (false);
__storeF64((($l11 + $l12) & 0xFFFFFFFF) + 24, $l17);
do {
do {
$l12 = ($l11 + $l12) & 0xFFFFFFFF;
$t25 = __loadI64($l12 + 40);
$l13 = $t25;
$t26 = (((int)(($l13 === 0))) === 0);
if ($t26) { break 1; }
$l11 = 437376;
break 2;
} while (false);
$t27 = __loadI32($l12 + 32);
$l11 = $t27;
$t28 = __loadI64($l12 + 48);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l6 + 56, 0);
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, $l13);
__storeI32($l6 + 56, $l11);
F353::run(($l6 + 56) & 0xFFFFFFFF, $l13, $l13, 2000757319);
$t30 = __loadI32($l6 + 56);
$l11 = $t30;
__storeI32($l12 + 32, $l11);
$t31 = __loadI64($l6 + 64);
__storeI64($l12 + 40, $t31);
$t32 = __loadI64($l6 + 72);
__storeI64($l12 + 48, $t32);
} while (false);
$l18 = __add64($l8, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l13 === 0);
if ($t33) { break 2; }
do {
$t34 = __loadI328U((($l11 + 103) & 0xFFFFFFFF));
$t35 = $t34 & 4;
if ($t35) { break 1; }
$t36 = __loadI64($l0 + 264);
$t37 = __loadI32((($l11 + 84) & 0xFFFFFFFF));
$l12 = $t37;
$t38 = !__ltu64($l12, $t36);
if ($t38) { break 9; }
$t39 = __loadI32($l0 + 256);
$t40 = __loadI328U((($t39 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2874);
F1524::run($l0, $l1, $l11, $t40, $l16);
} while (false);
$l13 = __add64($l13, -1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ($l9 + $l15) + (0.5);
$l19 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l19 === $l8);
if ($t41) { break 2; }
$t42 = __loadI64($l2 + 40);
$l20 = $t42;
$t43 = !__ltu64($l19, $l20);
if ($t43) { break 9; }
$t44 = __loadI32($l2 + 32);
$l11 = $t44;
$l12 = __mul32((($l19 & 0xFFFFFFFF)), 104);
$t45 = __loadI64((($l11 + $l12) & 0xFFFFFFFF) + 40);
$l13 = $t45;
do {
do {
$t46 = __loadI64($l2 + 48);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$l20 = $l13;
break 2;
} while (false);
__storeI64($l6 + 32, 0);
__storeI64($l6 + 48, 0);
__storeI64($l6 + 40, $l20);
__storeI32($l6 + 32, $l11);
F353::run(($l6 + 32) & 0xFFFFFFFF, $l20, $l20, 2000757319);
$t48 = __loadI32($l6 + 32);
$l11 = $t48;
__storeI32($l2 + 32, $l11);
$t49 = __loadI64($l6 + 40);
__storeI64($l2 + 40, $t49);
$t50 = __loadI64($l6 + 48);
__storeI64($l2 + 48, $t50);
$t51 = __loadI64((($l11 + $l12) & 0xFFFFFFFF) + 40);
$l20 = $t51;
} while (false);
$t52 = __ltu64($l20, $l13);
if ($t52) { break 10; }
do {
do {
$t53 = (((int)(($l20 === 0))) === 0);
if ($t53) { break 1; }
$l11 = 437376;
break 2;
} while (false);
$l12 = ($l11 + $l12) & 0xFFFFFFFF;
$t54 = __loadI32($l12 + 32);
$l11 = $t54;
$t55 = __loadI64($l12 + 48);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l6 + 8, 0);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l20);
__storeI32($l6 + 8, $l11);
F353::run(($l6 + 8) & 0xFFFFFFFF, $l20, $l20, 2000757319);
$t57 = __loadI32($l6 + 8);
$l11 = $t57;
__storeI32($l12 + 32, $l11);
$t58 = __loadI64($l6 + 16);
__storeI64($l12 + 40, $t58);
$t59 = __loadI64($l6 + 24);
__storeI64($l12 + 48, $t59);
} while (false);
$l19 = __add64($l19, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l13 === 0);
if ($t60) { continue 2; }
do {
$t61 = __loadI328U((($l11 + 103) & 0xFFFFFFFF));
$t62 = $t61 & 4;
if ($t62) { break 1; }
$t63 = __loadF64((($l11 + 8) & 0xFFFFFFFF));
$t64 = __loadF64((($l11 + 24) & 0xFFFFFFFF));
$t65 = (((int)((($t63 + $t64) > $l15))) === 0);
if ($t65) { break 1; }
$t66 = __loadI64($l0 + 264);
$t67 = __loadI32((($l11 + 84) & 0xFFFFFFFF));
$l12 = $t67;
$t68 = !__ltu64($l12, $t66);
if ($t68) { break 13; }
$t69 = __loadI32($l0 + 256);
$t70 = __loadI328U((($t69 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2874);
F1524::run($l0, $l1, $l11, $t70, $l16);
} while (false);
$l13 = __add64($l13, -1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l9 = $l9 + $l16;
$l8 = $l18;
continue 2;
} while (false);
break;
}
$t71 = __loadF64($l2 + 24);
__storeF64($l2 + 24, $l9 + $t71);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
$s0 = $l9;
return $s0;
} while (false);
F41::run(1000378659, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1000378659, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1000378659, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1000378659, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1000378659, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1000378659, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1000378659, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
