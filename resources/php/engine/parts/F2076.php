<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2076 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 >= 256))) { goto B14; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F444::run($l0, $l1, $l2, $l5);
$l6 = 4294967295;
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (namespace\__loadI32((($l1 + 96) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B22; }
$l6 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l7 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B22:
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F668::run($l0, $l6, $l2, $l8, $l5);
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 === 4294967295))) { goto B37; }
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l6 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B37; }
if (($addr = $l0 + 2840) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = namespace\__loadI64((($l6 + 272) & 0xFFFFFFFF));
$t14 = namespace\__loadI64((($l6 + 280) & 0xFFFFFFFF));
if (((((F524::run($l1, $t13, $t14)) & 1) === 0))) { goto B37; }
$t17 = namespace\__loadI64($l0 + 2872);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B57; }
$l7 = ($l4 + 32) & 0xFFFFFFFF;
$l9 = ((namespace\__loadI32($l0 + 2864)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadF64($l9 + 864));
$l11 = (1.0) - $l10;
$t21 = namespace\__loadF64($l9 + 816);
$l12 = $l11 * $t21;
$l11 = (namespace\__loadF64($l9 + 808)) * $l11;
if ((((namespace\__loadI3216U($l1 + 104)) === 0))) { goto B56; }
$t25 = namespace\__loadI64($l0 + 2160);
$l13 = (namespace\__loadI6432U($l1 + 100));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B56; }
F1224::run(($l4 + 64) & 0xFFFFFFFF, ($l0 + 1944) & 0xFFFFFFFF, $l13);
$l9 = (namespace\__loadI32($l4 + 88));
goto B55;
B57:
namespace\f48(1196674398, 51);
namespace\__trap();
B56:
$l9 = (namespace\__loadI32($l1 + 80));
B55:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l7, (namespace\__loadI64($l6 + 264)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l6 + 272)));
$t33 = namespace\__loadF64($l1 + 24);
namespace\__storeF64($l4 + 24, $l10 * $t33);
$t34 = namespace\__loadF64($l1 + 16);
namespace\__storeF64($l4 + 16, $l10 * $t34);
namespace\__storeF64($l4 + 8, ($l5 * $l10) + $l12);
namespace\__storeF64($l4, ($l8 * $l10) + $l11);
$l13 = (namespace\__loadI64($l4 + 48));
if ((($l13 > 0))) { goto B103; }
if ((($l13 !== -5764607523034234880))) { goto B102; }
B103:
namespace\f115($l7);
B102:
namespace\__storeI32($l4 + 60, $l2);
namespace\__storeI32($l4 + 56, $l9);
$t38 = F247::run(($l0 + 3008) & 0xFFFFFFFF, 64, 2393348797);
namespace\__copy($__bloodpdfEngineM, $t38, $l4, 64);
B37:
$l6 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B14; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2076::run($l0, ($t41 + $l3) & 0xFFFFFFFF, $l2, $l6);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B14:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
