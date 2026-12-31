<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F525 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l10 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 424, 0);
__storeI64($l10 + 416, 2);
__storeI32($l10 + 412, 0);
__storeI32($l10 + 408, 278841);
F89::run($l0, ($l10 + 408) & 0xFFFFFFFF);
do {
do {
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
__storeI64($l10 + 400, 0);
__storeI64($l10 + 392, 9);
__storeI32($l10 + 388, 0);
__storeI32($l10 + 384, 278766);
F89::run($l0, ($l10 + 384) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
$t2 = ($l2 === 0);
if ($t2) { break 4; }
__storeI64($l10 + 376, 0);
__storeI64($l10 + 368, 3);
__storeI32($l10 + 364, 0);
__storeI32($l10 + 360, 273795);
$t3 = __loadI6432U($l1);
$t4 = __loadI32($l3);
F650::run($l0, ($l10 + 360) & 0xFFFFFFFF, $t3, $t4);
$l4 = __add64($l4, -1);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l10 + 352, 0);
__storeI64($l10 + 344, 3);
__storeI32($l10 + 340, 0);
__storeI32($l10 + 336, 278521);
F89::run($l0, ($l10 + 336) & 0xFFFFFFFF);
} while (false);
do {
do {
$t5 = ($l8 !== 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l9 + 128) & 0xFFFFFFFF));
$t7 = ($t6 === 0);
if ($t7) { break 2; }
} while (false);
__storeI64($l10 + 328, 0);
__storeI64($l10 + 320, 12);
__storeI32($l10 + 316, 0);
__storeI32($l10 + 312, 278776);
F89::run($l0, ($l10 + 312) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$t9 = ($l6 === 0);
if ($t9) { break 5; }
__storeI64($l10 + 304, 0);
__storeI64($l10 + 296, 4);
__storeI32($l10 + 292, 0);
__storeI32($l10 + 288, 267990);
$t10 = __loadI6432U($l5);
$t11 = __loadI32($l7);
F650::run($l0, ($l10 + 288) & 0xFFFFFFFF, $t10, $t11);
$l8 = __add64($l8, -1);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64($l9 + 128);
$l6 = $t12;
$l7 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l6 === $l8);
if ($t13) { break 2; }
__storeI64($l10 + 280, 0);
__storeI64($l10 + 272, 4);
__storeI32($l10 + 268, 0);
__storeI32($l10 + 264, 268003);
$t14 = __loadI32($l9 + 120);
$t15 = __loadI32((($t14 + $l7) & 0xFFFFFFFF));
F650::run($l0, ($l10 + 264) & 0xFFFFFFFF, $l8, $t15);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l10 + 256, 0);
__storeI64($l10 + 248, 3);
__storeI32($l10 + 244, 0);
__storeI32($l10 + 240, 278521);
F89::run($l0, ($l10 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t16 = __loadI64((($l9 + 56) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 1; }
$l8 = 0;
__storeI64($l10 + 232, 0);
__storeI64($l10 + 224, 14);
__storeI32($l10 + 220, 0);
__storeI32($l10 + 216, 278819);
F89::run($l0, ($l10 + 216) & 0xFFFFFFFF);
__storeI64($l10 + 208, 0);
__storeI64($l10 + 200, 4);
__storeI32($l10 + 196, 0);
__storeI32($l10 + 192, 273400);
$t18 = __loadI32($l9 + 48);
$l7 = $t18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l6 === $l8);
if ($t19) { break 2; }
$t20 = __loadI32($l7);
F650::run($l0, ($l10 + 192) & 0xFFFFFFFF, $l8, $t20);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l10 + 184, 0);
__storeI64($l10 + 176, 3);
__storeI32($l10 + 172, 0);
__storeI32($l10 + 168, 278521);
F89::run($l0, ($l10 + 168) & 0xFFFFFFFF);
} while (false);
do {
$t21 = __loadI64((($l9 + 80) & 0xFFFFFFFF));
$l6 = $t21;
$t22 = ($l6 === 0);
if ($t22) { break 1; }
$l8 = 0;
__storeI64($l10 + 160, 0);
__storeI64($l10 + 152, 12);
__storeI32($l10 + 148, 0);
__storeI32($l10 + 144, 278802);
F89::run($l0, ($l10 + 144) & 0xFFFFFFFF);
__storeI64($l10 + 136, 0);
__storeI64($l10 + 128, 4);
__storeI32($l10 + 124, 0);
__storeI32($l10 + 120, 273659);
$t23 = __loadI32($l9 + 72);
$l7 = $t23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l6 === $l8);
if ($t24) { break 2; }
$t25 = __loadI32($l7);
F650::run($l0, ($l10 + 120) & 0xFFFFFFFF, $l8, $t25);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 3);
__storeI32($l10 + 100, 0);
__storeI32($l10 + 96, 278521);
F89::run($l0, ($l10 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t26 = __loadI64((($l9 + 104) & 0xFFFFFFFF));
$l6 = $t26;
$t27 = ($l6 === 0);
if ($t27) { break 1; }
$l8 = 0;
__storeI64($l10 + 88, 0);
__storeI64($l10 + 80, 12);
__storeI32($l10 + 76, 0);
__storeI32($l10 + 72, 278789);
F89::run($l0, ($l10 + 72) & 0xFFFFFFFF);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, 3);
__storeI32($l10 + 52, 0);
__storeI32($l10 + 48, 273422);
$t28 = __loadI32($l9 + 96);
$l7 = $t28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l6 === $l8);
if ($t29) { break 2; }
$t30 = __loadI32($l7);
F650::run($l0, ($l10 + 48) & 0xFFFFFFFF, $l8, $t30);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 32, 3);
__storeI32($l10 + 28, 0);
__storeI32($l10 + 24, 278521);
F89::run($l0, ($l10 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 3);
__storeI32($l10 + 4, 0);
__storeI32($l10, 278521);
F89::run($l0, $l10);
$__bloodpdfEngineG0 = ($l10 + 432) & 0xFFFFFFFF;
return;
} while (false);
F41::run(590451694, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(590451694, 51);
throw new \RuntimeException('wasm trap: unreachable');
}
}
