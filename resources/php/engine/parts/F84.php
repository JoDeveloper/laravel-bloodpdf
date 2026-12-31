<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F84 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F85::run($l1, $l3 << (3 & 63));
$t0 = __loadI64($l0 + 48);
$l7 = $t0;
$t1 = __loadI64($l0 + 40);
$l8 = $t1;
$l9 = 2;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l9, $l3);
if ($t2) { break 2; }
$t3 = __loadF32($l2);
$t4 = F86::run($l4 + $t3);
$l10 = $t4;
F19::run(($l6 + 16) & 0xFFFFFFFF, $l10, $l10 >> (63 & 63), 10, 0);
$t5 = __loadI64($l6 + 24);
$t6 = __loadI64($l6 + 16);
$l10 = $t6;
$t7 = ($t5 !== ($l10 >> (63 & 63)));
if ($t7) { break 3; }
$t8 = __loadF32((($l2 + 4) & 0xFFFFFFFF));
$t9 = F86::run($l5 + $t8);
$l11 = $t9;
F19::run($l6, $l11, $l11 >> (63 & 63), 10, 0);
$t10 = __loadI64($l6 + 8);
$t11 = __loadI64($l6);
$l11 = $t11;
$t12 = ($t10 !== ($l11 >> (63 & 63)));
if ($t12) { break 4; }
$t13 = (int)(($l10 < $l8));
$l8 = __sub64($l10, $l8);
$t14 = ($t13 !== ((int)(($l8 < 0))));
if ($t14) { break 5; }
F87::run($l1, $l8);
F88::run($l1, 32);
$l8 = __sub64($l11, $l7);
$t15 = (((int)(($l11 < $l7))) !== ((int)(($l8 < 0))));
if ($t15) { break 6; }
F87::run($l1, $l8);
__storeI64($l6 + 56, 0);
__storeI32($l6 + 40, 272216);
__storeI64($l6 + 48, 3);
__storeI32($l6 + 44, 0);
F89::run($l1, ($l6 + 40) & 0xFFFFFFFF);
__storeI64($l0 + 48, $l11);
__storeI64($l0 + 40, $l10);
__storeI32($l6 + 76, 174740542);
__storeI328($l6 + 71, 60);
$t16 = __loadF32((($l2 + 8) & 0xFFFFFFFF));
$l12 = $t16;
$l13 = (($l12 > (0.0))) ? (__sat_u32($l12)) : 0;
$t17 = __loadI328U(((($l13 & 15) + 381996) & 0xFFFFFFFF));
__storeI328($l6 + 75, $t17);
$t18 = __loadI328U((((($l13 >> (4 & 31)) & 15) + 381996) & 0xFFFFFFFF));
__storeI328($l6 + 74, $t18);
$t19 = __loadI328U((((($l13 >> (8 & 31)) & 15) + 381996) & 0xFFFFFFFF));
__storeI328($l6 + 73, $t19);
$t20 = __loadI328U((((($l13 >> (12 & 31)) & 15) + 381996) & 0xFFFFFFFF));
__storeI328($l6 + 72, $t20);
F90::run($l1, ($l6 + 71) & 0xFFFFFFFF, 9);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l9 = __add64($l9, 3);
$l7 = $l11;
$l8 = $l10;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
F38::run(90234102, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(90234102, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(90234102, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(90234102, 52);
throw new \RuntimeException('wasm trap: unreachable');
}
}
