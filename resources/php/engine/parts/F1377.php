<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1377 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = __loadI64($l5 + 8);
$l8 = $t0;
$t1 = !__ltu64(1, $l8);
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 8);
$t3 = __loadF64($l3 + 24);
$l9 = $t3;
$l10 = ($l4 - $t2) - $l9;
do {
do {
$t4 = __loadI328U($l5 + 65);
$l11 = $t4;
$t5 = ($l11 !== 1);
if ($t5) { break 1; }
$t6 = __loadF64($l5 + 48);
$l12 = $t6;
$t7 = __loadF64($l5 + 32);
$l13 = $t7;
$l14 = $l12 - $l13;
$t8 = __loadF64($l5 + 56);
$l15 = $t8;
$t9 = __loadF64($l5 + 40);
$l16 = $t9;
$t10 = F855::run($l14, $l15 - $l16);
$t11 = ($t10 < (1.0E-6));
if ($t11) { break 3; }
$l15 = $l4 - $l15;
$l16 = $l4 - $l16;
break 2;
} while (false);
do {
do {
$t12 = __loadI328U($l5 + 66);
$l17 = $t12;
$l18 = ($l17 + 4294967295) & 0xFFFFFFFF;
$t13 = (($l18 & 255) < 4);
if ($t13) { break 1; }
$t14 = __loadF64($l5 + 24);
$l4 = $t14 * (0.017453292519943295);
$t15 = F221::run($l4);
$l12 = $t15;
$t16 = F220::run($l4);
$l4 = $t16;
$t17 = __loadF64($l3 + 16);
$l15 = $t17;
break 2;
} while (false);
$t18 = __loadF64($l3 + 16);
$l15 = $t18;
$l4 = sqrt((($l9 * $l9) + ($l15 * $l15)));
$l19 = (int)(($l4 > (1.0E-9)));
$l12 = ($l19) ? (__fdiv($l9, $l4)) : (0.7071067811865475);
$l12 = (($l17 < 3)) ? $l12 : (-$l12);
$l4 = ($l19) ? (__fdiv($l15, $l4)) : (0.7071067811865475);
do {
$t19 = $l18;
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } elseif ($t19 === 2) { break 1; } elseif ($t19 === 3) { break 2; } else { break 1; }
} while (false);
$l4 = -$l4;
} while (false);
$t20 = __loadF64($l3);
$l14 = $t20 + ($l15 * (0.5));
$l15 = (($l9 * ((($l4 < (0.0))) ? (-$l4) : $l4)) + ($l15 * ((($l12 < (0.0))) ? (-$l12) : $l12))) * (0.5);
$l13 = $l12 * $l15;
$l12 = $l14 + $l13;
$l13 = $l14 - $l13;
$l14 = $l12 - $l13;
$l16 = $l10 + ($l9 * (0.5));
$l4 = $l4 * $l15;
$l15 = $l16 + $l4;
$l16 = $l16 - $l4;
} while (false);
__storeF64($l6 + 256, $l12);
__storeF64($l6 + 240, $l13);
__storeF64($l6 + 248, $l16);
__storeF64($l6 + 264, $l15);
$l20 = $l15 - $l16;
$t21 = F855::run($l14, $l20);
$l21 = $t21;
$t22 = __loadI328U($l5 + 64);
$l17 = $t22;
do {
do {
do {
$t23 = ($l11 === 0);
if ($t23) { break 1; }
$t24 = (((int)(($l21 > (1.0E-6)))) === 0);
if ($t24) { break 1; }
$t25 = $l17 & 1;
if ($t25) { break 2; }
} while (false);
$t26 = __loadI32($l5);
F1417::run(($l6 + 128) & 0xFFFFFFFF, $t26, $l8, $l17, $l21);
break 2;
} while (false);
__storeF64($l6 + 184, $l10);
__storeF64($l6 + 176, $l10);
$t27 = __loadF64($l3);
$l4 = $t27;
__storeF64($l6 + 224, $l4);
__storeF64($l6 + 208, $l4);
$l12 = $l9 + $l10;
__storeF64($l6 + 200, $l12);
__storeF64($l6 + 192, $l12);
$t28 = __loadF64($l3 + 16);
$l4 = $l4 + $t28;
__storeF64($l6 + 232, $l4);
__storeF64($l6 + 216, $l4);
$l22 = ($l14 * $l14) + ($l20 * $l20);
$l12 = 1000000000.0;
$l15 = -1000000000.0;
$l11 = ($l6 + 176) & 0xFFFFFFFF;
$l17 = ($l6 + 208) & 0xFFFFFFFF;
$l23 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l23 === 0);
if ($t29) { break 2; }
$t30 = __loadF64($l17);
$t31 = __loadF64($l11);
$l4 = __fdiv((($l14 * ($t30 - $l13)) + ($l20 * ($t31 - $l16))), $l22);
$l15 = (($l4 > $l15)) ? $l4 : $l15;
$l12 = (($l4 < $l12)) ? $l4 : $l12;
$l23 = __add64($l23, -1);
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = F152::run(-32.0, \floor($l12));
$l24 = $t32;
do {
$t33 = F157::run(32.0, \ceil($l15));
$l25 = $t33;
$l22 = $l25 - $l24;
$t34 = (((int)(($l22 > (1.0)))) === 0);
if ($t34) { break 1; }
$t35 = (((int)(($l22 <= (64.0)))) === 0);
if ($t35) { break 1; }
do {
$t36 = ($l24 < (0.0));
if ($t36) { break 1; }
$t37 = (((int)(($l25 > (1.0)))) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = __loadI32($l5);
F1417::run(($l6 + 152) & 0xFFFFFFFF, $t38, $l8, 0, $l21);
$t39 = __loadI64($l6 + 160);
$l26 = $t39;
$l27 = __sat_u64($l22);
F20::run(($l6 + 32) & 0xFFFFFFFF, $l26, 0, $l27, 0);
do {
$t40 = __loadI64($l6 + 40);
$t41 = (((int)(($t40 === 0))) === 0);
if ($t41) { break 1; }
do {
$t42 = __loadI64($l6 + 32);
$l23 = $t42;
$l8 = __add64($l23, 2);
$t43 = __ltu64($l8, $l23);
if ($t43) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l8, 0, 2375794663);
__storeI64($l6 + 136, 0);
__storeI32($l6 + 132, 0);
$t44 = __loadI64($l6 + 24);
__storeI64($l6 + 144, $t44);
$t45 = __loadI64($l6 + 8);
__storeI6432($l6 + 128, $t45);
$l12 = -1.0;
$t46 = __loadI32($l6 + 152);
$l18 = $t46;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t47 = ($l8 === $l27);
if ($t47) { break 1; }
$l15 = __u64tof($l8);
$l23 = $l26;
$l17 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l23 === 0);
if ($t48) { break 3; }
$t49 = __loadF64($l17);
$l4 = __fdiv(($t49 + $l15), $l22);
do {
$t50 = (((int)(($l12 < (0.99999)))) === 0);
if ($t50) { break 1; }
$t51 = (((int)(($l4 <= $l12))) === 0);
if ($t51) { break 1; }
$t52 = F157::run(1.0, $l12 + (1.0E-5));
$l4 = $t52;
} while (false);
$t53 = __loadI32((($l17 + 32) & 0xFFFFFFFF));
$l5 = $t53;
$t54 = F74::run(($l6 + 128) & 0xFFFFFFFF, 40, 2375794663);
$l11 = $t54;
__storeI64($l11 + 8, 0);
__storeF64($l11, $l4);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 24, 0);
__storeI328($l11 + 38, 0);
__storeI3216($l11 + 36, 0);
__storeI32($l11 + 32, $l5);
$l23 = __add64($l23, -1);
$l17 = ($l17 + 40) & 0xFFFFFFFF;
$l12 = $l4;
continue 1;
}
} while (false);
do {
$t55 = __loadI64($l6 + 168);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
F85::run($l18);
} while (false);
__storeF64($l6 + 264, ($l20 * $l25) + $l16);
__storeF64($l6 + 256, ($l14 * $l25) + $l13);
__storeF64($l6 + 248, ($l20 * $l24) + $l16);
__storeF64($l6 + 240, ($l14 * $l24) + $l13);
break 6;
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F45::run(1187897331, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1187897331, 373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = __loadI32($l5);
F1417::run(($l6 + 128) & 0xFFFFFFFF, $t57, $l8, 1, $l21);
} while (false);
do {
$t58 = __loadI64($l6 + 136);
$l23 = $t58;
$t59 = __ltu64(1, $l23);
if ($t59) { break 1; }
$t60 = __loadI64($l6 + 144);
$t61 = ($t60 === 0);
if ($t61) { break 2; }
$t62 = __loadI6432U($l6 + 128);
F85::run($t62);
break 2;
} while (false);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$t63 = __loadI32($l6 + 128);
$l17 = $t63;
$t64 = F841::run($l1, $l17, $l23, 0);
$t65 = F842::run($l1, 2, 0, ($l6 + 240) & 0xFFFFFFFF, 4, $t64);
$l5 = $t65;
$t66 = __loadI32($l2 + 128);
$l7 = $t66;
$t67 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 2375794663);
__storeI32($t67, $l5);
__storeI328($l6 + 48, 0);
$t68 = __loadF64($l3);
$l4 = $t68;
$t69 = __loadF64($l3 + 16);
F838::run(($l6 + 104) & 0xFFFFFFFF, $l1, $l2, $l17, $l23, 2, ($l6 + 240) & 0xFFFFFFFF, 4, $l4, $l10, $l4 + $t69, $l9 + $l10, ($l6 + 48) & 0xFFFFFFFF);
do {
$t70 = __loadI64($l6 + 144);
$t71 = ($t70 === 0);
if ($t71) { break 1; }
F85::run($l17);
} while (false);
__storeI6432($l0 + 33, 0);
__storeI32($l0 + 40, $l7);
__storeI328($l0 + 32, 0);
$t72 = __loadI64($l6 + 104);
__storeI64($l0 + 24, $t72);
$t73 = __loadI64($l6 + 112);
__storeI64($l11, $t73);
$t74 = __loadI64($l6 + 120);
__storeI64($l11 + 8, $t74);
__storeI648((($l0 + 39) & 0xFFFFFFFF), 0);
__storeI6416((($l0 + 37) & 0xFFFFFFFF), 0);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
