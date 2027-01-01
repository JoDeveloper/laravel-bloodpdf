<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F648 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l6 = (namespace\__loadI32($l1 + 92));
$l7 = $l6;
$l8 = 0;
if ((($l6 === 4294967295))) { goto B19; }
$t2 = namespace\__loadI64($l0 + 2624);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B19; }
$l8 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2616)) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B19:
$l9 = (namespace\__loadI3216U($l1 + 100));
if (($l8)) { goto B36; }
if (((($l9 & 65535) === 0))) { goto B35; }
B36:
$l10 = $l9 & 65535;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l0 + 3224));
$t10 = F597::run($l0);
$l2 = $l2 + $t10;
$t11 = F457::run($l0);
$t12 = namespace\__loadF64($l1 + 8);
$l13 = ($l3 + $t11) - $t12;
$l14 = (namespace\__loadI32($l1 + 96));
$l15 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B54; }
F670::run($l11, $l15, $l2, $l13);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
}
B54:
$l16 = ($l0 + 2144) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 2616));
$l10 = (namespace\__loadI64($l0 + 2624));
F459::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l16, (($l10 === 0)) ? 1299392 : $l11, $l10);
$l13 = (namespace\__loadF64($l1));
$l17 = (F457::run($l0));
namespace\__storeI64($l5 + 80, 0);
namespace\__storeF64($l5 + 56, $l2 + $l13);
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5 + 16, 0);
namespace\__storeF64($l5 + 72, (namespace\__loadF64($l1 + 16)));
namespace\__storeF64($l5 + 64, $l3 + $l17);
$t20 = namespace\__loadI32($l1 + 84);
F146::run(($l5 + 112) & 0xFFFFFFFF, 14, ($l5 + 56) & 0xFFFFFFFF, $t20, 0, $l14, $l9, $l5);
$l1 = ($l0 + 2616) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B86; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B34; }
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B91; }
namespace\__store24($l5 + 248, 0, $l10, $l11);
namespace\f149(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$l11 = (namespace\__loadI32($l5 + 248));
$l10 = (namespace\__loadI64($l5 + 256));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l5 + 264)), $l10, $l11);
B91:
$l11 = ($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ($l11 + 240) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l8));
namespace\__storeI64($l8, 0);
$l8 = ($l11 + 248) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l8));
namespace\__storeI64($l8, 0);
$l11 = ($l11 + 256) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l11));
namespace\__storeI64($l11, 0);
namespace\__storeI64($l5 + 104, $l18);
namespace\__storeI64($l5 + 96, $l15);
namespace\__storeI64($l5 + 88, $l10);
$l13 = (namespace\__loadF64($l5 + 216));
$l17 = (F457::run($l0));
namespace\__storeI64($l5 + 48, 0);
namespace\__storeF64($l5 + 24, $l2 + $l13);
namespace\__storeF64($l5 + 40, (namespace\__loadF64($l5 + 232)));
namespace\__storeF64($l5 + 32, $l4 + ($l3 + $l17));
F147::run(($l5 + 112) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l16, $l1);
$l15 = (F148::run(($l5 + 112) & 0xFFFFFFFF, $l1));
$l10 = (namespace\__loadI64($l0 + 2624));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B33; }
$l11 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B144; }
namespace\__store24($l5 + 248, 0, $l10, $l11);
namespace\f149(($l5 + 248) & 0xFFFFFFFF, $l10, $l10, 3179835185);
$l11 = (namespace\__loadI32($l5 + 248));
$l10 = (namespace\__loadI64($l5 + 256));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l5 + 264)), $l10, $l11);
B144:
$l8 = ($l11 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l8 + 240) & 0xFFFFFFFF;
$t43 = namespace\__loadI32($l9);
$l14 = ($l8 + 248) & 0xFFFFFFFF;
$t44 = namespace\__loadI64($l14);
$l8 = ($l8 + 256) & 0xFFFFFFFF;
$t45 = namespace\__loadI64($l8);
F330::run($t43, $t44, $t45);
namespace\__storeI64($l8, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l14, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l9, (namespace\__loadI64($l5 + 88)));
B86:
if ((($l6 === 4294967295))) { goto B178; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B178; }
if ((((namespace\__loadI32((((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF))) === 2294967296))) { goto B178; }
$l10 = (F148::run(($l5 + 112) & 0xFFFFFFFF, $l1));
$l15 = (namespace\__loadI64($l0 + 2624));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B32; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B31; }
$l11 = (namespace\__loadI32($l0 + 2616));
$l1 = (namespace\__loadI32((((($l11 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B198; }
namespace\__store24($l5 + 248, 0, $l15, $l11);
namespace\f149(($l5 + 248) & 0xFFFFFFFF, $l15, $l15, 3179835185);
$l11 = (namespace\__loadI32($l5 + 248));
$l15 = (namespace\__loadI64($l5 + 256));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l5 + 264)), $l15, $l11);
B198:
namespace\__storeI32((((($l11 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l1);
B178:
F600::run($l0, $l12, ($l5 + 112) & 0xFFFFFFFF);
B35:
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
return;
B34:
namespace\f48(1589917592, 118);
namespace\__trap();
B33:
namespace\f48(1589917592, 145);
namespace\__trap();
B32:
namespace\f48(1589917592, 188);
namespace\__trap();
B31:
namespace\f48(1589917592, 182);
namespace\__trap();
}
}
