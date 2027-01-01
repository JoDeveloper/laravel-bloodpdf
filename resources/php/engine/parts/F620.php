<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F620 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l1 + 92);
$l6 = $t0;
$l7 = $l6;
$l8 = 0;
do {
$t1 = ($l6 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 5432);
$t3 = !__ltu64($l7, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 5424);
$t5 = __loadI64((((($t4 + (__mul32($l6, 696))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l8 = (int)(($t5 !== 0));
} while (false);
$t6 = __loadI3216U($l1 + 100);
$l9 = $t6;
do {
do {
do {
do {
do {
do {
$t7 = $l8;
if ($t7) { break 1; }
$t8 = (($l9 & 65535) === 0);
if ($t8) { break 2; }
} while (false);
$l10 = $l9 & 65535;
$l11 = ($l0 + 4704) & 0xFFFFFFFF;
$t9 = __loadI32($l0 + 5992);
$l12 = $t9;
$t10 = F558::run($l0);
$l2 = $l2 + $t10;
$t11 = F411::run($l0);
$t12 = __loadF64($l1 + 8);
$l13 = ($l3 + $t11) - $t12;
$t13 = __loadI32($l1 + 96);
$l14 = $t13;
$l15 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l10 === 0);
if ($t14) { break 2; }
F630::run($l11, $l15, $l2, $l13);
$l10 = __add64($l10, -1);
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$l16 = ($l0 + 4952) & 0xFFFFFFFF;
$t15 = __loadI32($l0 + 5424);
$l11 = $t15;
$t16 = __loadI64($l0 + 5432);
$l10 = $t16;
F413::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l16, (($l10 === 0)) ? 1298624 : $l11, $l10);
$t17 = __loadF64($l1);
$l13 = $t17;
$t18 = F411::run($l0);
$l17 = $t18;
__storeI64($l5 + 80, 0);
__storeF64($l5 + 56, $l2 + $l13);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5 + 16, 0);
$t19 = __loadF64($l1 + 16);
__storeF64($l5 + 72, $t19);
__storeF64($l5 + 64, $l3 + $l17);
$t20 = __loadI32($l1 + 84);
F145::run(($l5 + 112) & 0xFFFFFFFF, 14, ($l5 + 56) & 0xFFFFFFFF, $t20, 0, $l14, $l9, $l5);
$l1 = ($l0 + 5424) & 0xFFFFFFFF;
do {
$t21 = ($l8 === 0);
if ($t21) { break 1; }
$t22 = !__ltu64($l7, $l10);
if ($t22) { break 3; }
do {
$t23 = __loadI64($l0 + 5440);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l10);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$t25 = __loadI32($l5 + 248);
$l11 = $t25;
$t26 = __loadI64($l5 + 256);
$l10 = $t26;
$t27 = __loadI64($l5 + 264);
__storeI64($l0 + 5440, $t27);
__storeI64($l0 + 5432, $l10);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l11);
} while (false);
$l11 = ($l11 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$l8 = ($l11 + 240) & 0xFFFFFFFF;
$t28 = __loadI64($l8);
$l10 = $t28;
__storeI64($l8, 0);
$l8 = ($l11 + 248) & 0xFFFFFFFF;
$t29 = __loadI64($l8);
$l15 = $t29;
__storeI64($l8, 0);
$l11 = ($l11 + 256) & 0xFFFFFFFF;
$t30 = __loadI64($l11);
$l18 = $t30;
__storeI64($l11, 0);
__storeI64($l5 + 104, $l18);
__storeI64($l5 + 96, $l15);
__storeI64($l5 + 88, $l10);
$t31 = __loadF64($l5 + 216);
$l13 = $t31;
$t32 = F411::run($l0);
$l17 = $t32;
__storeI64($l5 + 48, 0);
__storeF64($l5 + 24, $l2 + $l13);
$t33 = __loadF64($l5 + 232);
__storeF64($l5 + 40, $t33);
__storeF64($l5 + 32, $l4 + ($l3 + $l17));
F146::run(($l5 + 112) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l16, $l1);
$t34 = F147::run(($l5 + 112) & 0xFFFFFFFF, $l1);
$l15 = $t34;
$t35 = __loadI64($l0 + 5432);
$l10 = $t35;
$t36 = !__ltu64($l15, $l10);
if ($t36) { break 4; }
$t37 = __loadI32($l0 + 5424);
$l11 = $t37;
do {
$t38 = __loadI64($l0 + 5440);
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l10);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$t40 = __loadI32($l5 + 248);
$l11 = $t40;
$t41 = __loadI64($l5 + 256);
$l10 = $t41;
$t42 = __loadI64($l5 + 264);
__storeI64($l0 + 5440, $t42);
__storeI64($l0 + 5432, $l10);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l11);
} while (false);
$l8 = ($l11 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l8 + 240) & 0xFFFFFFFF;
$t43 = __loadI32($l9);
$l14 = ($l8 + 248) & 0xFFFFFFFF;
$t44 = __loadI64($l14);
$l8 = ($l8 + 256) & 0xFFFFFFFF;
$t45 = __loadI64($l8);
F352::run($t43, $t44, $t45);
$t46 = __loadI64($l5 + 104);
__storeI64($l8, $t46);
$t47 = __loadI64($l5 + 96);
__storeI64($l14, $t47);
$t48 = __loadI64($l5 + 88);
__storeI64($l9, $t48);
} while (false);
do {
$t49 = ($l6 === 4294967295);
if ($t49) { break 1; }
$t50 = !__ltu64($l7, $l10);
if ($t50) { break 1; }
$t51 = __loadI32((((($l11 + (__mul32($l6, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$t52 = ($t51 === 2294967296);
if ($t52) { break 1; }
$t53 = F147::run(($l5 + 112) & 0xFFFFFFFF, $l1);
$l10 = $t53;
$t54 = __loadI64($l0 + 5432);
$l15 = $t54;
$t55 = !__ltu64($l7, $l15);
if ($t55) { break 5; }
$t56 = !__ltu64($l10, $l15);
if ($t56) { break 6; }
$t57 = __loadI32($l0 + 5424);
$l11 = $t57;
$t58 = __loadI32((((($l11 + (__mul32($l6, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t58;
do {
$t59 = __loadI64($l0 + 5440);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l15);
__storeI32($l5 + 252, 0);
__storeI32($l5 + 248, $l11);
F148::run(($l5 + 248) & 0xFFFFFFFF, $l15, $l15, 3179835185);
$t61 = __loadI32($l5 + 248);
$l11 = $t61;
$t62 = __loadI64($l5 + 256);
$l15 = $t62;
$t63 = __loadI64($l5 + 264);
__storeI64($l0 + 5440, $t63);
__storeI64($l0 + 5432, $l15);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l11);
} while (false);
__storeI32((((($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l1);
} while (false);
F561::run($l0, $l12, ($l5 + 112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1589917592, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1589917592, 182);
throw new \RuntimeException('wasm trap: unreachable');
}
}
