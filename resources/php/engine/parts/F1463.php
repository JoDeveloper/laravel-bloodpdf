<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1463 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l18 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
$l19 = 0.0;
$l20 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l15 === $l20);
if ($t0) { break 2; }
$l21 = __add64($l14, $l20);
$t1 = __ltu64($l21, $l14);
if ($t1) { break 6; }
$l20 = __add64($l20, 1);
$t2 = !__ltu64($l21, $l5);
if ($t2) { continue 1; }
$t3 = !__ltu64($l21, $l11);
if ($t3) { break 5; }
$l22 = ($l21 & 0xFFFFFFFF);
$t4 = __loadI328U((($l10 + $l22) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { continue 1; }
$t6 = !__ltu64($l21, $l3);
if ($t6) { break 4; }
do {
do {
$t7 = __loadI328U((($l2 + $l22) & 0xFFFFFFFF));
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadF64((($l4 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t9;
break 2;
} while (false);
$t10 = !__ltu64($l21, $l1);
if ($t10) { break 4; }
$l22 = ($l22 << (3 & 31)) & 0xFFFFFFFF;
$t11 = __loadF64((($l4 + $l22) & 0xFFFFFFFF));
$t12 = __loadF64((($l0 + $l22) & 0xFFFFFFFF));
$t13 = F152::run($t11, $t12);
$l23 = $t13;
} while (false);
$l19 = $l19 + $l23;
continue 1;
}
} while (false);
$t14 = F152::run(0.0, $l17 - ($l16 + $l19));
$l19 = $t14;
$t15 = (((int)(($l19 > (0.001)))) === 0);
if ($t15) { break 5; }
$l20 = 0;
$l10 = $l12;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t16 = ($l13 !== $l20);
if ($t16) { break 1; }
$l20 = $l13;
break 3;
} while (false);
$t17 = __loadI64($l10);
$l21 = $t17;
$t18 = !__ltu64($l21, $l3);
if ($t18) { break 3; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
$t19 = __loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t20 = ($t19 !== 1);
if ($t20) { continue 1; }
break;
}
$l20 = __add64($l20, -1);
} while (false);
__storeI64($l18 + 24, 0);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
$l22 = (int)(!__ltu64($l20, $l13));
$l24 = (int)(__ltu64($l20, $l13));
$l20 = $l13;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l20 !== 0);
if ($t21) { break 1; }
$t22 = __loadI32($l18 + 8);
$l25 = $t22;
$t23 = __loadI64($l18 + 16);
$l14 = $t23;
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
$t24 = (((int)(($l19 > (0.001)))) === 0);
if ($t24) { break 2; }
$l21 = 0;
$l20 = $l14;
$l10 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l20 === 0);
if ($t25) { break 2; }
$l20 = __add64($l20, -1);
$t26 = __loadI648U($l10);
$l21 = __add64($l21, $t26);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t27 = ($l21 !== 0);
if ($t27) { break 1; }
$l21 = $l14;
$l15 = $l13;
$l10 = $l12;
$l22 = $l25;
do {
$t28 = $l24 & 1;
if ($t28) { break 1; }
$t29 = __loadI64($l18 + 24);
$t30 = (((int)(($t29 === 0))) === 0);
if ($t30) { break 5; }
break 28;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = (((int)(($l21 === 0))) === 0);
if ($t31) { break 1; }
$l24 = 0;
continue 4;
} while (false);
$t32 = ($l15 === 0);
if ($t32) { break 6; }
$t33 = __loadI64($l10);
$l20 = $t33;
$t34 = !__ltu64($l20, $l7);
if ($t34) { break 7; }
$l26 = 1;
do {
$l27 = ($l20 & 0xFFFFFFFF);
$t35 = __loadI328U((($l6 + $l27) & 0xFFFFFFFF));
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$t37 = !__ltu64($l20, $l3);
if ($t37) { break 9; }
do {
do {
$t38 = __loadI328U((($l2 + $l27) & 0xFFFFFFFF));
$t39 = $t38;
if ($t39) { break 1; }
$t40 = !__ltu64($l20, $l5);
if ($t40) { break 14; }
$t41 = !__ltu64($l20, $l1);
if ($t41) { break 12; }
$l24 = ($l27 << (3 & 31)) & 0xFFFFFFFF;
$t42 = __loadF64((($l4 + $l24) & 0xFFFFFFFF));
$t43 = __loadF64((($l0 + $l24) & 0xFFFFFFFF));
$t44 = F152::run($t42, $t43);
$l17 = $t44;
break 2;
} while (false);
$t45 = !__ltu64($l20, $l5);
if ($t45) { break 12; }
$t46 = __loadF64((($l4 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t46;
} while (false);
$t47 = !__ltu64($l20, $l9);
if ($t47) { break 13; }
$t48 = __loadF64((($l8 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t49 = ($t48 > ($l17 + (0.001)));
if ($t49) { break 1; }
$l26 = 0;
} while (false);
__storeI328($l22, $l26);
$l21 = __add64($l21, -1);
$l15 = __add64($l15, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = __fdiv($l19, (__u64tof($l21)));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (__ltu64($l14, $l20)) ? $l20 : $l14;
$l10 = ((($l20 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l13 === $l20);
if ($t50) { continue 3; }
$t51 = ($l21 === $l20);
if ($t51) { break 13; }
$l20 = __add64($l20, 1);
$l22 = ($l25 + $l10) & 0xFFFFFFFF;
$l27 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = $l27;
$t52 = __loadI328U((($l22 + 1) & 0xFFFFFFFF));
$t53 = ($t52 !== 1);
if ($t53) { continue 1; }
break;
}
$t54 = __loadI64((($l12 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t54;
$t55 = !__ltu64($l21, $l3);
if ($t55) { break 13; }
do {
do {
$l10 = ($l21 & 0xFFFFFFFF);
$l22 = ($l2 + $l10) & 0xFFFFFFFF;
$t56 = __loadI328U($l22);
$t57 = $t56;
if ($t57) { break 1; }
$t58 = !__ltu64($l21, $l5);
if ($t58) { break 18; }
$t59 = !__ltu64($l21, $l1);
if ($t59) { break 16; }
$l26 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$t60 = __loadF64((($l4 + $l26) & 0xFFFFFFFF));
$t61 = __loadF64((($l0 + $l26) & 0xFFFFFFFF));
$t62 = F152::run($t60, $t61);
$l23 = $t62;
break 2;
} while (false);
$t63 = !__ltu64($l21, $l5);
if ($t63) { break 16; }
$t64 = __loadF64((($l4 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t64;
} while (false);
$t65 = !__ltu64($l21, $l7);
if ($t65) { break 17; }
$l17 = $l16;
do {
$t66 = __loadI328U((($l6 + $l10) & 0xFFFFFFFF));
$t67 = ($t66 !== 1);
if ($t67) { break 1; }
$t68 = !__ltu64($l21, $l9);
if ($t68) { break 19; }
$t69 = __loadF64((($l8 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t70 = F375::run($t69 - $l23, 0.0, $l16);
$l17 = $t70;
$t71 = (((int)(($l17 < $l16))) === 0);
if ($t71) { break 1; }
__storeI328((($l25 + $l27) & 0xFFFFFFFF), 0);
} while (false);
$t72 = !__ltu64($l21, $l1);
if ($t72) { break 19; }
__storeF64((($l0 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l23 + $l17);
__storeI328($l22, 0);
$l19 = $l19 - $l17;
continue 1;
}
break;
}
} while (false);
$t73 = __loadI64($l18 + 24);
$t74 = ($t73 === 0);
if ($t74) { break 24; }
} while (false);
F85::run($l25);
break 23;
} while (false);
F48::run(686580903, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t75 = __loadI64($l10);
$l21 = $t75;
$t76 = !__ltu64($l21, $l3);
if ($t76) { break 1; }
$t77 = __loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F909::run(($l18 + 8) & 0xFFFFFFFF, $l22 | $t77);
$l20 = __add64($l20, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(686580903, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(686580903, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l18 + 32) & 0xFFFFFFFF;
}
}
