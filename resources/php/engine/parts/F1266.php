<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1266 {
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
$l17 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = __loadI64($l1 + 1424);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l8, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l8 = ($t6 + (__mul32($l8, 3128))) & 0xFFFFFFFF;
F142::run(($l7 + 272) & 0xFFFFFFFF, $l8, $l4);
F143::run(($l7 + 240) & 0xFFFFFFFF, $l8);
F510::run(($l7 + 208) & 0xFFFFFFFF, $l8, $l4);
$t7 = __loadF64($l7 + 280);
$l9 = $t7;
$t8 = __loadF64($l7 + 296);
$l10 = $t8;
$t9 = __loadF64($l7 + 248);
$l11 = $t9;
$t10 = __loadF64($l7 + 264);
$l12 = $t10;
$t11 = __loadF64($l7 + 216);
$l13 = $t11;
$t12 = __loadF64($l7 + 232);
$l14 = $t12;
F1204::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l8, ($l8 + 1448) & 0xFFFFFFFF, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
$l15 = $l11 + ($l12 + ($l10 + $l9));
do {
$t13 = __loadI64($l7 + 16);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$t15 = __loadI64($l7 + 24);
$l16 = \unpack('e', \pack('q', $t15))[1];
break 4;
} while (false);
$t16 = __loadF64($l8 + 2928);
$t17 = (((int)(($t16 > (0.001)))) === 0);
if ($t17) { break 2; }
F511::run($l7, ($l8 + 1472) & 0xFFFFFFFF, $l5);
$t18 = __loadI64($l7);
$t19 = ($t18 !== 1);
if ($t19) { break 2; }
$t20 = __loadI64($l7 + 8);
$t21 = F1686::run($l8, \unpack('e', \pack('q', $t20))[1], $l5, ($l7 + 272) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
$l16 = $t21;
break 3;
} while (false);
F48::run(256447900, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F889::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$t22 = __loadF64($l7 + 168);
$t23 = F152::run(0.0, $l14);
$t24 = F152::run(0.0, $l13);
$l16 = $t23 + $t24;
$t25 = F152::run(0.0, $t22 - $l16);
$l17 = $t25;
$t26 = __loadF64($l7 + 176);
$t27 = F152::run($l17, $t26 - $l16);
$l16 = $t27;
$t28 = F152::run(1.0, $l4 - ($l14 + $l13));
$t29 = F152::run($l17, $t28);
$t30 = F157::run($l16, $t29);
$t31 = F152::run(0.0, (((($l16 > ($l15 + (0.001)))) ? (0.05) : (0.0)) + $t30) - $l15);
$l16 = $t31;
} while (false);
$t32 = F1195::run($l1, $l2, $l3, $l8, $l16, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
F320::run(($l7 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 1, $l15 + $t32);
$t33 = __loadI32($l7 + 152);
F111::run(($l7 + 32) & 0xFFFFFFFF, $t33, ($l1 + 2000) & 0xFFFFFFFF);
$t34 = __loadF64($l7 + 40);
$l4 = $t34;
$t35 = __loadF64($l7 + 56);
$l9 = $t35;
$t36 = __loadF64($l7 + 80);
$l10 = $t36;
$t37 = __loadF64($l7 + 48);
$l11 = $t37;
$t38 = __loadF64($l7 + 32);
$l12 = $t38;
$t39 = __loadF64($l7 + 88);
$l13 = $t39;
__copy($__bloodpdfEngineM, $l0, ($l7 + 64) & 0xFFFFFFFF, 104);
$t40 = __loadI64($l7 + 56);
__storeI64($l0 + 128, $t40);
$t41 = __loadI64($l7 + 48);
__storeI64($l0 + 120, $t41);
$t42 = __loadI64($l7 + 40);
__storeI64($l0 + 112, $t42);
$t43 = __loadI64($l7 + 32);
__storeI64($l0 + 104, $t43);
__storeF64($l0 + 144, $l11 + ($l13 + $l12));
__storeF64($l0 + 136, $l4 + ($l10 + $l9));
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
