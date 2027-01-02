<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1819 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 4736) & 0xFFFFFFFF;
if (($addr = $l1 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l7 = $l3;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B17; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B17; }
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
goto B16;
B17:
$t8 = namespace\__loadI64($l1 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B43; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (F1369::run($l2, $l9));
$t12 = namespace\__loadF64($l9 + 2832);
$l10 = (F110::run($l2, $l8, $t12));
$t14 = namespace\__loadF64($l9 + 2832);
$t15 = F111::run($l2, $l8, $t14);
$l11 = -$t15;
$l12 = (F1240::run($l2, $l8, $l9));
$l9 = 0;
if ((($l8 < 14))) { goto B60; }
$t18 = namespace\__loadI64($l2 + 32);
$l9 = (int)(namespace\__ltu64(((($l8 + 4294967282) & 0xFFFFFFFF)), $t18));
B60:
F135::run(($l4 + 32) & 0xFFFFFFFF, $l9, $l12, $l10, $l11);
namespace\__store24($l4 + 48, 0, 95, 1049201);
$t19 = namespace\__loadF64($l4 + 32);
$l10 = $l10 + $t19;
$l9 = (F1371::run($l2, $l8, ($l4 + 48) & 0xFFFFFFFF)) & 1;
if ((($l3 > 2047))) { goto B75; }
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B78; }
$l13 = (namespace\__loadI64($l1 + 4752));
if (((($l7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B81; }
$t25 = namespace\__loadI6432U($l1 + 4736);
$l14 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l15 = $l13 << (1 & 63);
namespace\f73(($l4 + 8) & 0xFFFFFFFF, $t25, $l6, $l13, 24, (($l13 === 0)) ? $l14 : (((($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l15), 0, 1164100693);
$l13 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l1 + 4752, (namespace\__loadI64($l4 + 24)));
namespace\__storeI32($l1 + 4740, 0);
namespace\__storeI6432($l1 + 4736, $l13);
B81:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B78; }
$l2 = (namespace\f69($l5, 24, 233210267));
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 0);
namespace\__storeI328($l2 + 20, 0);
namespace\__storeI32($l2 + 16, 4294967295);
$l6 = (namespace\__loadI64($l1 + 4744));
continue 1;
}
B78:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B42; }
$l2 = (namespace\__loadI32($l5));
if ((((namespace\__loadI64($l1 + 4752)) !== 0))) { goto B116; }
namespace\__store24($l4 + 72, 0, $l6, $l2);
F2158::run(($l4 + 72) & 0xFFFFFFFF, $l6, $l6);
$l2 = (namespace\__loadI32($l4 + 72));
$l6 = (namespace\__loadI64($l4 + 80));
namespace\__store24($l1 + 4736, (namespace\__loadI64($l4 + 88)), $l6, $l2);
B116:
$l2 = ($l2 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l2 + 20, $l9);
namespace\__storeI32($l2 + 16, $l8);
namespace\__storeF64($l2 + 8, $l12);
namespace\__storeF64($l2, $l10);
B75:
namespace\__storeI328($l0 + 20, $l9);
namespace\__storeI32($l0 + 16, $l8);
namespace\__storeF64($l0 + 8, $l12);
namespace\__storeF64($l0, $l10);
goto B16;
B43:
namespace\f48(116605133, 25);
namespace\__trap();
B42:
namespace\f48(116605133, 119);
namespace\__trap();
B16:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
