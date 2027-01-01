<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F53 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32(0 + 1294472));
$l4 = (namespace\__loadI64(0 + 1294488));
$l5 = (int)(($l4 === 0));
$l6 = ($l5) ? 1294496 : $l3;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l10 = (namespace\__loadI64(0 + 1294480));
if ((!namespace\__ltu64($l10, (($l5) ? 64 : $l4)))) { goto B28; }
$l0 = $l6;
goto B27;
B28:
$l11 = ($l5) ? 128 : ($l4 << (1 & 63));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B26; }
if ((((67108863 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B26; }
$l0 = (F15::run(((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF));
if ((($l0 === 0))) { goto B26; }
if ((($l10 === 0))) { goto B45; }
$l12 = ((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B45; }
namespace\__copy($__bloodpdfEngineM, $l0, $l6, $l12);
B45:
if (($l5)) { goto B53; }
F10::run($l3);
B53:
namespace\__storeI64(0 + 1294488, $l11);
namespace\__storeI32(0 + 1294472, $l0);
B27:
$l0 = ($l0 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 24, $l1);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0, $l9);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
namespace\__storeI64(0 + 1294480, $l10);
if (((namespace\__loadI328U(0 + 1296544)))) { goto B68; }
namespace\__storeI328(0 + 1296544, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B73; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64(0 + 1294480, $l10);
$t17 = namespace\__loadI32(0 + 1294472);
$l0 = (((((namespace\__loadI64(0 + 1294488)) === 0)) ? 1294496 : $t17) + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l2 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l2 + 16, $l4);
namespace\__storeI64($l2 + 8, $l10);
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t22])(($l2 + 8) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64(0 + 1294480));
continue 1;
}
B73:
$l0 = (namespace\__loadI32(0 + 1294472));
if ((($l0 === 0))) { goto B103; }
F10::run($l0);
namespace\__storeI64(0 + 1294488, 0);
namespace\__storeI32(0 + 1294472, 0);
B103:
namespace\__storeI328(0 + 1296544, 0);
B68:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B26:
F31::run(1097356);
namespace\__trap();
}
}
