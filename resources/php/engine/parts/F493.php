<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F493 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
F485::run(($l6 + 24) & 0xFFFFFFFF, $l7, $l3);
$l8 = 0.0;
$l9 = 0;
do {
do {
$t0 = __loadI64($l6 + 24);
$l10 = $t0;
$t1 = (($l10 & 255) !== 1);
if ($t1) { break 1; }
$l10 = __shru64($l10, 32);
$l11 = ($l10 & 0xFFFFFFFF);
$t2 = F486::run($l7, $l11, 1248000);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 1; }
$l7 = 0;
do {
$t4 = __loadI64($l1 + 1424);
$t5 = !__ltu64($l10, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 1416);
$t7 = __loadI32((($t6 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t7;
} while (false);
do {
$t8 = __loadI64($l1 + 264);
$t9 = !__ltu64($l7, $t8);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 256);
$l11 = ($t10 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t11 = __loadI328U($l11 + 3104);
$l7 = $t11;
F510::run(($l6 + 320) & 0xFFFFFFFF, $l11, $l4);
F142::run(($l6 + 288) & 0xFFFFFFFF, $l11, $l4);
F143::run(($l6 + 256) & 0xFFFFFFFF, $l11);
F511::run(($l6 + 8) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l4);
$t12 = __loadF64($l6 + 312);
$l12 = $t12;
$t13 = __loadF64($l6 + 296);
$l8 = $t13;
$t14 = __loadF64($l6 + 280);
$l13 = $t14;
$t15 = __loadF64($l6 + 264);
$l14 = $t15;
$l15 = (($l12 + $l8) + $l13) + $l14;
do {
do {
$t16 = __loadI64($l6 + 8);
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t19 = __loadI64($l6 + 16);
$t20 = F512::run($t18, \unpack('e', \pack('q', $t19))[1], $l8, $l12, $l14, $l13);
$l16 = $t20;
$t21 = __loadI328U((($l11 + 1632) & 0xFFFFFFFF));
$l17 = $t21;
$t22 = __loadI328U((($l11 + 1680) & 0xFFFFFFFF));
$l18 = $t22;
break 2;
} while (false);
$t23 = __loadF64($l6 + 344);
$t24 = __loadI328U((($l11 + 1680) & 0xFFFFFFFF));
$l18 = $t24;
$t25 = __loadF64($l6 + 328);
$t26 = __loadI328U((($l11 + 1632) & 0xFFFFFFFF));
$l17 = $t26;
$t27 = F152::run(0.0, (($l4 - (($l18) ? $t23 : (0.0))) - (($l17) ? $t25 : (0.0))) - $l15);
$l16 = $t27;
} while (false);
$t28 = F513::run($l11, $l16, $l4, $l8, $l12, $l14, $l13);
$l16 = $t28;
F514::run((int)((($l18 & 255) === 0)), (int)((($l17 & 255) === 0)), $l4, $l15 + $l16, ($l6 + 320) & 0xFFFFFFFF);
$t29 = __loadF64($l6 + 328);
$l8 = ($t29 + $l14) + $l8;
$t30 = __loadF64($l6 + 344);
$l13 = ($t30 + $l13) + $l12;
$t31 = __loadF64($l6 + 320);
$t32 = __loadF64($l6 + 256);
$t33 = __loadF64($l6 + 288);
$l12 = ($t31 + $t32) + $t33;
break 3;
} while (false);
F48::run(1884259865, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l13 = 0.0;
$l12 = 0.0;
$l16 = $l4;
} while (false);
do {
$t34 = __loadI64($l1 + 1424);
$t35 = !__ltu64($l3, $t34);
if ($t35) { break 1; }
$t36 = __loadI32($l1 + 1416);
$t37 = __loadI32((($t36 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t37;
} while (false);
do {
do {
$t38 = __loadI64($l1 + 264);
$t39 = !__ltu64($l9, $t38);
if ($t39) { break 1; }
do {
do {
$t40 = __loadI32($l1 + 256);
$t41 = __loadI328U((((($t40 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t42 = (($t41 & 30) !== 4);
if ($t42) { break 1; }
__storeI64($l6 + 144, 0);
__storeI64($l6 + 136, 0);
F515::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1244952, 0, 0.0, ($l6 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
F516::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1244952, 0, 0.0);
} while (false);
do {
do {
$t43 = ($l12 != (0.0));
if ($t43) { break 1; }
$t44 = ($l13 != (0.0));
if ($t44) { break 1; }
$t45 = (($l7 | ((int)(($l8 != (0.0))))) === 0);
if ($t45) { break 2; }
} while (false);
$t46 = __loadI64($l1 + 2136);
$t47 = __loadI32($l6 + 240);
$l3 = $t47;
$t48 = !__ltu64($l3, $t46);
if ($t48) { break 3; }
$l9 = ($l6 + 72) & 0xFFFFFFFF;
$t49 = __loadI32($l1 + 2128);
$l3 = ($t49 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t50 = __loadI64($l3 + 32);
__storeI64($l9, $t50);
$t51 = __loadI64($l3 + 40);
__storeI64($l9 + 8, $t51);
$t52 = __loadI64($l3 + 48);
__storeI64($l9 + 16, $t52);
$t53 = __loadI64($l3 + 56);
__storeI64($l9 + 24, $t53);
$l9 = ($l6 + 104) & 0xFFFFFFFF;
$t54 = __loadI64($l3 + 64);
__storeI64($l9, $t54);
$t55 = __loadI64($l3 + 72);
__storeI64($l9 + 8, $t55);
$t56 = __loadI64($l3 + 80);
__storeI64($l9 + 16, $t56);
$t57 = __loadI64($l3 + 88);
__storeI64($l9 + 24, $t57);
$t58 = __loadF64($l3 + 24);
$l5 = $t58;
$t59 = __loadF64($l3);
$l14 = $t59;
$t60 = __loadF64($l3 + 8);
$l4 = $t60;
$t61 = __loadF64($l6 + 168);
$l15 = $t61;
$t62 = __loadF64($l3 + 16);
__storeF64($l6 + 56, $t62);
__storeF64($l6 + 48, $l8 + $l4);
__storeF64($l6 + 40, $l12 + $l14);
__storeF64($l6 + 64, $l13 + (($l7) ? (($l16 - $l4) - $l15) : $l5));
$t63 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
__storeI32($l6 + 240, $t63);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l6 + 152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 352) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1884259865, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1884259865, 217);
throw new \RuntimeException('wasm trap: unreachable');
}
}
