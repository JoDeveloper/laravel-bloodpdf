<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1202 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 3536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 216, 0);
__storeI64($l13 + 208, 0);
__storeI64($l13 + 200, 0);
__storeI64($l13 + 192, 0);
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l14 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l13 + 408) & 0xFFFFFFFF, $l14, 3128);
F135::run(($l13 + 408) & 0xFFFFFFFF);
F142::run(($l13 + 376) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
F143::run(($l13 + 344) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF);
F510::run(($l13 + 312) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
$t3 = __loadF64($l13 + 392);
$l15 = $t3;
$t4 = __loadF64($l13 + 376);
$l16 = $t4;
$t5 = __loadF64($l13 + 344);
$l17 = $t5;
$t6 = __loadF64($l13 + 360);
$l18 = $t6;
$t7 = __loadF64($l13 + 400);
$l19 = $t7;
$t8 = __loadF64($l13 + 384);
$l20 = $t8;
$t9 = __loadF64($l13 + 368);
$l21 = $t9;
$t10 = __loadF64($l13 + 352);
$l22 = $t10;
$l23 = (($l19 + $l20) + $l21) + $l22;
do {
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$t12 = F152::run(0.0, $l10 - $l23);
$l6 = $t12;
break 2;
} while (false);
F511::run(($l13 + 24) & 0xFFFFFFFF, ($l13 + 1856) & 0xFFFFFFFF, $l6);
do {
$t13 = __loadI64($l13 + 24);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$t15 = __loadI328U($l13 + 3445);
$t16 = __loadI64($l13 + 32);
$t17 = F512::run($t15, \unpack('e', \pack('q', $t16))[1], $l20, $l19, $l22, $l21);
$t18 = F513::run(($l13 + 408) & 0xFFFFFFFF, $t17, $l6, $l20, $l19, $l22, $l21);
$l6 = $t18;
break 2;
} while (false);
do {
$t19 = __loadI64($l5 + 16);
$l24 = $t19;
$t20 = __loadI64($l5 + 8);
$t21 = (((int)((((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t20) === 0))) === 0);
if ($t21) { break 1; }
$l6 = 0.0;
break 2;
} while (false);
F1179::run(($l13 + 272) & 0xFFFFFFFF, $l2, $l5, ($l13 + 408) & 0xFFFFFFFF);
$t22 = F152::run(0.0, $l6 - $l23);
$t23 = __loadF64($l13 + 280);
$t24 = F157::run($t22, $t23);
$t25 = F513::run(($l13 + 408) & 0xFFFFFFFF, $t24, $l6, $l20, $l19, $l22, $l21);
$l6 = $t25;
} while (false);
__storeI64($l13 + 264, 0);
__storeI64($l13 + 256, 0);
__storeI64($l13 + 248, 0);
do {
do {
$t26 = __loadI64($l5 + 16);
$l24 = $t26;
$t27 = __loadI64($l5 + 8);
$t28 = (((int)((((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t27) === 0))) === 0);
if ($t28) { break 1; }
$l21 = 0.0;
break 2;
} while (false);
__storeI64($l13 + 240, 0);
__storeI64($l13 + 232, 0);
__storeI64($l13 + 224, 0);
$t29 = __loadI64($l1 + 1624);
$t30 = !__ltu64($l4, $t29);
if ($t30) { break 3; }
$t31 = __loadI32($l1 + 1616);
$t32 = __loadI32((((($t31 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1142::run(($l13 + 224) & 0xFFFFFFFF, $l2, $l5, $l14, $l3, $t32, $l8);
$t33 = __loadI64($l13 + 240);
__storeI64($l13 + 56, $t33);
$t34 = __loadI64($l13 + 232);
__storeI64($l13 + 48, $t34);
$t35 = __loadI64($l13 + 224);
__storeI64($l13 + 40, $t35);
$t36 = F152::run(1.0, $l6);
F1116::run(($l13 + 192) & 0xFFFFFFFF, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, $l21 + $l19, $l17 + $l16, $t36, $l3);
$t37 = __loadI64($l13 + 208);
__storeI64($l13 + 264, $t37);
$t38 = __loadI64($l13 + 200);
__storeI64($l13 + 256, $t38);
$t39 = __loadI64($l13 + 192);
__storeI64($l13 + 248, $t39);
$t40 = __loadF64($l13 + 216);
$l21 = $t40;
F154::run(0, 0, 0);
} while (false);
$l19 = (($l16 + $l15) + $l17) + $l18;
do {
do {
$t41 = (($l11 & 255) === 0);
if ($t41) { break 1; }
F807::run(($l13 + 408) & 0xFFFFFFFF);
$t42 = F152::run(0.0, $l12 - $l19);
$l16 = $t42;
break 2;
} while (false);
F511::run(($l13 + 8) & 0xFFFFFFFF, ($l13 + 1880) & 0xFFFFFFFF, $l7);
do {
$t43 = __loadI64($l13 + 8);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
$t45 = __loadI328U($l13 + 3445);
$t46 = __loadI64($l13 + 16);
$t47 = F1117::run($t45, \unpack('e', \pack('q', $t46))[1], $l16, $l15, $l17, $l18);
$t48 = F1042::run(($l13 + 408) & 0xFFFFFFFF, $t47, $l7, $l16, $l15, $l17, $l18);
$l16 = $t48;
F807::run(($l13 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t49 = (((int)(($l6 > (0.0)))) === 0);
if ($t49) { break 1; }
$t50 = __loadF64($l13 + 3336);
$t51 = ($t50 > (0.001));
if ($t51) { break 2; }
} while (false);
$t52 = F1042::run(($l13 + 408) & 0xFFFFFFFF, $l21, $l7, $l16, $l15, $l17, $l18);
$l16 = $t52;
F807::run(($l13 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
$t53 = F1495::run(($l13 + 408) & 0xFFFFFFFF, $l6, ($l13 + 376) & 0xFFFFFFFF, ($l13 + 344) & 0xFFFFFFFF);
$t54 = F1042::run(($l13 + 408) & 0xFFFFFFFF, $t53, $l7, $l16, $l15, $l17, $l18);
$l16 = $t54;
F807::run(($l13 + 408) & 0xFFFFFFFF);
} while (false);
$t55 = __loadI64($l13 + 400);
__storeI64($l13 + 152, $t55);
$t56 = __loadI64($l13 + 392);
__storeI64($l13 + 144, $t56);
$t57 = __loadI64($l13 + 384);
__storeI64($l13 + 136, $t57);
$t58 = __loadI64($l13 + 376);
__storeI64($l13 + 128, $t58);
$t59 = __loadI64($l13 + 344);
__storeI64($l13 + 160, $t59);
$t60 = __loadI64($l13 + 352);
__storeI64($l13 + 168, $t60);
$t61 = __loadI64($l13 + 360);
__storeI64($l13 + 176, $t61);
$t62 = __loadI64($l13 + 368);
__storeI64($l13 + 184, $t62);
$t63 = __loadI64($l13 + 312);
__storeI64($l13 + 96, $t63);
$t64 = __loadI64($l13 + 320);
__storeI64($l13 + 104, $t64);
$t65 = __loadI64($l13 + 328);
__storeI64($l13 + 112, $t65);
$t66 = __loadI64($l13 + 336);
__storeI64($l13 + 120, $t66);
$t67 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l13 + 96) & 0xFFFFFFFF);
$l5 = $t67;
__storeI64($l13 + 72, 0);
__storeI64($l13 + 64, 0);
__storeF64($l13 + 88, $l19 + $l16);
__storeF64($l13 + 80, $l23 + $l6);
F145::run($l0, 0, ($l13 + 64) & 0xFFFFFFFF, $l3, $l5, 0, 0, ($l13 + 248) & 0xFFFFFFFF);
F908::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l13 + 3536) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1354896484, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1354896484, 116);
throw new \RuntimeException('wasm trap: unreachable');
}
}
