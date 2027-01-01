<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1456 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
do {
do {
do {
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$l8 = 0;
$l9 = 0;
$t1 = $l2 & 1;
if ($t1) { break 2; }
break 3;
} while (false);
$t2 = F270::run($l1, 1, 1341242635);
$l8 = ($t2 & 0xFFFFFFFF);
$t3 = (($l2 & 1) === 0);
if ($t3) { break 2; }
$t4 = F270::run($l1, 1, 1341242635);
$l9 = ($t4 & 0xFFFFFFFF);
} while (false);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l10 !== $l6);
if ($t5) { break 1; }
$l10 = $l1;
$l2 = $l9;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$t7 = (((int)(($l4 === 0))) === 0);
if ($t7) { break 2; }
F48::run(670621317, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = ($l1 === 0);
if ($t8) { break 5; }
F85::run($l9);
break 5;
} while (false);
do {
$t9 = __loadI328U($l3);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI328U($l2);
$t12 = $t11;
if ($t12) { break 1; }
__storeI328($l5, 1);
} while (false);
$l10 = __add64($l10, -1);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = __add64($l10, 1);
$l2 = ($l5 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t13 = __loadI64($l2 + 16);
$l12 = $t13;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l12 !== $l10);
if ($t14) { break 1; }
$l10 = $l11;
continue 3;
} while (false);
do {
$t15 = __loadI64($l2 + 8);
$l13 = $t15;
$l14 = __add64($l13, $l10);
$t16 = __ltu64($l14, $l13);
if ($t16) { break 1; }
do {
$t17 = !__ltu64($l14, $l1);
if ($t17) { break 1; }
__storeI328((($l9 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l10 = __add64($l10, 1);
continue 2;
} while (false);
break;
}
break;
}
F45::run(670621317, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
$l10 = $l1;
$l2 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l10 === 0);
if ($t18) { break 2; }
$l10 = __add64($l10, -1);
$t19 = __loadI648U($l2);
$l14 = __add64($l14, ($t19 ^ 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, $l14);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
__storeF64($l0 + 32, (__ltu64(1, $l14)) ? ($l7 * (__u64tof((__add64($l14, -1))))) : (0.0));
}
}
