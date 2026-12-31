<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1126 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l10 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 328, 0);
__storeI64($l10 + 320, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 304, 0);
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
$t0 = ($l9 === 0);
if ($t0) { break 1; }
F138::run(($l10 + 72) & 0xFFFFFFFF, 0, 0, 0, 40, $l9, 0, 800864549);
$t1 = __loadI32($l10 + 72);
$l13 = $t1;
$t2 = __loadI64($l10 + 88);
$l12 = $t2;
} while (false);
__storeI32($l10 + 364, 0);
__storeI32($l10 + 360, $l13);
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l9 === $l14);
if ($t3) { break 2; }
do {
$t4 = __ltu64($l14, $l12);
if ($t4) { break 1; }
F68::run(($l10 + 56) & 0xFFFFFFFF, $l13, $l14, $l12, 40, 800864549);
__storeI64($l10 + 360, 0);
$t5 = __loadI32($l10 + 56);
$l13 = $t5;
__storeI32($l10 + 360, $l13);
$t6 = __loadI64($l10 + 64);
$l12 = $t6;
} while (false);
__copy($__bloodpdfEngineM, ($l13 + $l11) & 0xFFFFFFFF, ($l8 + $l11) & 0xFFFFFFFF, 40);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l10 + 376, $l12);
__storeI64($l10 + 368, $l9);
__storeI64($l10 + 336, 0);
__storeI64($l10 + 344, 0);
__storeI64($l10 + 352, 0);
F1127::run(($l10 + 304) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 0.0, -1.0, 0, $l7, 0, 0, ($l10 + 360) & 0xFFFFFFFF, ($l10 + 336) & 0xFFFFFFFF);
do {
$t7 = __loadI64($l10 + 376);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l10 + 360);
F70::run($t9);
} while (false);
$t10 = __loadF64($l10 + 328);
$l6 = $t10;
$t11 = __loadI64($l10 + 320);
$l15 = $t11;
$t12 = __loadI64($l10 + 312);
$l12 = $t12;
$t13 = __loadI32($l10 + 304);
$l13 = $t13;
do {
do {
do {
do {
$t14 = __loadI64($l10 + 344);
$l9 = $t14;
$t15 = ($l9 === 0);
if ($t15) { break 1; }
$l11 = 0;
F138::run(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, __add64($l9, $l12), 0, 800864549);
$t16 = __loadI64($l10 + 352);
$l16 = $t16;
$t17 = __loadI32($l10 + 336);
$l7 = $t17;
$t18 = __loadI32($l10 + 32);
$l8 = $t18;
$t19 = __loadI64($l10 + 48);
$l17 = $t19;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l9 === $l14);
if ($t20) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 200) & 0xFFFFFFFF, ($l7 + $l11) & 0xFFFFFFFF, 104);
do {
$t21 = ($l16 !== 0);
if ($t21) { break 1; }
F140::run(($l10 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t22 = __ltu64($l14, $l17);
if ($t22) { break 1; }
$t23 = ($l14 === -1);
if ($t23) { break 5; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l8, $l14, $l17, 104, 800864549);
$t24 = __loadI32($l10 + 16);
$l8 = $t24;
$t25 = __loadI64($l10 + 24);
$l17 = $t25;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + $l11) & 0xFFFFFFFF, ($l10 + 200) & 0xFFFFFFFF, 104);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
$t26 = __loadI64(0 + 437080);
$l14 = $t26;
$l18 = $l14 & 4294967295;
__storeI64(0 + 437080, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l14 & -4294967296));
F142::run($l7, ($l7) ? ((($l16 === 0)) ? $l9 : 0) : $l9, $l16);
__storeI6432(0 + 437080, $l14);
$l7 = __mul32((($l9 & 0xFFFFFFFF)), 104);
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l9, $l14);
$t27 = ($l12 === $l14);
if ($t27) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 96) & 0xFFFFFFFF, ($l13 + $l11) & 0xFFFFFFFF, 104);
do {
$t28 = ($l15 !== 0);
if ($t28) { break 1; }
F140::run(($l10 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t29 = __ltu64($l16, $l17);
if ($t29) { break 1; }
$t30 = ((__add64($l16, 1)) === 0);
if ($t30) { break 6; }
F68::run($l10, $l8, $l16, $l17, 104, 800864549);
$t31 = __loadI32($l10);
$l8 = $t31;
$t32 = __loadI64($l10 + 8);
$l17 = $t32;
} while (false);
__copy($__bloodpdfEngineM, ((($l8 + $l7) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF, 104);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
$t33 = __loadI64(0 + 437080);
$l14 = $t33;
$l9 = $l14 & 4294967295;
__storeI64(0 + 437080, ((($l9 === 4294967295)) ? 4294967295 : (__add64($l9, 1))) | ($l14 & -4294967296));
F142::run($l13, ($l13) ? ((($l15 === 0)) ? $l12 : 0) : $l12, $l15);
__storeI6432(0 + 437080, $l14);
$l13 = $l8;
$l12 = $l16;
$l15 = $l17;
break 4;
} while (false);
$t34 = __loadI32($l10 + 308);
$l11 = $t34;
$t35 = __loadI32($l10 + 336);
$t36 = __loadI64($l10 + 352);
F142::run($t35, 0, $t36);
break 3;
} while (false);
F44::run(400432274, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(400432274, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l0 + 24, $l6);
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, $l11);
__storeI32($l0, $l13);
$__bloodpdfEngineG0 = ($l10 + 384) & 0xFFFFFFFF;
}
}
