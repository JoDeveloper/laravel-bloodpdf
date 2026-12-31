<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1636 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = __loadI64($l4 + 8);
$t1 = ($t0 !== 8192);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 48);
$l7 = $t2;
$l8 = __add64($l7, $l1);
$t3 = __ltu64($l8, $l7);
if ($t3) { break 3; }
$t4 = __ltu64($l8, 65537);
if ($t4) { break 2; }
} while (false);
$t5 = F721::run(8192, 2, 2418488019);
$l9 = ($t5 & 0xFFFFFFFF);
do {
$t6 = __loadI64($l4 + 16);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l4);
F70::run($t8);
} while (false);
__storeI64($l4 + 16, 8192);
__storeI64($l4 + 8, 8192);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l9);
$l7 = 1;
} while (false);
do {
$l8 = __add64($l7, $l1);
$t9 = __ltu64($l8, $l7);
if ($t9) { break 1; }
__storeI64($l4 + 48, $l8);
do {
$t10 = __loadI32($l3 + 8);
$l10 = $t10;
$t11 = ($l10 >= 64);
if ($t11) { break 1; }
$l11 = ($l0 + 4) & 0xFFFFFFFF;
$l9 = ($l10 + 3) & 0xFFFFFFFF;
$l12 = ($l0 - (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l12 + 4) & 0xFFFFFFFF;
$t12 = __loadI64($l3);
$l14 = $t12 | ((($l2 & 1) ? 3 : 2) << ($l10 & 63));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t13 = !__ltu64($l8, $l1);
if ($t13) { break 1; }
do {
$t14 = __ltu64($l1, (__add64($l8, 4)));
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 8);
$l15 = $t15;
$l16 = ($l8 & 0xFFFFFFFF);
$t16 = __loadI32((($l0 + $l16) & 0xFFFFFFFF));
$l17 = $t16;
$l2 = (__mul32($l17, 2654435761)) >> (19 & 31);
$t17 = !__ltu64($l2, $l15);
if ($t17) { break 3; }
$l18 = ((__add64($l8, $l7)) & 0xFFFFFFFF);
$t18 = __loadI32($l4);
$l10 = $t18;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t19 = __loadI3216U((($l10 + $l2) & 0xFFFFFFFF));
$l19 = $t19;
$l20 = $l19;
do {
$t20 = __loadI64($l4 + 16);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l6 + 48, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, $l15);
__storeI32($l6 + 48, $l10);
F1145::run(($l6 + 48) & 0xFFFFFFFF, $l15, $l15, 2418488019);
$t22 = __loadI32($l6 + 48);
$l10 = $t22;
__storeI32($l4, $l10);
$t23 = __loadI64($l6 + 56);
__storeI64($l4 + 8, $t23);
$t24 = __loadI64($l6 + 64);
__storeI64($l4 + 16, $t24);
} while (false);
__storeI3216((($l10 + $l2) & 0xFFFFFFFF), $l18);
$t25 = __ltu64($l20, $l7);
if ($t25) { break 1; }
$l20 = __sub64($l20, $l7);
$t26 = !__ltu64($l20, $l8);
if ($t26) { break 1; }
$l21 = __sub64($l8, $l20);
$t27 = __ltu64(32767, $l21);
if ($t27) { break 1; }
$t28 = __loadI32((($l0 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t29 = ($t28 !== $l17);
if ($t29) { break 1; }
$l20 = __sub64($l1, $l8);
$l22 = (__ltu64($l20, 258)) ? $l20 : 258;
$l10 = ($l13 + $l19) & 0xFFFFFFFF;
$l2 = ($l11 + $l16) & 0xFFFFFFFF;
$l15 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l15;
$l15 = __add64($l20, 8);
$t30 = __ltu64($l22, $l15);
if ($t30) { break 2; }
$t31 = __loadI64($l2);
$l23 = $t31;
$t32 = __loadI64($l10);
$l24 = $t32;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t33 = ($l24 === $l23);
if ($t33) { continue 1; }
break;
}
$l20 = __add64((__shru64((__ctz64(($l23 ^ $l24))), 3)), $l20);
} while (false);
$l10 = ($l12 + (($l19 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l0 + (((__add64($l20, $l8)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = !__ltu64($l22, $l15);
if ($t34) { break 2; }
$t35 = !__ltu64($l20, $l22);
if ($t35) { break 2; }
$t36 = __loadI328U($l10);
$t37 = __loadI328U($l2);
$t38 = ($t36 !== $t37);
if ($t38) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
$l10 = ($l20 & 0xFFFFFFFF);
$t39 = ($l10 > 3);
if ($t39) { break 4; }
} while (false);
$t40 = ($l9 <= 63);
if ($t40) { break 4; }
F40::run(1209244009, 451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l14);
__storeI32($l3 + 8, ($l9 + 7) & 0xFFFFFFFF);
F1155::run($l3, $l5);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1209244009, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t41 = ($l10 >= 259);
if ($t41) { break 1; }
$t42 = ($l9 >= 64);
if ($t42) { break 2; }
$l18 = ($l21 & 0xFFFFFFFF);
$t43 = __loadI32((((($l10 << (2 & 31)) & 0xFFFFFFFF) + 382456) & 0xFFFFFFFF));
$l17 = $t43;
$l2 = (($l17 >> (16 & 31)) + $l9) & 0xFFFFFFFF;
do {
do {
$t44 = !__ltu64($l21, 5);
if ($t44) { break 1; }
$l19 = ($l18 + 4294967295) & 0xFFFFFFFF;
$t45 = ($l19 > $l18);
if ($t45) { break 5; }
$t46 = ($l2 >= 64);
if ($t46) { break 6; }
$l18 = ($l2 + 5) & 0xFFFFFFFF;
$t47 = __loadI648U((($l19 + 384068) & 0xFFFFFFFF));
$l22 = $t47 << ($l2 & 63);
break 2;
} while (false);
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l19 = (int)(($l18 > 255));
$l16 = ($l19) ? 8 : 0;
$l19 = ($l19) ? ($l18 >> (8 & 31)) : $l18;
$l25 = (int)(($l19 > 15));
$l16 = ($l25) ? ($l16 | 4) : $l16;
$l19 = ($l25) ? ($l19 >> (4 & 31)) : $l19;
$l25 = (int)(($l19 > 3));
$l16 = (($l25) ? ($l16 | 2) : $l16) | ((int)(((($l25) ? ($l19 >> (2 & 31)) : $l19) > 1)));
$l19 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t48 = ($l19 > $l16);
if ($t48) { break 6; }
$t49 = ($l2 >= 64);
if ($t49) { break 7; }
$t50 = __loadI328U(((((($l16 << (1 & 31)) & 0xFFFFFFFF) | (($l18 >> ($l19 & 31)) & 1)) + 384068) & 0xFFFFFFFF));
$l22 = ((((($l18 & (((4294967295 << ($l19 & 31)) & 0xFFFFFFFF) ^ 4294967295)) << (5 & 31)) & 0xFFFFFFFF) | $t50)) << ($l2 & 63);
$l18 = ((($l19 + $l2) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
} while (false);
$l15 = $l20 & 4294967295;
$l20 = ((($l17 & 65535)) << ($l9 & 63)) | $l22;
do {
$t51 = ($l10 > 6);
if ($t51) { break 1; }
$t52 = __ltu64($l1, (__add64($l8, 5)));
if ($t52) { break 1; }
$t53 = __loadI64($l4 + 8);
$l23 = $t53;
$l22 = __add64($l8, 1);
$t54 = __loadI32((($l0 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = (__mul32($t54, 2654435761)) >> (19 & 31);
$t55 = !__ltu64($l10, $l23);
if ($t55) { break 8; }
$l2 = ((__add64($l22, $l7)) & 0xFFFFFFFF);
$t56 = __loadI32($l4);
$l9 = $t56;
do {
$t57 = __loadI64($l4 + 16);
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l23);
__storeI32($l6 + 24, $l9);
F1145::run(($l6 + 24) & 0xFFFFFFFF, $l23, $l23, 2418488019);
$t59 = __loadI32($l6 + 24);
$l9 = $t59;
__storeI32($l4, $l9);
$t60 = __loadI64($l6 + 32);
__storeI64($l4 + 8, $t60);
$t61 = __loadI64($l6 + 40);
__storeI64($l4 + 16, $t61);
} while (false);
__storeI3216((($l9 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
} while (false);
$l9 = $l18;
break 9;
} while (false);
F41::run(1209244009, 233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(1209244009, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1209244009, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(1209244009, 266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1209244009, 350);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(1209244009, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1209244009, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t62 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t63 = __loadI3216U((((($t62 << (1 & 31)) & 0xFFFFFFFF) + 383492) & 0xFFFFFFFF));
$l10 = $t63;
$l20 = (($l10 & 4095)) << ($l9 & 63);
$l15 = 1;
$l9 = (($l10 >> (12 & 31)) + $l9) & 0xFFFFFFFF;
} while (false);
$l8 = __add64($l15, $l8);
$l14 = $l20 | $l14;
$t64 = ($l9 < 32);
if ($t64) { continue 1; }
do {
do {
$t65 = __loadI64($l5 + 8);
$l15 = $t65;
$l22 = __add64($l15, 4);
$l20 = (__ltu64($l15, $l22)) ? $l22 : $l15;
$t66 = __loadI64($l5 + 16);
$l23 = $t66;
$t67 = __ltu64($l23, $l20);
if ($t67) { break 1; }
__storeI64($l5 + 8, $l20);
$t68 = __loadI64($l5 + 16);
$l23 = $t68;
$t69 = __loadI32($l5);
$l10 = $t69;
break 2;
} while (false);
$t70 = __loadI32($l5);
$l24 = $l23 << (1 & 63);
F138::run($l6, $t70, $l15, $l23, $l15, (($l23 < 1)) ? $l20 : ((__ltu64($l24, $l20)) ? $l20 : $l24), 1, 2244765095);
$t71 = __loadI32($l6);
$l10 = $t71;
$t72 = __loadI64($l6 + 8);
$l20 = $t72;
$t73 = __loadI64($l6 + 16);
$l23 = $t73;
__storeI64($l5 + 16, $l23);
__storeI64($l5 + 8, $l20);
__storeI32($l5, $l10);
} while (false);
do {
$t74 = __ltu64($l20, 4);
if ($t74) { break 1; }
$t75 = __ltu64((__add64($l20, -4)), $l15);
if ($t75) { break 1; }
$l2 = ($l14 & 0xFFFFFFFF);
do {
$t76 = ($l23 !== 0);
if ($t76) { break 1; }
__storeI64($l6 + 72, 0);
__storeI64($l6 + 88, 0);
__storeI64($l6 + 80, $l20);
__storeI32($l6 + 72, $l10);
F1638::run(($l6 + 72) & 0xFFFFFFFF, $l20, $l20, 1185185913);
$t77 = __loadI32($l6 + 72);
$l10 = $t77;
__storeI32($l5, $l10);
$t78 = __loadI64($l6 + 80);
$l20 = $t78;
__storeI64($l5 + 8, $l20);
$t79 = __loadI64($l6 + 88);
__storeI64($l5 + 16, $t79);
} while (false);
__storeI32((($l10 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
do {
$t80 = !__ltu64($l22, $l20);
if ($t80) { break 1; }
__storeI64($l5 + 8, $l22);
} while (false);
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$l14 = __shru64($l14, 32);
continue 2;
} while (false);
break;
}
F41::run(592592956, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(1209244009, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1209244009, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1209244009, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
