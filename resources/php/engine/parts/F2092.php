<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2092 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 4192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI64($l0 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
do {
do {
do {
$t2 = __loadI32($l0 + 256);
$l3 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t3 = __loadI328U($l3 + 3068);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l3 + 1952);
$t6 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t7 = __loadI3216U($l3 + 3012);
$t8 = __loadI328U($l3 + 3049);
$t9 = __loadF64($l3 + 2960);
$t10 = F1102::run($l2, $t5, $t6, $t7, $t8, $t9);
$l7 = $t10;
$t11 = __loadF64($l3 + 2808);
$t12 = F117::run($l2, $l7, $t11);
$l8 = $t12;
$t13 = __loadI32($l3 + 3028);
$l9 = $t13;
$t14 = __loadF64($l3 + 2808);
$l10 = $t14;
F1104::run(($l6 + 4120) & 0xFFFFFFFF, $l2, $l7, $l3);
$t15 = __loadF64($l3 + 2824);
$t16 = __loadI328U($l3 + 3102);
$t17 = __loadI328U($l3 + 3103);
$t18 = F1113::run($l2, $l7, 1244208, $l10, $t15, $t16, $t17);
$l11 = $t18;
$t19 = F375::run($l10 * (0.66), 5.2, 10.5);
$l12 = $t19;
__storeI328($l6 + 3904, 0);
__storeI328($l6 + 3504, 0);
__storeI328($l6 + 3824, 0);
__storeI328($l6 + 3984, 0);
__storeI328($l6 + 3664, 0);
__fill($__bloodpdfEngineM, ($l6 + 4024) & 0xFFFFFFFF, 0, 48);
__storeI32($l6 + 4111, 0);
__storeI64($l6 + 4104, 0);
__storeI3216($l6 + 4115, 0);
__storeI64($l6 + 4072, 4607182418800017408);
__storeI328($l6 + 4117, 0);
__storeI64($l6 + 4096, 4607182418800017408);
__storeI64($l6 + 4088, 4607182418800017408);
__storeI64($l6 + 4080, 0);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 3, 0, 56, 2767248443);
$t20 = __loadI64($l6 + 16);
$l13 = $t20;
$t21 = __loadI32($l6 + 8);
$l3 = $t21;
__storeI328($l3, 0);
$l14 = $l12 * (0.5);
do {
do {
$t22 = (($l4 & 1) === 0);
if ($t22) { break 1; }
__storeI64($l3 + 8, 0);
__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l15 = $l12 * (0.14);
__storeF64($l3 + 16, $l15);
$l16 = $l12;
break 2;
} while (false);
$l2 = ($l3 + 8) & 0xFFFFFFFF;
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l16 = $l12 * (0.86);
$l15 = $l14;
$l14 = 0.0;
} while (false);
__storeI32($l6 + 4024, $l3);
__storeI328((($l3 + 168) & 0xFFFFFFFF), 3);
__storeF64((($l3 + 128) & 0xFFFFFFFF), $l12);
__storeF64((($l3 + 120) & 0xFFFFFFFF), $l14);
__storeI328((($l3 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l3 + 72) & 0xFFFFFFFF), $l15);
__storeF64((($l3 + 64) & 0xFFFFFFFF), $l16);
__storeI32($l6 + 4105, $l9);
__storeI328($l6 + 4104, 1);
__storeI64($l6 + 4040, $l13);
__storeI64($l6 + 4032, 4);
$l4 = 0;
__storeI32($l6 + 4028, 0);
F784::run(($l6 + 376) & 0xFFFFFFFF);
__storeI32($l6 + 3404, $l9);
__storeI328($l6 + 3411, 3);
__storeF64($l6 + 3184, $l10);
$t23 = F139::run($l0, ($l6 + 376) & 0xFFFFFFFF);
$l3 = $t23;
$t24 = F152::run(0.0, ((\ceil((((($l10 * (0.822265625)) + $l11) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)) - $l12);
$l14 = $t24;
__storeF64($l6 + 184, $l14);
__storeI64($l6 + 176, 0);
__fill($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, 0, 80);
$t25 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l6 + 176) & 0xFFFFFFFF);
$l2 = $t25;
__storeI64($l6 + 152, 0);
__storeI64($l6 + 144, 0);
__storeF64($l6 + 168, $l12);
__storeF64($l6 + 160, $l12);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 136, 0);
F145::run(($l6 + 272) & 0xFFFFFFFF, 13, ($l6 + 144) & 0xFFFFFFFF, $l3, $l2, 0, 0, ($l6 + 120) & 0xFFFFFFFF);
$t26 = F147::run(($l6 + 272) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l13 = $t26;
$t27 = __loadI64($l0 + 3088);
$l17 = $t27;
$t28 = !__ltu64($l13, $l17);
if ($t28) { break 2; }
$t29 = __loadI32($l0 + 3080);
$l3 = $t29;
$l2 = ($l13 & 0xFFFFFFFF);
do {
$t30 = __loadI64($l0 + 3096);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l17);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l3);
F148::run(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
$t32 = __loadI32($l6 + 24);
$l3 = $t32;
$t33 = __loadI64($l6 + 32);
$l17 = $t33;
$t34 = __loadI64($l6 + 40);
$l18 = $t34;
__storeI64($l0 + 3096, $l18);
__storeI64($l0 + 3088, $l17);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
$l4 = (int)(($l18 === 0));
} while (false);
F1365::run(((($l3 + (__mul32($l2, 696))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l6 + 3504) & 0xFFFFFFFF);
do {
$t35 = __loadI64($l5 + 16);
$l18 = $t35;
$t36 = __loadI64($l5 + 8);
$t37 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $t36) === 0);
if ($t37) { break 1; }
$t38 = __loadI64($l5 + 16);
$l18 = $t38;
__storeI64($l6 + 112, $l18);
$t39 = __loadI64($l5 + 8);
__storeI64($l6 + 104, $t39);
$t40 = __loadI64($l5);
__storeI64($l6 + 96, $t40);
do {
do {
$t41 = ($l18 > 0);
if ($t41) { break 1; }
$t42 = ($l18 !== -5764607523034234880);
if ($t42) { break 2; }
} while (false);
F73::run(($l6 + 96) & 0xFFFFFFFF);
} while (false);
$t43 = !__ltu64($l13, $l17);
if ($t43) { break 4; }
do {
$t44 = ($l4 === 0);
if ($t44) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l17);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l3);
F148::run(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
$t45 = __loadI32($l6 + 24);
$l3 = $t45;
$t46 = __loadI64($l6 + 32);
$l13 = $t46;
$t47 = __loadI64($l6 + 40);
__storeI64($l0 + 3096, $t47);
__storeI64($l0 + 3088, $l13);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
$l3 = ($l3 + (__mul32($l2, 696))) & 0xFFFFFFFF;
$l0 = ($l3 + 264) & 0xFFFFFFFF;
do {
$t48 = __loadI64((($l3 + 280) & 0xFFFFFFFF));
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F64::run($l0);
} while (false);
$t50 = __loadI64($l6 + 112);
__storeI64($l0 + 16, $t50);
$t51 = __loadI64($l6 + 104);
__storeI64($l0 + 8, $t51);
$t52 = __loadI64($l6 + 96);
__storeI64($l0, $t52);
} while (false);
$t53 = F152::run(0.0, (($l8 * (0.72)) - $l12) * (0.5));
$t54 = F157::run($l8, $l12 + $t53);
$l10 = $t54;
$t55 = F1145::run(($l6 + 272) & 0xFFFFFFFF);
$l0 = $t55;
__storeF64($l6 + 40, $l10);
__storeI328($l6 + 24, 8);
__storeI32($l6 + 32, $l0);
$t56 = F152::run(0.0, $l12 - $l10);
F1120::run($l1, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 4120) & 0xFFFFFFFF, $l7, $l12 + $l14, $l10, $t56, $l12, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 4192) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1383624221, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383624221, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383624221, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
