<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F415 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l16 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = __loadI64($l0 + 6376);
__storeI64($l16 + 8, $t0);
$t1 = __loadI64($l0 + 6384);
__storeI64($l16 + 16, $t1);
$t2 = __loadI64($l0 + 6392);
$l17 = $t2;
__storeI64($l16 + 24, $l17);
$t3 = __loadI32($l0 + 6848);
$l18 = $t3;
do {
do {
$t4 = ($l17 > 0);
if ($t4) { break 1; }
$t5 = ($l17 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l16 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = __loadF64($l0 + 6808);
$l19 = $t6;
$t7 = __loadI328U($l0 + 6896);
$l20 = $t7;
$t8 = __loadI328U($l0 + 6895);
$l21 = $t8;
$t9 = __loadI328U($l0 + 6893);
$l22 = $t9;
$t10 = __loadI328U($l0 + 6894);
$l23 = $t10;
$t11 = __loadF64($l0 + 6784);
$l24 = $t11;
do {
$t12 = F418::run($l0, $l10, $l4, $l5, $l7);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$l8 = $l5 - $l8;
do {
$t14 = __loadI328U($l0 + 6894);
$l4 = $t14;
$t15 = ($l4 === 1);
if ($t15) { break 1; }
$t16 = F419::run($l7);
$t17 = $t16 & 1;
if ($t17) { break 1; }
do {
$t18 = F417::run($l0);
$t19 = (((int)(($l8 > ($t18 + (0.02))))) === 0);
if ($t19) { break 1; }
F420::run($l0);
break 3;
} while (false);
do {
$t20 = (((int)(($l8 > (0.0)))) === 0);
if ($t20) { break 1; }
$t21 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l8 + $t21);
break 3;
} while (false);
$t22 = (((int)(($l8 < (0.0)))) === 0);
if ($t22) { break 2; }
$t23 = __loadF64($l0 + 6784);
$l25 = $t23;
$l8 = $l8 + $l25;
do {
$t24 = ($l25 < (0.0));
if ($t24) { break 1; }
$t25 = F152::run(0.0, $l8);
$l8 = $t25;
} while (false);
__storeF64($l0 + 6784, $l8);
break 2;
} while (false);
$t26 = (($l9 & 1) === 0);
if ($t26) { break 1; }
$t27 = __loadI32($l0 + 6848);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = (((int)(($l8 > (0.0)))) === 0);
if ($t29) { break 1; }
$t30 = ($l4 === 0);
if ($t30) { break 1; }
$t31 = F417::run($l0);
$t32 = (((int)(($l8 <= $t31))) === 0);
if ($t32) { break 1; }
$t33 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l8 + $t33);
} while (false);
do {
do {
do {
do {
do {
$t34 = __loadI32($l0 + 6872);
$l7 = ($t34 + 1) & 0xFFFFFFFF;
$t35 = ($l7 === 0);
if ($t35) { break 1; }
__storeI32($l0 + 6872, $l7);
$t36 = __loadI32($l0 + 6860);
$l7 = ($t36 + 1) & 0xFFFFFFFF;
$t37 = ($l7 === 0);
if ($t37) { break 2; }
__storeI328($l0 + 6896, 1);
__storeI32($l0 + 6860, $l7);
F410::run($l0, $l1, $l2, $l11, $l12, $l13, $l14, $l15);
__storeF64($l0 + 6808, $l19);
__storeI328($l0 + 6896, $l20);
$t38 = __loadI32($l0 + 6860);
$l7 = $t38;
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t39 = ($l4 > $l7);
if ($t39) { break 3; }
__storeI32($l0 + 6860, $l4);
$l5 = $l5 + $l6;
$t40 = __loadF64($l0 + 6784);
$l2 = $t40;
$t41 = __loadI32($l0 + 6848);
$l7 = $t41;
do {
do {
do {
$t42 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t42 === 0) { break 1; } elseif ($t42 === 1) { break 2; } else { break 3; }
} while (false);
do {
do {
$t43 = __loadI328U($l10 + 40);
$l4 = $t43;
$t44 = ($l4 !== 1);
if ($t44) { break 1; }
$t45 = __loadI32($l10 + 32);
$l14 = $t45;
$t46 = ($l7 > $l14);
if ($t46) { break 1; }
$t47 = ($l7 !== $l14);
if ($t47) { break 2; }
$t48 = __loadF64($l10);
$t49 = (((int)(($l2 > $t48))) === 0);
if ($t49) { break 2; }
} while (false);
__storeF64($l10, $l2);
__storeI32($l10 + 32, $l7);
} while (false);
do {
do {
$t50 = ($l4 === 0);
if ($t50) { break 1; }
$t51 = __loadF64($l10 + 8);
$t52 = (((int)(($l5 > $t51))) === 0);
if ($t52) { break 2; }
} while (false);
__storeF64($l10 + 8, $l5);
} while (false);
__storeI328($l10 + 40, 1);
break 2;
} while (false);
do {
do {
$t53 = __loadI328U($l10 + 41);
$l4 = $t53;
$t54 = ($l4 !== 1);
if ($t54) { break 1; }
$t55 = __loadI32($l10 + 36);
$l14 = $t55;
$t56 = ($l7 > $l14);
if ($t56) { break 1; }
$t57 = ($l7 !== $l14);
if ($t57) { break 2; }
$t58 = __loadF64($l10 + 16);
$t59 = (((int)(($l2 > $t58))) === 0);
if ($t59) { break 2; }
} while (false);
__storeF64($l10 + 16, $l2);
__storeI32($l10 + 36, $l7);
} while (false);
do {
do {
$t60 = ($l4 === 0);
if ($t60) { break 1; }
$t61 = __loadF64($l10 + 24);
$t62 = (((int)(($l5 > $t61))) === 0);
if ($t62) { break 2; }
} while (false);
__storeF64($l10 + 24, $l5);
} while (false);
__storeI328($l10 + 41, 1);
} while (false);
$l10 = ($l0 + 6376) & 0xFFFFFFFF;
__storeI32($l0 + 6848, $l18);
do {
$t63 = __loadI64($l0 + 6392);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run($l10);
} while (false);
$t65 = __loadI64($l16 + 24);
__storeI64($l10 + 16, $t65);
$t66 = __loadI64($l16 + 16);
__storeI64($l10 + 8, $t66);
$t67 = __loadI64($l16 + 8);
__storeI64($l10, $t67);
__storeF64($l0 + 6784, $l24);
$l10 = 0;
do {
$t68 = (($l23 & 1) === 0);
if ($t68) { break 1; }
$t69 = __loadI64($l0 + 6336);
$t70 = !__ltu64($l18, $t69);
if ($t70) { break 5; }
$t71 = __loadI32($l0 + 6328);
$t72 = __loadI64((((($t71 + (__mul32($l18, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l10 = (int)(($t72 === 0));
} while (false);
__storeI328($l0 + 6895, $l21);
__storeI328($l0 + 6893, $l22);
__storeI328($l0 + 6894, $l10);
$t73 = __loadI32($l0 + 6872);
$l10 = $t73;
$l18 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t74 = ($l18 > $l10);
if ($t74) { break 5; }
__storeI32($l0 + 6872, $l18);
$__bloodpdfEngineG0 = ($l16 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1507965215, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1507965215, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 204);
throw new \RuntimeException('wasm trap: unreachable');
}
}
