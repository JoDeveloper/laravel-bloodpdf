<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1727 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 > 255))) { goto B16; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l4 === 0))) === 0))) { goto B15; }
B16:
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
namespace\f150($t3, $t4, $t5);
goto B14;
B15:
$l5 = ($l3 + 128) & 0xFFFFFFFF;
F644::run(($l3 + 440) & 0xFFFFFFFF, $l1);
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ((namespace\__mul32((($l4 & 0xFFFFFFFF)), 120)) + 4294967176) & 0xFFFFFFFF;
$l7 = ($l3 + 328) & 0xFFFFFFFF;
$l8 = ($l3 + 8) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l3 + 456));
$l4 = (namespace\__loadI64($l3 + 448));
$l10 = (namespace\__loadI32($l3 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B49; }
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B48; }
namespace\f48(1855588059, 32);
namespace\__trap();
B49:
F660::run($l10, $l4, $l9);
goto B14;
B48:
if ((($l9 !== 0))) { goto B60; }
namespace\__store24($l3, 0, $l4, $l10);
F646::run($l3, $l4, $l4, 3711176119);
$l9 = (namespace\__loadI64($l3 + 16));
$l4 = (namespace\__loadI64($l3 + 8));
$l10 = (namespace\__loadI32($l3));
B60:
$l11 = ($l10 + $l1) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\ord($__bloodpdfEngineM[$addr]));
namespace\__copy($__bloodpdfEngineM, ($l3 + 321) & 0xFFFFFFFF, ($l11 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l11, 0);
if ((($l12 === 0))) { goto B81; }
namespace\__copy($__bloodpdfEngineM, $l8, $l7, 112);
namespace\__storeI328($l3, 0);
namespace\__fill($__bloodpdfEngineM, $l5, 0, 72);
namespace\__storeI3216($l3 + 200, 0);
namespace\__storeI32($l3 + 120, $l2);
F1722::run($l0, $l3);
B81:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 4294967176) & 0xFFFFFFFF;
continue 1;
}
B14:
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
