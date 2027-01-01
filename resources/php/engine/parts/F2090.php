<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2090 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = __loadI64($l0 + 1424);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1416);
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t3;
} while (false);
do {
$t4 = __loadI64($l0 + 264);
$t5 = !__ltu64($l7, $t4);
if ($t5) { break 1; }
$t6 = __loadF64($l2 + 120);
$l8 = $t6;
$t7 = __loadF64($l2 + 56);
$l9 = $t7;
$t8 = __loadF64($l2 + 48);
$l10 = $t8;
$t9 = __loadF64($l2 + 40);
$l11 = $t9;
$t10 = __loadF64($l2 + 32);
$l12 = $t10;
$t11 = __loadI32($l0 + 256);
$l13 = ($t11 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
F511::run(($l6 + 8) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l3);
$l3 = 0.0;
do {
$t12 = __loadI64($l6 + 8);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI328U((($l13 + 3037) & 0xFFFFFFFF));
$t15 = __loadI64($l6 + 16);
$t16 = __loadF64($l2);
$t17 = __loadF64((($l2 + 16) & 0xFFFFFFFF));
$t18 = F1117::run($t14, \unpack('e', \pack('q', $t15))[1], $t16, $t17, $l12, $l10);
$l3 = $t18;
} while (false);
do {
$t19 = __loadI328U($l13 + 2708);
$t20 = ($t19 !== 8);
if ($t20) { break 1; }
$t21 = __loadI328U($l13 + 2740);
$t22 = ($t21 !== 8);
if ($t22) { break 1; }
$t23 = __loadF64($l13 + 2696);
$t24 = (((int)(($t23 <= (0.8)))) === 0);
if ($t24) { break 1; }
$t25 = F104::run(($l13 + 2704) & 0xFFFFFFFF, ($l13 + 3028) & 0xFFFFFFFF);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 1; }
$t27 = __loadI328U((($l13 + 3027) & 0xFFFFFFFF));
$t28 = $t27;
if ($t28) { break 1; }
F500::run(($l6 + 280) & 0xFFFFFFFF, $l0, $l7);
__storeI32($l6 + 3032, 4293848814);
__storeI32($l6 + 3016, 4293848814);
__storeI32($l6 + 3000, 4293848814);
__storeI32($l6 + 2984, 4293848814);
$t29 = F139::run($l0, ($l6 + 280) & 0xFFFFFFFF);
$l7 = $t29;
} while (false);
__storeF64($l6 + 272, $l9);
__storeF64($l6 + 256, $l11);
$t30 = __loadI64($l2);
__storeI64($l6 + 216, $t30);
$t31 = __loadI64($l2 + 8);
__storeI64($l6 + 224, $t31);
$t32 = __loadI64($l2 + 16);
__storeI64($l6 + 232, $t32);
$t33 = __loadI64($l2 + 24);
__storeI64($l6 + 240, $t33);
$t34 = __loadI64($l2 + 64);
__storeI64($l6 + 184, $t34);
$t35 = __loadI64($l2 + 72);
__storeI64($l6 + 192, $t35);
$t36 = __loadI64($l2 + 80);
__storeI64($l6 + 200, $t36);
$t37 = __loadI64($l2 + 88);
__storeI64($l6 + 208, $t37);
__storeF64($l6 + 264, $l10);
__storeF64($l6 + 248, $l12);
$t38 = __loadF64($l2 + 16);
$l9 = $t38;
$t39 = __loadF64($l2);
$l11 = $t39;
$t40 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF);
$l2 = $t40;
__storeI64($l6 + 160, 0);
__storeI64($l6 + 152, 0);
__storeF64($l6 + 168, $l8);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeF64($l6 + 176, (($l9 + ($l3 + $l11)) + $l12) + $l10);
F145::run(($l6 + 24) & 0xFFFFFFFF, 0, ($l6 + 152) & 0xFFFFFFFF, $l7, $l2, 0, 0, ($l6 + 128) & 0xFFFFFFFF);
F815::run($l0, ($l6 + 24) & 0xFFFFFFFF, $l1, $l4);
F114::run($l5, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 3408) & 0xFFFFFFFF;
return;
} while (false);
F48::run(157412587, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
