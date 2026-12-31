<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2131 {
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
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = F2064::run($l1, $l2, $l5);
$l7 = $t0;
$t1 = !__ltu64($l7, $l2);
if ($t1) { break 1; }
$t2 = __loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t2;
$t3 = ($l8 < 32);
if ($t3) { break 1; }
$l9 = __add64($l7, 1);
do {
$t4 = ($l8 === 34);
if ($t4) { break 1; }
$t5 = !__ltu64($l9, $l2);
if ($t5) { break 2; }
$t6 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 < 32);
if ($t7) { break 2; }
$l10 = ($l1 + 3) & 0xFFFFFFFF;
$l11 = __add64($l7, 2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F2064::run($l1, $l2, $l11);
$l9 = $t8;
$t9 = !__ltu64($l9, $l2);
if ($t9) { break 3; }
do {
$l12 = ($l9 & 0xFFFFFFFF);
$t10 = __loadI328U((($l1 + $l12) & 0xFFFFFFFF));
$l8 = $t10;
$t11 = ($l8 === 34);
if ($t11) { break 1; }
$t12 = ($l8 < 32);
if ($t12) { break 4; }
$l11 = __add64($l9, 1);
$t13 = !__ltu64($l11, $l2);
if ($t13) { break 4; }
$t14 = __loadI328U((($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = ($t14 < 32);
if ($t15) { break 4; }
$l9 = __add64($l9, 3);
$l8 = ($l10 + $l12) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = __add64($l9, -1);
$t16 = !__ltu64($l11, $l2);
if ($t16) { continue 3; }
$t17 = __loadI328U((($l8 + 4294967295) & 0xFFFFFFFF));
$t18 = ($t17 !== 92);
if ($t18) { continue 3; }
$t19 = !__ltu64($l9, $l2);
if ($t19) { break 5; }
$l9 = __add64($l9, 2);
$t20 = __loadI328U($l8);
$l12 = $t20;
$l8 = ($l8 + 2) & 0xFFFFFFFF;
$t21 = ($l12 >= 32);
if ($t21) { continue 1; }
break 5;
}
} while (false);
break;
}
$l9 = __add64($l9, 1);
$t22 = ($l9 === $l4);
if ($t22) { break 2; }
} while (false);
$l11 = __add64($l4, 1);
__storeI64($l3, $l9);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l9 = __add64($l9, -1);
$t23 = ($l7 !== $l9);
if ($t23) { break 1; }
$t24 = __ltu64($l7, $l5);
if ($t24) { break 2; }
$t25 = __ltu64($l2, $l7);
if ($t25) { break 2; }
do {
$t26 = F2080::run(($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l7, $l5));
$t27 = $t26 & 1;
if ($t27) { break 1; }
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 266003);
__storeI328($l0, 1);
break 12;
} while (false);
do {
do {
$t28 = ($l7 !== $l11);
if ($t28) { break 1; }
$l9 = 0;
$l8 = 309776;
$l12 = 0;
$l2 = 0;
break 2;
} while (false);
$t29 = __ltu64($l7, $l11);
if ($t29) { break 4; }
F2132::run($l6, ($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l7, $l11), 3145218743);
$t30 = __loadI64($l6 + 16);
$l2 = $t30;
$t31 = __loadI64($l6 + 8);
$l9 = $t31;
$t32 = __loadI32($l6 + 4);
$l12 = $t32;
$t33 = __loadI32($l6);
$l8 = $t33;
} while (false);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l12);
__storeI32($l0 + 8, $l8);
__storeI328($l0, 0);
break 11;
} while (false);
$t34 = __ltu64($l9, $l11);
if ($t34) { break 3; }
$t35 = __ltu64($l2, $l9);
if ($t35) { break 3; }
do {
do {
do {
do {
do {
$t36 = ($l9 !== $l11);
if ($t36) { break 1; }
$l9 = 0;
$l8 = 309776;
$l12 = 0;
break 2;
} while (false);
$l7 = __sub64($l7, $l11);
$l2 = __sub64($l5, $l11);
$l12 = ($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$l9 = __sub64($l9, $l11);
$t37 = __ltu64(23, $l9);
if ($t37) { break 1; }
F2116::run(($l6 + 176) & 0xFFFFFFFF, $l12, $l9, $l11, $l2, $l7);
$t38 = __loadI328U($l6 + 176);
$t39 = $t38;
if ($t39) { break 4; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l8 === 24);
if ($t40) { break 4; }
__storeI328((((($l6 + 112) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF), 0);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2116::run(($l6 + 176) & 0xFFFFFFFF, $l12, $l9, $l11, $l2, $l7);
do {
do {
$t41 = __loadI328U($l6 + 176);
$t42 = $t41;
if ($t42) { break 1; }
F138::run(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 3280318015);
$t43 = __loadI64($l6 + 56);
$l13 = $t43;
$t44 = __ltu64($l13, $l9);
if ($t44) { break 10; }
$t45 = __loadI64($l6 + 64);
$l2 = $t45;
$t46 = __loadI64($l6 + 48);
$l5 = $t46;
__storeI64($l6 + 264, $l9);
$l8 = ($l5 & 0xFFFFFFFF);
__storeI32($l6 + 256, $l8);
F2133::run(($l6 + 176) & 0xFFFFFFFF, $l12, $l9, ($l6 + 256) & 0xFFFFFFFF, $l11, $l7);
$t47 = __loadI328U($l6 + 176);
$t48 = ($t47 === 0);
if ($t48) { break 2; }
$t49 = __loadI64($l6 + 208);
$l9 = $t49;
$t50 = __loadI64($l6 + 200);
$l2 = $t50;
$t51 = __loadI64($l6 + 192);
$l11 = $t51;
$t52 = __loadI32($l6 + 188);
$l8 = $t52;
$t53 = __loadI32($l6 + 184);
$l12 = $t53;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ((($l6 + 176) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
F70::run($l5 & 4294967295);
break 6;
} while (false);
$t54 = __loadI64($l6 + 208);
$l9 = $t54;
$t55 = __loadI64($l6 + 200);
$l2 = $t55;
$t56 = __loadI64($l6 + 192);
$l11 = $t56;
$t57 = __loadI32($l6 + 188);
$l8 = $t57;
$t58 = __loadI32($l6 + 184);
$l12 = $t58;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ((($l6 + 176) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
break 5;
} while (false);
$t59 = __loadI64($l6 + 184);
$l9 = $t59;
$t60 = __ltu64($l13, $l9);
if ($t60) { break 9; }
$l12 = 0;
$t61 = ($l9 !== 0);
if ($t61) { break 11; }
F70::run($l5 & 4294967295);
$l12 = 0;
$l8 = 0;
$l9 = 0;
} while (false);
$l2 = 0;
break 10;
} while (false);
$t62 = __loadI64($l6 + 128);
__storeI64($l6 + 168, $t62);
$t63 = __loadI64($l6 + 120);
__storeI64($l6 + 160, $t63);
$t64 = __loadI64($l6 + 112);
__storeI64($l6 + 152, $t64);
__storeI64($l6 + 144, 24);
__storeI32($l6 + 136, ($l6 + 152) & 0xFFFFFFFF);
F2133::run(($l6 + 176) & 0xFFFFFFFF, $l12, $l9, ($l6 + 136) & 0xFFFFFFFF, $l11, $l7);
$t65 = __loadI328U($l6 + 176);
$t66 = ($t65 === 0);
if ($t66) { break 8; }
$t67 = __loadI64($l6 + 208);
$l9 = $t67;
$t68 = __loadI64($l6 + 200);
$l2 = $t68;
$t69 = __loadI64($l6 + 192);
$l11 = $t69;
$t70 = __loadI32($l6 + 188);
$l8 = $t70;
$t71 = __loadI32($l6 + 184);
$l12 = $t71;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ((($l6 + 176) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
break 2;
} while (false);
$t72 = __loadI64($l6 + 208);
$l9 = $t72;
$t73 = __loadI64($l6 + 200);
$l2 = $t73;
$t74 = __loadI64($l6 + 192);
$l11 = $t74;
$t75 = __loadI32($l6 + 188);
$l8 = $t75;
$t76 = __loadI32($l6 + 184);
$l12 = $t76;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ((($l6 + 176) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
} while (false);
__storeI64($l6 + 200, $l9);
__storeI64($l6 + 192, $l2);
__storeI64($l6 + 184, $l11);
__storeI32($l6 + 180, $l8);
__storeI32($l6 + 176, $l12);
__copy($__bloodpdfEngineM, ($l6 + 208) & 0xFFFFFFFF, ($l6 + 72) & 0xFFFFFFFF, 40);
$t77 = __loadI328U($l6 + 240);
$l8 = $t77;
F295::run(($l6 + 176) & 0xFFFFFFFF);
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, $l8);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 266003);
__storeI328($l0, 1);
break 10;
} while (false);
F41::run(1572609371, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1572609371, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1572609371, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1640159007, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(506699791, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = __loadI64($l6 + 184);
$l9 = $t78;
$t79 = !__ltu64($l9, 25);
if ($t79) { break 2; }
F803::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF, $l9, 1013399583);
$t80 = __loadI64($l6 + 40);
$l2 = $t80;
$t81 = __loadI64($l6 + 32);
$l9 = $t81;
$t82 = __loadI32($l6 + 28);
$l12 = $t82;
$t83 = __loadI32($l6 + 24);
$l8 = $t83;
} while (false);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l12);
__storeI32($l0 + 8, $l8);
__storeI328($l0, 0);
break 3;
} while (false);
F41::run(506699791, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l4);
$l8 = ((($l6 + 176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
F1207::run($l8, $l1, $l2, $l4);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, $l8, 72);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
