<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l8 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 1896);
$l9 = $t0;
$t1 = __loadI64($l0 + 1888);
$t2 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 1920);
$l9 = $t3;
$t4 = __loadI64($l0 + 1912);
$t5 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t4) === 0);
if ($t5) { break 2; }
} while (false);
__storeI64($l8 + 208, 0);
__storeI64($l8 + 200, 0);
__storeI64($l8 + 192, 0);
do {
do {
$t6 = __loadF64($l1 + 464);
$t7 = __loadF64($l0 + 2024);
$t8 = ($t6 != $t7);
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 472);
$t10 = __loadF64($l0 + 2032);
$t11 = ($t9 != $t10);
if ($t11) { break 1; }
$t12 = __loadF64($l1 + 480);
$t13 = __loadF64($l0 + 2040);
$t14 = ($t12 != $t13);
if ($t14) { break 1; }
$t15 = __loadF64($l1 + 496);
$t16 = __loadF64($l0 + 2048);
$t17 = ($t15 == $t16);
if ($t17) { break 2; }
} while (false);
F350::run($l0, $l1, $l5, 0, ($l8 + 192) & 0xFFFFFFFF);
} while (false);
do {
$t18 = __loadI64($l0 + 1984);
$l10 = $l3;
$t19 = ($t18 === $l10);
if ($t19) { break 1; }
do {
do {
$t20 = $l3;
if ($t20) { break 1; }
$l9 = 0;
$l1 = 0;
break 2;
} while (false);
F78::run(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2475381079);
$t21 = __loadI32($l8 + 24);
$l1 = $t21;
$t22 = __loadI64($l8 + 40);
$l9 = $t22;
} while (false);
$l11 = ($l0 + 1976) & 0xFFFFFFFF;
do {
$t23 = __loadI64($l0 + 1992);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadI6432U($l11);
F85::run($t25);
} while (false);
__storeI64($l0 + 1992, $l9);
$l12 = 0;
__storeI64($l0 + 1984, 0);
__storeI32($l0 + 1980, 0);
__storeI32($l0 + 1976, $l1);
__storeI64($l8 + 168, 0);
__storeI64($l8 + 176, 0);
__storeI64($l8 + 184, 0);
$t26 = __loadI64($l0 + 1680);
$l9 = $t26;
$t27 = __loadI64($l0 + 1672);
$l13 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t27;
$l14 = ($l0 + 1664) & 0xFFFFFFFF;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l10 === $l9);
if ($t28) { break 2; }
$l9 = __add64($l9, 1);
F665::run(($l8 + 168) & 0xFFFFFFFF, $l9);
$l15 = __add64($l13, $l12);
$t29 = __ltu64($l15, $l13);
if ($t29) { break 5; }
$t30 = __loadI64($l8 + 176);
$l16 = $t30;
$l12 = __sub64($l16, $l12);
$t31 = __ltu64($l16, $l12);
if ($t31) { break 6; }
$t32 = F74::run($l11, 8, 2475381079);
$l1 = $t32;
__storeI6432($l1 + 4, $l12);
__storeI6432($l1, $l15);
$l12 = $l16;
continue 1;
}
} while (false);
F267::run($l8, ($l8 + 168) & 0xFFFFFFFF);
__storeI32($l8 + 52, 0);
$t33 = __loadI64($l8 + 16);
$l9 = $t33;
__storeI64($l8 + 64, $l9);
$t34 = __loadI64($l8 + 8);
$l12 = $t34;
__storeI64($l8 + 56, $l12);
$t35 = __loadI32($l8);
$l1 = $t35;
__storeI32($l8 + 48, $l1);
do {
$t36 = __loadI64($l0 + 1680);
$l16 = $t36;
$t37 = __loadI64($l0 + 1672);
$t38 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t37) !== 0)));
if ($t38) { break 1; }
$t39 = __ltu64(-6917529027641081857, $l9);
if ($t39) { break 1; }
__storeI64($l0 + 1680, $l9);
__storeI64($l0 + 1672, $l12);
__storeI32($l0 + 1668, 0);
__storeI32($l0 + 1664, $l1);
break 2;
} while (false);
$l11 = (int)(($l9 < -6917529027641081856));
F472::run($l14, ($l11) ? (($l8 + 48) & 0xFFFFFFFF) : $l1, ($l11) ? ((__shru64($l9, 56)) & 31) : $l12, 2475381079);
$t40 = ($l9 < 1);
if ($t40) { break 1; }
$t41 = __loadI64($l8 + 64);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l8 + 48) & 0xFFFFFFFF);
} while (false);
$t43 = __loadI64($l0 + 1960);
$l9 = $t43;
$l1 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l9 === 0);
if ($t44) { break 2; }
$t45 = __loadI32($l0 + 1952);
$l17 = ($t45 + $l1) & 0xFFFFFFFF;
$t46 = __loadI328U($l17);
$l14 = ($t46 & 1) ? $l3 : $l2;
$l11 = ($l14 + 4294967295) & 0xFFFFFFFF;
$t47 = ($l11 > $l14);
if ($t47) { break 6; }
$t48 = __loadI64($l0 + 1984);
$t49 = !__ltu64($l11, $t48);
if ($t49) { break 7; }
$t50 = __loadI64($l0 + 1624);
$l12 = $t50;
$t51 = __loadI32((($l17 + 4294967292) & 0xFFFFFFFF));
$l14 = $t51;
$t52 = !__ltu64($l14, $l12);
if ($t52) { break 8; }
$t53 = __loadI32($l0 + 1976);
$l11 = ($t53 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t54 = __loadI32($l11 + 4);
$l17 = $t54;
$t55 = __loadI32($l11);
$l18 = $t55;
$t56 = __loadI32($l0 + 1616);
$l11 = $t56;
do {
$t57 = __loadI64($l0 + 1632);
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
__storeI64($l8 + 232, 0);
__storeI64($l8 + 224, $l12);
__storeI32($l8 + 220, 0);
__storeI32($l8 + 216, $l11);
F680::run(($l8 + 216) & 0xFFFFFFFF, $l12, $l12, 2475381079);
$t59 = __loadI32($l8 + 216);
$l11 = $t59;
$t60 = __loadI64($l8 + 224);
$l12 = $t60;
$t61 = __loadI64($l8 + 232);
__storeI64($l0 + 1632, $t61);
__storeI64($l0 + 1624, $l12);
__storeI32($l0 + 1620, 0);
__storeI32($l0 + 1616, $l11);
} while (false);
$l14 = __mul32($l14, 28);
__storeI32((((($l11 + $l14) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF), $l18);
$t62 = __loadI32($l0 + 1616);
__storeI32((((($t62 + $l14) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l17);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 72) & 0xFFFFFFFF, 0, 80);
__storeI64($l8 + 160, 4194304);
__storeI64($l8 + 152, 32);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t63 = ($l1 > $l2);
if ($t63) { break 7; }
F315::run($l0, $l4, $l5, ($l8 + 72) & 0xFFFFFFFF, $l1, $l6, $l7, ($l8 + 192) & 0xFFFFFFFF);
F339::run(($l8 + 72) & 0xFFFFFFFF);
$t64 = __loadI32($l8 + 192);
$t65 = __loadI64($l8 + 200);
$t66 = __loadI64($l8 + 208);
F347::run($t64, $t65, $t66);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 240) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1237690539, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1237690539, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1237690539, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1237690539, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1237690539, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1237690539, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
