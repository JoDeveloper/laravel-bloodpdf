<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F616 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 4376);
$t1 = __loadI32($l1 + 84);
$l10 = $t1;
$t2 = !__ltu64($l10, $t0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 5088);
$t4 = __loadI32($l1 + 88);
$l11 = $t4;
$t5 = !__ltu64($l11, $t3);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 5080);
$l11 = ($t6 + (__mul32($l11, 96))) & 0xFFFFFFFF;
$t7 = __loadF64($l11 + 80);
$l12 = $t7;
$t8 = __loadF64($l11 + 48);
$l13 = $t8;
$l14 = 0.0;
do {
$t9 = __loadI32($l0 + 4368);
$l15 = ($t9 + (__mul32($l10, 3128))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l15 + 3085) & 0xFFFFFFFF));
$l10 = $t10 & 1;
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$t12 = __loadF64($l11 + 64);
$t13 = __loadF64($l11 + 32);
$l14 = $t12 + $t13;
} while (false);
$l12 = ($l10) ? ($l13 + $l12) : (0.0);
$t14 = F152::run(0.0, ($l5 - $l4) + (($l8 & 1) ? (0.0) : $l12));
$l5 = $t14;
$t15 = ($l5 <= (0.0));
if ($t15) { break 6; }
$t16 = __loadI64($l0 + 5456);
$l16 = $l3;
$t17 = !__ltu64($l16, $t16);
if ($t17) { break 3; }
$l10 = ($l0 + 4112) & 0xFFFFFFFF;
$t18 = __loadI32($l0 + 5448);
$l11 = ($t18 + (__mul32($l3, 920))) & 0xFFFFFFFF;
$t19 = __loadF64($l11 + 816);
$l13 = $t19;
$t20 = __loadF64($l11 + 808);
$l17 = $t20;
$l18 = ($l0 + 4952) & 0xFFFFFFFF;
$t21 = __loadI32($l0 + 5424);
$t22 = __loadI64($l0 + 5432);
$l19 = $t22;
F413::run(($l9 + 320) & 0xFFFFFFFF, $l1, $l18, (($l19 === 0)) ? 1298624 : $t21, $l19);
$t23 = __loadF64($l1 + 16);
__storeF64($l9 + 304, $t23);
$l2 = $l2 + $l17;
$t24 = __loadF64($l1);
__storeF64($l9 + 288, $l2 + $t24);
$l4 = $l4 + $l13;
__storeF64($l9 + 296, $l4);
__storeF64($l9 + 312, $l5);
$t25 = __loadF64($l9 + 320);
$l13 = $t25;
$t26 = F152::run(0.0, ($l5 - $l14) - $l12);
__storeF64($l9 + 280, $t26);
__storeF64($l9 + 264, $l14 + $l4);
__storeF64($l9 + 256, $l2 + $l13);
$t27 = __loadF64($l9 + 336);
__storeF64($l9 + 272, $t27);
$l20 = ($l0 + 5424) & 0xFFFFFFFF;
$t28 = __loadI328U((($l15 + 3038) & 0xFFFFFFFF));
$t29 = ($t28 !== 1);
if ($t29) { break 5; }
$t30 = __loadI64((($l11 + 600) & 0xFFFFFFFF));
$t31 = !__ltu64($l6, $t30);
if ($t31) { break 5; }
F614::run(($l9 + 232) & 0xFFFFFFFF, $l0, $l3, $l6);
F599::run(($l9 + 128) & 0xFFFFFFFF, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 232) & 0xFFFFFFFF, $l10, $l18, $l20);
$t32 = __loadI64($l0 + 5456);
$l6 = $t32;
$t33 = !__ltu64($l16, $l6);
if ($t33) { break 4; }
$t34 = __loadI32($l0 + 5448);
$l1 = $t34;
do {
$t35 = __loadI64($l0 + 5464);
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, $l6);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, $l1);
F562::run(($l9 + 320) & 0xFFFFFFFF, $l6, $l6, 1654303175);
$t37 = __loadI32($l9 + 320);
$l1 = $t37;
$t38 = __loadI64($l9 + 328);
$l6 = $t38;
$t39 = __loadI64($l9 + 336);
__storeI64($l0 + 5464, $t39);
__storeI64($l0 + 5456, $l6);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l1);
} while (false);
F409::run(((($l1 + (__mul32($l3, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(827151587, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 104, 0);
F599::run($l9, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 104) & 0xFFFFFFFF, $l10, $l18, $l20);
$t40 = __loadI328U($l9 + 103);
__storeI328($l9 + 103, $t40 & 191);
$t41 = __loadI64($l0 + 5456);
$l19 = $t41;
$t42 = !__ltu64($l16, $l19);
if ($t42) { break 2; }
$t43 = __loadI32($l0 + 5448);
$l1 = $t43;
do {
$t44 = __loadI64($l0 + 5464);
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, $l19);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, $l1);
F562::run(($l9 + 320) & 0xFFFFFFFF, $l19, $l19, 1654303175);
$t46 = __loadI32($l9 + 320);
$l1 = $t46;
$t47 = __loadI64($l9 + 328);
$l16 = $t47;
$t48 = __loadI64($l9 + 336);
__storeI64($l0 + 5464, $t48);
__storeI64($l0 + 5456, $l16);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l1);
} while (false);
F703::run(((($l1 + (__mul32($l3, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
return;
} while (false);
F48::run(827151587, 195);
throw new \RuntimeException('wasm trap: unreachable');
}
}
