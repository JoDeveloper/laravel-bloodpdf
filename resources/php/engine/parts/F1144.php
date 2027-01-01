<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1144 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l8 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
F142::run(($l7 + 256) & 0xFFFFFFFF, $l8, $l4);
F143::run(($l7 + 224) & 0xFFFFFFFF, $l8);
F510::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l4);
F511::run(($l7 + 24) & 0xFFFFFFFF, ($l8 + 1448) & 0xFFFFFFFF, $l4);
do {
do {
do {
$t3 = __loadI64($l7 + 24);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI328U((($l8 + 3037) & 0xFFFFFFFF));
$t6 = __loadI64($l7 + 32);
$t7 = __loadF64($l7 + 264);
$l9 = $t7;
$t8 = __loadF64($l7 + 280);
$l10 = $t8;
$t9 = __loadF64($l7 + 232);
$l11 = $t9;
$t10 = __loadF64($l7 + 248);
$l12 = $t10;
$t11 = F512::run($t5, \unpack('e', \pack('q', $t6))[1], $l9, $l10, $l11, $l12);
$l13 = $t11;
break 2;
} while (false);
$l9 = 0.0;
$t12 = (($l6 & 1) === 0);
if ($t12) { break 2; }
$t13 = __loadF64($l7 + 280);
$l10 = $t13;
$t14 = __loadF64($l7 + 264);
$l9 = $t14;
$t15 = __loadF64($l7 + 248);
$l12 = $t15;
$t16 = __loadF64($l7 + 232);
$l11 = $t16;
$t17 = __loadF64($l7 + 216);
$t18 = __loadF64($l7 + 200);
$t19 = F152::run(0.0, ((((($l4 - $l10) - $l9) - $l12) - $l11) - $t17) - $t18);
$l13 = $t19;
} while (false);
$t20 = F513::run($l8, $l13, $l4, $l9, $l10, $l11, $l12);
$l9 = $t20;
} while (false);
F511::run(($l7 + 8) & 0xFFFFFFFF, ($l8 + 1472) & 0xFFFFFFFF, $l5);
do {
do {
do {
$t21 = __loadI64($l7 + 8);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
$t23 = __loadI328U((($l8 + 3037) & 0xFFFFFFFF));
$t24 = __loadI64($l7 + 16);
$t25 = __loadF64($l7 + 256);
$l4 = $t25;
$t26 = __loadF64($l7 + 272);
$l10 = $t26;
$t27 = __loadF64($l7 + 224);
$l11 = $t27;
$t28 = __loadF64($l7 + 240);
$l12 = $t28;
$t29 = F1117::run($t23, \unpack('e', \pack('q', $t24))[1], $l4, $l10, $l11, $l12);
$l13 = $t29;
break 2;
} while (false);
$l13 = 0.0;
$t30 = __loadF64($l7 + 256);
$l4 = $t30;
do {
do {
$t31 = (((int)(($l9 > (0.0)))) === 0);
if ($t31) { break 1; }
$t32 = __loadF64($l8 + 2928);
$t33 = ($t32 > (0.001));
if ($t33) { break 2; }
} while (false);
$t34 = __loadF64($l7 + 240);
$l12 = $t34;
$t35 = __loadF64($l7 + 224);
$l11 = $t35;
$t36 = __loadF64($l7 + 272);
$l10 = $t36;
break 3;
} while (false);
$t37 = F1495::run($l8, $l9, ($l7 + 256) & 0xFFFFFFFF, ($l7 + 224) & 0xFFFFFFFF);
$l13 = $t37;
$t38 = __loadF64($l7 + 240);
$l12 = $t38;
$t39 = __loadF64($l7 + 224);
$l11 = $t39;
$t40 = __loadF64($l7 + 272);
$l10 = $t40;
} while (false);
$t41 = F1042::run($l8, $l13, $l5, $l4, $l10, $l11, $l12);
$l13 = $t41;
} while (false);
$t42 = __loadI64($l7 + 256);
__storeI64($l7 + 128, $t42);
$t43 = __loadI64($l7 + 264);
__storeI64($l7 + 136, $t43);
$t44 = __loadI64($l7 + 272);
__storeI64($l7 + 144, $t44);
$t45 = __loadI64($l7 + 280);
__storeI64($l7 + 152, $t45);
$t46 = __loadI64($l7 + 224);
__storeI64($l7 + 160, $t46);
$t47 = __loadI64($l7 + 232);
__storeI64($l7 + 168, $t47);
$t48 = __loadI64($l7 + 240);
__storeI64($l7 + 176, $t48);
$t49 = __loadI64($l7 + 248);
__storeI64($l7 + 184, $t49);
$t50 = __loadF64($l7 + 232);
$l5 = $t50;
$t51 = __loadF64($l7 + 248);
$l14 = $t51;
$t52 = __loadF64($l7 + 264);
$l15 = $t52;
$t53 = __loadF64($l7 + 280);
$l16 = $t53;
$t54 = __loadI64($l7 + 216);
__storeI64($l7 + 120, $t54);
$t55 = __loadI64($l7 + 208);
__storeI64($l7 + 112, $t55);
$t56 = __loadI64($l7 + 200);
__storeI64($l7 + 104, $t56);
$t57 = __loadI64($l7 + 192);
__storeI64($l7 + 96, $t57);
$t58 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF);
$l8 = $t58;
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 0);
__storeF64($l7 + 88, ((($l13 + $l4) + $l10) + $l11) + $l12);
__storeF64($l7 + 80, $l5 + ($l14 + ($l15 + ($l9 + $l16))));
__storeI64($l7 + 40, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 56, 0);
F145::run($l0, ($l6 & 1) ? 0 : 2, ($l7 + 64) & 0xFFFFFFFF, $l3, $l8, 0, 0, ($l7 + 40) & 0xFFFFFFFF);
F908::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
return;
} while (false);
F48::run(939933614, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
