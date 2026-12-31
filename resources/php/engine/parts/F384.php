<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F384 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l16 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = __loadI64($l0 + 4800);
__storeI64($l16 + 8, $t0);
$t1 = __loadI64($l0 + 4808);
__storeI64($l16 + 16, $t1);
$t2 = __loadI64($l0 + 4816);
$l17 = $t2;
__storeI64($l16 + 24, $l17);
$t3 = __loadI32($l0 + 5168);
$l18 = $t3;
do {
do {
$t4 = ($l17 > 0);
if ($t4) { break 1; }
$t5 = ($l17 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F179::run(($l16 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = __loadI328U($l0 + 5207);
$l19 = $t6;
$t7 = __loadI328U($l0 + 5206);
$l20 = $t7;
$t8 = __loadI328U($l0 + 5204);
$l21 = $t8;
$t9 = __loadI328U($l0 + 5205);
$l22 = $t9;
$t10 = __loadF64($l0 + 5112);
$l23 = $t10;
do {
$t11 = F386::run($l0, $l10, $l4, $l5, $l7);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$l8 = $l5 - $l8;
do {
$t13 = __loadI328U($l0 + 5205);
$l4 = $t13;
$t14 = ($l4 === 1);
if ($t14) { break 1; }
$t15 = F387::run($l7);
$t16 = $t15 & 1;
if ($t16) { break 1; }
do {
$t17 = F350::run($l0);
$t18 = (((int)(($l8 > ($t17 + (0.5))))) === 0);
if ($t18) { break 1; }
F388::run($l0);
break 3;
} while (false);
do {
$t19 = (((int)(($l8 > (0.0)))) === 0);
if ($t19) { break 1; }
$t20 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l8 + $t20);
break 3;
} while (false);
$t21 = (((int)(($l8 < (0.0)))) === 0);
if ($t21) { break 2; }
$t22 = __loadF64($l0 + 5112);
$l24 = $t22;
$l8 = $l8 + $l24;
$l25 = 0.0;
do {
do {
$t23 = (((int)(($l24 < (0.0)))) === 0);
if ($t23) { break 1; }
$l25 = $l8;
break 2;
} while (false);
$t24 = ($l8 < (0.0));
if ($t24) { break 1; }
$t25 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807));
if ($t25) { break 1; }
$l25 = (($l8 > (0.0))) ? $l8 : (0.0);
} while (false);
__storeF64($l0 + 5112, $l25);
break 2;
} while (false);
$t26 = (($l9 & 1) === 0);
if ($t26) { break 1; }
$t27 = (((int)(($l8 > (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = __loadI32($l0 + 5168);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = ($l4 === 0);
if ($t30) { break 1; }
$t31 = F350::run($l0);
$t32 = (((int)(($l8 <= $t31))) === 0);
if ($t32) { break 1; }
$t33 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l8 + $t33);
} while (false);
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
$t34 = __loadI32($l0 + 5192);
$l7 = ($t34 + 1) & 0xFFFFFFFF;
$t35 = ($l7 === 0);
if ($t35) { break 1; }
__storeI32($l0 + 5192, $l7);
$t36 = __loadI32($l0 + 5180);
$l7 = ($t36 + 1) & 0xFFFFFFFF;
$t37 = ($l7 === 0);
if ($t37) { break 2; }
__storeI328($l0 + 5207, 1);
__storeI32($l0 + 5180, $l7);
F383::run($l0, $l1, $l2, $l11, $l12, $l13, $l14, $l15);
__storeI328($l0 + 5207, $l19);
$t38 = __loadI32($l0 + 5180);
$l7 = $t38;
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t39 = ($l4 > $l7);
if ($t39) { break 3; }
__storeI32($l0 + 5180, $l4);
$l5 = $l5 + $l6;
$t40 = __loadF64($l0 + 5112);
$l2 = $t40;
$t41 = __loadI32($l0 + 5168);
$l7 = $t41;
do {
do {
$t42 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t42 === 0) { break 1; } elseif ($t42 === 1) { break 2; } else { break 12; }
} while (false);
$t43 = __loadI328U($l10 + 40);
$t44 = ($t43 !== 1);
if ($t44) { break 5; }
do {
do {
$t45 = __loadI32($l10 + 32);
$l4 = $t45;
$t46 = ($l7 > $l4);
if ($t46) { break 1; }
$t47 = ($l7 !== $l4);
if ($t47) { break 2; }
$t48 = __loadF64($l10);
$t49 = (((int)(($l2 > $t48))) === 0);
if ($t49) { break 2; }
} while (false);
__storeF64($l10, $l2);
__storeI32($l10 + 32, $l7);
} while (false);
$t50 = __loadF64($l10 + 8);
$t51 = (((int)(($l5 > $t50))) === 0);
if ($t51) { break 10; }
break 9;
} while (false);
$t52 = __loadI328U($l10 + 41);
$t53 = ($t52 !== 1);
if ($t53) { break 5; }
do {
do {
$t54 = __loadI32($l10 + 36);
$l4 = $t54;
$t55 = ($l7 > $l4);
if ($t55) { break 1; }
$t56 = ($l7 !== $l4);
if ($t56) { break 2; }
$t57 = __loadF64($l10 + 16);
$t58 = (((int)(($l2 > $t57))) === 0);
if ($t58) { break 2; }
} while (false);
__storeF64($l10 + 16, $l2);
__storeI32($l10 + 36, $l7);
} while (false);
$t59 = __loadF64($l10 + 24);
$t60 = (((int)(($l5 > $t59))) === 0);
if ($t60) { break 7; }
break 6;
} while (false);
F38::run(1507965215, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1507965215, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1507965215, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l10, $l2);
__storeI32($l10 + 32, $l7);
break 4;
} while (false);
__storeF64($l10 + 16, $l2);
__storeI32($l10 + 36, $l7);
} while (false);
__storeF64($l10 + 24, $l5);
} while (false);
__storeI328($l10 + 41, 1);
break 3;
} while (false);
__storeF64($l10 + 8, $l5);
} while (false);
__storeI328($l10 + 40, 1);
} while (false);
$l10 = ($l0 + 4800) & 0xFFFFFFFF;
__storeI32($l0 + 5168, $l18);
do {
$t61 = __loadI64($l0 + 4816);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run($l10);
} while (false);
$t63 = __loadI64($l16 + 24);
__storeI64($l10 + 16, $t63);
$t64 = __loadI64($l16 + 16);
__storeI64($l10 + 8, $t64);
$t65 = __loadI64($l16 + 8);
__storeI64($l10, $t65);
__storeF64($l0 + 5112, $l23);
$l10 = 0;
do {
do {
do {
$t66 = (($l22 & 1) === 0);
if ($t66) { break 1; }
$t67 = __loadI64($l0 + 4760);
$t68 = !__ltu64($l18, $t67);
if ($t68) { break 2; }
$t69 = __loadI32($l0 + 4752);
$t70 = __loadI64((((($t69 + (__mul32($l18, 896))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l10 = (int)(($t70 === 0));
} while (false);
__storeI328($l0 + 5206, $l20);
__storeI328($l0 + 5204, $l21);
__storeI328($l0 + 5205, $l10);
$t71 = __loadI32($l0 + 5192);
$l10 = $t71;
$l18 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t72 = ($l18 > $l10);
if ($t72) { break 2; }
__storeI32($l0 + 5192, $l18);
$__bloodpdfEngineG0 = ($l16 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1507965215, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1507965215, 197);
throw new \RuntimeException('wasm trap: unreachable');
}
}
