<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2561 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 >= 33))) { goto B11; }
$l5 = 4294967295;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B15; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B15:
$l7 = ($l0 + 2496) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 4294967295))) { goto B11; }
$l9 = $l5;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B34; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B38; }
F906::run($l4, $l7, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l4 + 40, $l10);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 32, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l1 = (F1351::run(($l4 + 24) & 0xFFFFFFFF));
if ((($l10 < 1))) { goto B59; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B59:
if (($l1 & 1)) { goto B38; }
$l1 = 0;
if (($addr = $l0 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B67; }
if (($addr = $l0 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B67:
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B33; }
if (($addr = $l0 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((namespace\__loadI328U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) !== 19))) { goto B38; }
F2561::run($l0, $l5, $l2, $l8);
goto B32;
B38:
namespace\f128($l2, $l5);
goto B32;
B34:
namespace\f48(138432098, 19);
namespace\__trap();
B33:
namespace\f48(138432098, 45);
namespace\__trap();
B32:
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
continue 1;
}
B11:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
